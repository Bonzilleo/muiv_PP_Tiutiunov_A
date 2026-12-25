<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../auth.php';

// Доступ строго для Администратора
requireRole(['admin']);

$adminId = (int) $_SESSION['user']['user_id'];

// Обработка изменения данных счета или пользователя
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $targetUserId = isset($_POST['user_id']) ? (int) $_POST['user_id'] : 0;

    if ($targetUserId > 0) {
        try {
            // Редактирование реквизитов, роли и статуса блокировки
            if ($action === 'update_user') {
                $fullName = trim($_POST['full_name'] ?? '');
                $studentNum = trim($_POST['student_card_number'] ?? '');
                $faculty = trim($_POST['faculty'] ?? '');
                $studyGroup = trim($_POST['study_group'] ?? '');
                $phone = trim($_POST['phone'] ?? '');
                $roleId = (int) ($_POST['role_id'] ?? 3);
                $isActive = isset($_POST['is_active']) ? 1 : 0;

                // Защита от случайной блокировки или снятия прав с самого себя
                if ($targetUserId === $adminId) {
                    $isActive = 1;
                }

                if ($fullName !== '') {
                    $stmt = $pdo->prepare(
                        "UPDATE users
                         SET full_name = :fname,
                             student_card_number = :scard,
                             faculty = :fac,
                             study_group = :sgrp,
                             phone = :phone,
                             role_id = :rid,
                             is_active = :active
                         WHERE user_id = :uid"
                    );
                    $stmt->execute([
                        ':fname' => $fullName,
                        ':scard' => $studentNum !== '' ? $studentNum : null,
                        ':fac' => $faculty !== '' ? $faculty : null,
                        ':sgrp' => $studyGroup !== '' ? $studyGroup : null,
                        ':phone' => $phone !== '' ? $phone : null,
                        ':rid' => $roleId,
                        ':active' => $isActive,
                        ':uid' => $targetUserId,
                    ]);
                }
            }

            // Ручное начисление или списание баллов
            if ($action === 'adjust_points') {
                $opType = $_POST['op_type'] ?? 'increase';
                $amount = (int) ($_POST['amount'] ?? 0);
                $reason = trim($_POST['reason'] ?? '');

                if ($amount > 0 && $reason !== '' && in_array($opType, ['increase', 'deduction'], true)) {
                    $pdo->beginTransaction();

                    $wStmt = $pdo->prepare("SELECT wallet_id, current_balance, total_earned, total_spent, level_id FROM user_wallets WHERE user_id = :uid FOR UPDATE");
                    $wStmt->execute([':uid' => $targetUserId]);
                    $wallet = $wStmt->fetch();

                    if (!$wallet) {
                        throw new RuntimeException('У выбранного пользователя не создан бонусный счёт.');
                    }

                    if ($opType === 'deduction' && (int) $wallet['current_balance'] < $amount) {
                        throw new RuntimeException('Недостаточно баллов на счёте для списания.');
                    }

                    $newBalance = ($opType === 'increase')
                        ? (int) $wallet['current_balance'] + $amount
                        : (int) $wallet['current_balance'] - $amount;

                    $newEarned = ($opType === 'increase')
                        ? (int) $wallet['total_earned'] + $amount
                        : (int) $wallet['total_earned'];

                    $newSpent = ($opType === 'deduction')
                        ? (int) $wallet['total_spent'] + $amount
                        : (int) $wallet['total_spent'];

                    // Пересчёт уровня при начислении
                    $lvlStmt = $pdo->prepare("SELECT level_id FROM loyalty_levels WHERE min_points <= :te ORDER BY min_points DESC, sort_order DESC LIMIT 1");
                    $lvlStmt->execute([':te' => $newEarned]);
                    $newLevelId = (int) ($lvlStmt->fetchColumn() ?: $wallet['level_id']);

                    $pdo->prepare("UPDATE user_wallets SET current_balance = :b, total_earned = :e, total_spent = :s, level_id = :l WHERE wallet_id = :wid")
                        ->execute([
                            ':b' => $newBalance,
                            ':e' => $newEarned,
                            ':s' => $newSpent,
                            ':l' => $newLevelId,
                            ':wid' => (int) $wallet['wallet_id'],
                        ]);

                    $pdo->prepare(
                        "INSERT INTO transactions (wallet_id, manager_id, operation_type, amount, balance_after, reason, reference_code)
                         VALUES (:wid, :mid, :op, :amt, :bal, :rsn, 'MANUAL-ADJ')"
                    )->execute([
                                ':wid' => (int) $wallet['wallet_id'],
                                ':mid' => $adminId,
                                ':op' => $opType,
                                ':amt' => $amount,
                                ':bal' => $newBalance,
                                ':rsn' => 'Ручная корректировка администратором: ' . $reason,
                            ]);

                    $pdo->commit();
                }
            }

            // Ручная установка уровня лояльности с учетом требуемого порога баллов
            if ($action === 'set_level') {
                $newLevelId = (int)($_POST['level_id'] ?? 0);

                if ($newLevelId > 0) {
                    $lvlStmt = $pdo->prepare("SELECT level_id, level_name, min_points FROM loyalty_levels WHERE level_id = :lid LIMIT 1");
                    $lvlStmt->execute([':lid' => $newLevelId]);
                    $targetLevel = $lvlStmt->fetch();

                    if (!$targetLevel) {
                        throw new RuntimeException('Выбранный уровень лояльности не найден.');
                    }

                    $minPoints = (int)$targetLevel['min_points'];

                    // Обновляем уровень и устанавливаем накопительный показатель равным порогу уровня
                    $updLevel = $pdo->prepare(
                        "UPDATE user_wallets
                        SET level_id = :lid,
                            total_earned = :min_pts
                        WHERE user_id = :uid"
                    );
                    $updLevel->execute([
                        ':lid'     => $newLevelId,
                        ':min_pts' => $minPoints,
                        ':uid'     => $targetUserId,
                    ]);

                }
            }

        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
        }
    }
    redirect('admin_dashboard/users.php');
}

// Поиск и фильтр по ролям
$roleFilter = $_GET['role'] ?? 'all';
$searchQuery = trim($_GET['q'] ?? '');

$sql = "SELECT u.user_id, u.email, u.full_name, u.student_card_number, u.faculty, u.study_group, u.phone, u.is_active, u.created_at,
               r.role_id, r.role_code, r.role_name,
               w.current_balance, w.total_earned, l.level_name
        FROM users u
        JOIN roles r ON u.role_id = r.role_id
        LEFT JOIN user_wallets w ON u.user_id = w.user_id
        LEFT JOIN loyalty_levels l ON w.level_id = l.level_id
        WHERE 1=1";
$params = [];

if (in_array($roleFilter, ['student', 'manager', 'admin'], true)) {
    $sql .= " AND r.role_code = :rcode";
    $params[':rcode'] = $roleFilter;
}

if ($searchQuery !== '') {
    $sql .= " AND (u.full_name LIKE :q1 OR u.email LIKE :q2 OR u.study_group LIKE :q3 OR u.student_card_number LIKE :q4)";
    $like = '%' . $searchQuery . '%';
    $params[':q1'] = $like;
    $params[':q2'] = $like;
    $params[':q3'] = $like;
    $params[':q4'] = $like;
}

$sql .= " ORDER BY u.user_id ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$usersList = $stmt->fetchAll();

$roles = $pdo->query("SELECT role_id, role_name FROM roles ORDER BY role_id ASC")->fetchAll();
$loyaltyLevels = $pdo->query("SELECT level_id, level_name, min_points FROM loyalty_levels ORDER BY sort_order ASC")->fetchAll();

// При нажатии на кнопку Редактировать профиль получаем данные пользователя
$editUserId = isset($_GET['edit_id']) ? (int) $_GET['edit_id'] : 0;
$editUser = null;
if ($editUserId > 0) {
    $editStmt = $pdo->prepare(
        "SELECT user_id, email, full_name, student_card_number, faculty, study_group, phone, role_id, is_active
         FROM users WHERE user_id = :uid LIMIT 1"
    );
    $editStmt->execute([':uid' => $editUserId]);
    $editUser = $editStmt->fetch() ?: null;
}

// При нажатии на кнопку Редактировать баллы получаем данные счета пользователя
$pointsUserId = isset($_GET['points_id']) ? (int) $_GET['points_id'] : 0;
$pointsUser = null;
if ($pointsUserId > 0) {
    $pStmt = $pdo->prepare(
        "SELECT u.user_id, u.full_name, w.current_balance, w.level_id
         FROM users u
         JOIN user_wallets w ON u.user_id = w.user_id
         WHERE u.user_id = :uid
         LIMIT 1"
    );
    $pStmt->execute([':uid' => $pointsUserId]);
    $pointsUser = $pStmt->fetch() ?: null;
}


?>

<!DOCTYPE html>
<html lang="ru">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Управление пользователями</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <?php include __DIR__ . '/../header.php'; ?>
    <?php include __DIR__ . '/admin_menu.php'; ?>

    <main class="main-content">
        <div class="container">

            <section class="card mb-3">
                <h1 class="page-title">Управление пользователями</h1>
                <p class="muted-text mb-2">
                    Редактирование учетных данных, назначение ролей и блокировка пользователей, а также ручная
                    корректировка баллов.
                </p>

                <div style="display: flex; gap: 8px; flex-wrap: wrap;" class="mb-2">
                    <a href="users.php?role=all"
                        class="btn btn-sm <?= $roleFilter === 'all' ? 'btn-primary' : 'btn-outline' ?>">Все</a>
                    <a href="users.php?role=student"
                        class="btn btn-sm <?= $roleFilter === 'student' ? 'btn-primary' : 'btn-outline' ?>">Студенты</a>
                    <a href="users.php?role=manager"
                        class="btn btn-sm <?= $roleFilter === 'manager' ? 'btn-primary' : 'btn-outline' ?>">Менеджеры</a>
                    <a href="users.php?role=admin"
                        class="btn btn-sm <?= $roleFilter === 'admin' ? 'btn-primary' : 'btn-outline' ?>">Администраторы</a>
                </div>

                <form method="get" action="users.php" style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <input type="hidden" name="role" value="<?= htmlspecialchars($roleFilter) ?>">
                    <input type="text" name="q" class="form-control" style="max-width: 380px;"
                        value="<?= htmlspecialchars($searchQuery) ?>"
                        placeholder="Поиск по ФИО, email, группе или студ. билету...">
                    <button type="submit" class="btn btn-primary">Найти</button>
                    <?php if ($searchQuery !== ''): ?>
                        <a href="users.php?role=<?= htmlspecialchars($roleFilter) ?>" class="btn btn-outline">Сбросить</a>
                    <?php endif; ?>
                </form>
            </section>

            <?php if (!empty($usersList)): ?>
                <section class="card">
                    <div class="mb-3" style="border-bottom: 1px solid var(--border-color); padding-bottom: 14px;">
                        <div style="display: flex; gap: 10px; flex-wrap: wrap;"
                            class="<?= ($editUser || $pointsUser) ? 'mb-2' : '' ?>">
                            <?php if ($editUser): ?>
                                <span class="btn btn-primary btn-sm">
                                    Редактирование: <?= htmlspecialchars($editUser['full_name']) ?> (id: <?= (int) $editUser['user_id'] ?>)
                                </span>
                            <?php else: ?>
                                <button type="button" class="btn btn-outline btn-sm" style="opacity: 0.55; cursor: not-allowed;"
                                    disabled>
                                    Редактировать профиль (выберите в таблице)
                                </button>
                            <?php endif; ?>

                            <?php if ($pointsUser): ?>
                                <span class="btn btn-primary btn-sm">
                                    Баланс cчета <?= htmlspecialchars($pointsUser['full_name']) ?>: <?= (int) $pointsUser['current_balance'] ?> баллов
                                </span>
                            <?php else: ?>
                                <button type="button" class="btn btn-outline btn-sm" style="opacity: 0.55; cursor: not-allowed;"
                                    disabled>
                                    Редактировать счет (выберите в таблице)
                                </button>
                            <?php endif; ?>
                        </div>

                        <?php if ($editUser): ?>
                            <form method="post" action="users.php"
                                style="background: #f8fafc; padding: 14px; border-radius: 6px; border: 1px solid var(--border-color);">
                                <input type="hidden" name="action" value="update_user">
                                <input type="hidden" name="user_id" value="<?= (int) $editUser['user_id'] ?>">

                                <div class="grid-3 mb-2">
                                    <div>
                                        <label class="form-label">ФИО *</label>
                                        <input type="text" name="full_name" class="form-control"
                                            value="<?= htmlspecialchars($editUser['full_name']) ?>" required>
                                    </div>
                                    <div>
                                        <label class="form-label">Номер студ. билета</label>
                                        <input type="text" name="student_card_number" class="form-control"
                                            value="<?= htmlspecialchars($editUser['student_card_number'] ?? '') ?>">
                                    </div>
                                    <div>
                                        <label class="form-label">Телефон</label>
                                        <input type="text" name="phone" class="form-control"
                                            value="<?= htmlspecialchars($editUser['phone'] ?? '') ?>">
                                    </div>
                                </div>

                                <div class="grid-3 mb-2">
                                    <div>
                                        <label class="form-label">Факультет</label>
                                        <select name="faculty" class="form-control">
                                            <?php
                                            $faculties = [
                                                'Факультет информационных технологий',
                                                'Факультет экономики и финансов',
                                                'Юридический факультет'
                                            ];
                                            foreach ($faculties as $faculty):
                                                ?>
                                                <option value="<?= htmlspecialchars($faculty) ?>" <?= ($editUser['faculty'] ?? '') === $faculty ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($faculty) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="form-label">Группа</label>
                                        <input type="text" name="study_group" class="form-control"
                                            value="<?= htmlspecialchars($editUser['study_group'] ?? '') ?>">
                                    </div>
                                    <div>
                                        <label class="form-label">Роль</label>
                                        <select name="role_id" class="form-control">
                                            <?php foreach ($roles as $r): ?>
                                                <option value="<?= (int) $r['role_id'] ?>"
                                                    <?= (int) $editUser['role_id'] === (int) $r['role_id'] ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($r['role_name']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label style="display: flex; align-items: center; gap: 6px; font-size: 0.9rem;">
                                        <input type="checkbox" name="is_active" value="1" <?= (int) $editUser['is_active'] === 1 ? 'checked' : '' ?> 
                                        <?= (int) $editUser['user_id'] === $adminId ? 'disabled' : '' ?>>
                                        Учётная запись активна
                                    </label>
                                </div>

                                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                    <button type="submit" class="btn btn-primary btn-sm">Сохранить изменения</button>
                                    <a href="users.php" class="btn btn-outline btn-sm">Отмена</a>
                                </div>
                            </form>
                        <?php endif; ?>

                        <?php if ($pointsUser): ?>
                            <form method="post" action="users.php"
                                style="background: #f8fafc; padding: 14px; border-radius: 6px; border: 1px solid var(--border-color);">
                                <input type="hidden" name="action" value="adjust_points">
                                <input type="hidden" name="user_id" value="<?= (int) $pointsUser['user_id'] ?>">

                                <div class="grid-3 mb-2">
                                    <div>
                                        <label class="form-label">Операция</label>
                                        <select name="op_type" class="form-control">
                                            <option value="increase">Начислить (+)</option>
                                            <option value="deduction">Списать (-)</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="form-label">Количество баллов *</label>
                                        <input type="number" name="amount" class="form-control" min="1" step="1" value="50"
                                            required>
                                    </div>
                                    <div>
                                        <label class="form-label">Основание *</label>
                                        <input type="text" name="reason" class="form-control"
                                            placeholder="Причина начисления/списания..." required>
                                    </div>
                                </div>

                                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                    <button type="submit" class="btn btn-primary btn-sm">Выполнить операцию</button>
                                    <a href="users.php" class="btn btn-outline btn-sm">Отмена</a>
                                </div>
                            </form>

                            <form method="post" action="users.php" class="mt-2" style="background: #f8fafc; padding: 14px; border-radius: 6px; border: 1px solid var(--border-color); display: flex; gap: 10px; align-items: flex-end; flex-wrap: wrap;">
                                <input type="hidden" name="action" value="set_level">
                                <input type="hidden" name="user_id" value="<?= (int)$pointsUser['user_id'] ?>">

                                <div style="flex: 1; min-width: 240px;">
                                    <label class="form-label">Установить уровень лояльности (с обновлением порога баллов)</label>
                                    <select name="level_id" class="form-control">
                                        <?php foreach ($loyaltyLevels as $lvl): ?>
                                            <option value="<?= (int)$lvl['level_id'] ?>" <?= (int)$pointsUser['level_id'] === (int)$lvl['level_id'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($lvl['level_name']) ?> (порог: <?= (int)$lvl['min_points'] ?> баллов)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm">Установить уровень</button>
                            </form>         

                        <?php endif; ?>
                    </div>

                    <h2 class="card-title">Зарегистрированные пользователи</h2>

                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Участник / Контакты</th>
                                    <th>Учебные данные</th>
                                    <th>Роль и статус</th>
                                    <th>Баланс и уровень</th>
                                    <th>Управление</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($usersList as $user): ?>
                                    <tr>
                                        <td>#
                                            <?= (int) $user['user_id'] ?>
                                        </td>
                                        <td>
                                            <strong>
                                                <?= htmlspecialchars($user['full_name']) ?>
                                            </strong><br>
                                            <span class="muted-text">
                                                <?= htmlspecialchars($user['email']) ?>
                                            </span>
                                            <?php if (!empty($user['phone'])): ?>
                                                <br><span class="muted-text">
                                                    <?= htmlspecialchars($user['phone']) ?>
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="muted-text">
                                                Студ.: <strong>
                                                    <?= htmlspecialchars($user['student_card_number'] ?: '—') ?>
                                                </strong><br>
                                                Группа: <strong>
                                                    <?= htmlspecialchars($user['study_group'] ?: '—') ?>
                                                </strong><br>
                                                <?= htmlspecialchars($user['faculty'] ?: '—') ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="role-tag">
                                                <?= htmlspecialchars($user['role_name']) ?>
                                            </span><br>
                                            <span
                                                class="<?= (int) $user['is_active'] === 1 ? 'text-success-bold' : 'text-danger-bold' ?>"
                                                style="font-size: 0.85rem;">
                                                <?= (int) $user['is_active'] === 1 ? 'Активен' : 'Заблокирован' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($user['current_balance'] !== null): ?>
                                                <strong>
                                                    <?= (int) $user['current_balance'] ?> баллов
                                                </strong><br>
                                                <span class="muted-text">Уровень:
                                                    <?= htmlspecialchars($user['level_name'] ?? 'Базовый') ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="muted-text">Счёт не открыт</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="min-width: 260px;">
                                            <a href="users.php?edit_id=<?= (int) $user['user_id'] ?>"
                                                class="btn btn-sm btn-outline mb-1" style="width: 100%; text-align: center;">
                                                Редактировать профиль
                                            </a>
                                            <?php if ($user['role_code'] === 'student' && $user['current_balance'] !== null): ?>
                                                <a href="users.php?points_id=<?= (int) $user['user_id'] ?>"
                                                    class="btn btn-sm btn-outline" style="width: 100%; text-align: center;">
                                                    Редактировать счет
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                </section>
            <?php else: ?>
                <p class="muted-text">Пользователи не найдены.</p>
            <?php endif; ?>

        </div>
    </main>

    <?php include __DIR__ . '/../footer.php'; ?>

</body>

</html>