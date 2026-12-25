<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../auth.php';

requireRole(['admin', 'manager']);

$managerId = (int) $_SESSION['user']['user_id'];

// Фильтр по статусу заявок
$statusFilter = $_GET['status'] ?? 'pending';
$allowedFilters = ['pending', 'approved', 'rejected', 'all'];
if (!in_array($statusFilter, $allowedFilters, true)) {
    $statusFilter = 'pending';
}

$sql = "SELECT ac.claim_id, ac.proof_file_path, ac.participant_comment, ac.manager_comment,
               ac.awarded_points, ac.status, ac.created_at,
               u.full_name, u.study_group, u.student_card_number,
               a.title AS activity_title, a.points_reward,
               rev.full_name AS reviewer_name
        FROM activity_claims ac
        JOIN users u ON ac.user_id = u.user_id
        JOIN activities a ON ac.activity_id = a.activity_id
        LEFT JOIN users rev ON ac.reviewed_by = rev.user_id";

if ($statusFilter !== 'all') {
    $sql .= " WHERE ac.status = :status";
}
$sql .= " ORDER BY ac.created_at DESC, ac.claim_id DESC";

$stmt = $pdo->prepare($sql);
if ($statusFilter !== 'all') {
    $stmt->execute([':status' => $statusFilter]);
} else {
    $stmt->execute();
}
$claims = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="ru">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Модерация заявок на баллы</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <?php include __DIR__ . '/../header.php'; ?>
    <?php include __DIR__ . '/admin_menu.php'; ?>

    <main class="main-content">
        <div class="container">

            <section class="card mb-3">
                <div class="section-header" style="margin-bottom: 12px;">
                    <div>
                        <h1 class="page-title">Модерация заявок на начисление баллов</h1>
                        <p class="muted-text">
                            Проверьте прикреплённые участниками подтверждающие документы и примите решение по заявке.
                        </p>
                    </div>
                </div>

                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <a href="claims.php?status=pending"
                        class="btn btn-sm <?= $statusFilter === 'pending' ? 'btn-primary' : 'btn-outline' ?>">Ожидают
                        проверки</a>
                    <a href="claims.php?status=approved"
                        class="btn btn-sm <?= $statusFilter === 'approved' ? 'btn-primary' : 'btn-outline' ?>">Подтверждённые</a>
                    <a href="claims.php?status=rejected"
                        class="btn btn-sm <?= $statusFilter === 'rejected' ? 'btn-primary' : 'btn-outline' ?>">Отклонённые</a>
                    <a href="claims.php?status=all"
                        class="btn btn-sm <?= $statusFilter === 'all' ? 'btn-primary' : 'btn-outline' ?>">Все заявки</a>
                </div>
            </section>

            <section class="card">
                <h2 class="card-title">Список заявок
                </h2>

                <?php if (!empty($claims)): ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>№ / Дата</th>
                                    <th>Участник</th>
                                    <th>Мероприятие и комментарий</th>
                                    <th>Файл</th>
                                    <th>Статус / Баллы</th>
                                    <th style="min-width: 260px;">Решение менеджера</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($claims as $claim): ?>
                                    <tr>
                                        <td>
                                            <strong><?= (int) $claim['claim_id'] ?></strong><br>
                                            <span class="muted-text">
                                                <?= htmlspecialchars(formatDate($claim['created_at'], true)) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <strong><?= htmlspecialchars($claim['full_name']) ?></strong><br>
                                            <span class="muted-text">
                                                <?= htmlspecialchars($claim['study_group'] ?: 'Без группы') ?> &bull;
                                                <?= htmlspecialchars($claim['student_card_number'] ?: '—') ?>
                                            </span>
                                        </td>
                                        <td>
                                            <strong>
                                                <?= htmlspecialchars($claim['activity_title']) ?>
                                            </strong>
                                            <span class="muted-text" style="color: var(--accent);"><?= (int) $claim['points_reward'] ?></span>
                                            <?php if (!empty($claim['participant_comment'])): ?>
                                                <span class="muted-text mt-1">
                                                    <?= htmlspecialchars($claim['participant_comment']) ?>
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="../<?= htmlspecialchars(ltrim($claim['proof_file_path'], '/')) ?>" target="_blank"
                                                class="btn btn-sm btn-outline">
                                                Открыть
                                            </a>
                                        </td>
                                        <td>
                                            <?php if ($claim['status'] === 'pending'): ?>
                                                <span>На проверке</span>
                                            <?php elseif ($claim['status'] === 'approved'): ?>
                                                <span>Подтверждена</span><br>
                                                <strong>+
                                                    <?= (int) $claim['awarded_points'] ?> баллов
                                                </strong>
                                            <?php else: ?>
                                                <span>Отклонена</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($claim['status'] === 'pending'): ?>
                                                <form method="post" action="claims.php">
                                                    <input type="hidden" name="claim_id" value="<?= (int) $claim['claim_id'] ?>">
                                                    <input type="text" name="manager_comment" class="form-control mb-1"
                                                        style="padding: 6px 8px; font-size: 0.85rem;"
                                                        placeholder="Комментарий модератора...">
                                                    <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                                                        <button type="submit" name="decision" value="approve"
                                                            class="btn btn-primary btn-sm">
                                                            Подтвердить
                                                        </button>
                                                        <button type="submit" name="decision" value="reject"
                                                            class="btn btn-outline btn-sm">
                                                            Отклонить
                                                        </button>
                                                    </div>
                                                </form>
                                            <?php else: ?>
                                                <div class="muted-text">
                                                    <strong>
                                                        <?= htmlspecialchars($claim['reviewer_name'] ?? 'Сотрудник') ?>:
                                                    </strong><br>
                                                    <?= htmlspecialchars($claim['manager_comment'] ?? '—') ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="muted-text">В выбранной категории заявок не найдено.</p>
                <?php endif; ?>
            </section>

        </div>
    </main>

    <?php include __DIR__ . '/../footer.php'; ?>

</body>

</html>