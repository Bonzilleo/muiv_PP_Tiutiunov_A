<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();

}

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../auth.php';

requireRole(['student']);

$userId = (int) $_SESSION['user']['user_id'];

// Получаем данные счёта и текущего уровня пользователя
$walletStmt = $pdo->prepare(
    "SELECT w.wallet_id, w.account_number, w.current_balance, w.total_earned, w.total_spent, w.updated_at,
            l.level_id, l.level_name, l.min_points, l.accrual_multiplier, l.badge_color, l.privileges_text
     FROM user_wallets w
     JOIN loyalty_levels l ON w.level_id = l.level_id
     WHERE w.user_id = :user_id
     LIMIT 1"
);

$walletStmt->execute([':user_id' => $userId]);
$wallet = $walletStmt->fetch();

// Если счёта нет, создаём базовый счет для корректной работы личного кабинета
if (!$wallet) {
    $baseLevelId = (int) $pdo->query("SELECT level_id FROM loyalty_levels ORDER BY min_points ASC LIMIT 1")->fetchColumn();
    $accNum = sprintf('MUIV-%s-%04d', date('Y'), $userId);
    $ins = $pdo->prepare(
        "INSERT INTO user_wallets (user_id, level_id, account_number, current_balance, total_earned, total_spent)
         VALUES (:uid, :lid, :acc, 0, 0, 0)"
    );
    $ins->execute([':uid' => $userId, ':lid' => $baseLevelId, ':acc' => $accNum]);
    $walletStmt->execute([':user_id' => $userId]);
    $wallet = $walletStmt->fetch();
}

// Определяем следующий уровень и остаток баллов до перехода
$nextLevelStmt = $pdo->prepare(
    "SELECT level_name, min_points
     FROM loyalty_levels
     WHERE min_points > :current_min
     ORDER BY min_points ASC
     LIMIT 1"
);
$nextLevelStmt->execute([':current_min' => (int) $wallet['min_points']]);
$nextLevel = $nextLevelStmt->fetch();

$pointsToNext = 0;
if ($nextLevel) {
    $pointsToNext = max(0, (int) $nextLevel['min_points'] - (int) $wallet['total_earned']);
}

// Получаем количество заявок и заказов пользователя
$pendingClaimsStmt = $pdo->prepare("SELECT COUNT(*) FROM activity_claims WHERE user_id = :uid AND status = 'pending'");
$pendingClaimsStmt->execute([':uid' => $userId]);
$pendingClaimsCount = (int) $pendingClaimsStmt->fetchColumn();

$activeOrdersStmt = $pdo->prepare("SELECT COUNT(*) FROM reward_orders WHERE user_id = :uid AND status IN ('new', 'ready')");
$activeOrdersStmt->execute([':uid' => $userId]);
$activeOrdersCount = (int) $activeOrdersStmt->fetchColumn();

// Получаем последние 5 транзакций по счету
$tranStmt = $pdo->prepare(
    "SELECT operation_type, amount, balance_after, reason, reference_code, created_at
     FROM transactions
     WHERE wallet_id = :wid
     ORDER BY created_at DESC, transaction_id DESC
     LIMIT 5"
);
$tranStmt->execute([':wid' => (int) $wallet['wallet_id']]);
$recentTransactions = $tranStmt->fetchAll();

// Получаем все обращения пользователя в службу обратной связи
$feedbackStmt = $pdo->prepare(
    "SELECT message_id, subject, message_text, status, reply_text, created_at
     FROM feedback_messages
     WHERE user_id = :uid
     ORDER BY created_at DESC, message_id DESC"
);
$feedbackStmt->execute([':uid' => $userId]);
$userFeedbackList = $feedbackStmt->fetchAll();


?>

<!DOCTYPE html>
<html lang="ru">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Кабинет программы лояльности</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

    <?php include __DIR__ . '/../header.php'; ?>
    <?php include __DIR__ . '/user_menu.php'; ?>

    <main class="main-content">
        <div class="container">

            <section class="card mb-3">
                <div class="section-header" style="margin-bottom: 0;">
                    <div>
                        <div class="muted-text mb-1">
                            Бонусный счёт № <strong><?= htmlspecialchars($wallet['account_number']) ?></strong>
                        </div>
                        <h1 class="page-title">
                            <?= htmlspecialchars($_SESSION['user']['full_name']) ?>
                        </h1>
                        <p class="text-muted-block">
                            <?= htmlspecialchars($_SESSION['user']['faculty'] ?: 'Московский университет им. С.Ю. Витте') ?>
                            <?php if (!empty($_SESSION['user']['study_group'])): ?>
                                &bull; Группа: <strong>
                                    <?= htmlspecialchars($_SESSION['user']['study_group']) ?>
                                </strong>
                            <?php endif; ?>
                        </p>
                    </div>

                    <div>
                        <span
                            style="display: inline-block; background: <?= htmlspecialchars($wallet['badge_color']) ?>; color: #fff; font-weight: 600; font-size: 0.9rem; padding: 5px 12px; border-radius: 20px;"
                            class="mb-1">
                            Статус:
                            <?= htmlspecialchars($wallet['level_name']) ?> (&times;
                            <?= number_format((float) $wallet['accrual_multiplier'], 2, '.', '') ?>)
                        </span>
                        <div class="text-sm-muted">
                            Обновлено:
                            <?= htmlspecialchars(formatDate($wallet['updated_at'], true)) ?>
                        </div>
                    </div>
                </div>
            </section>

            <section class="grid-3 mb-3">
                <div class="card" style="border-left: 4px solid var(--primary);">
                    <div class="muted-text">Доступный баланс</div>
                    <div class="page-title mt-1" style="color: var(--primary);">
                        <?= (int) $wallet['current_balance'] ?> <span
                            style="font-size: 1rem; font-weight: 500;">баллов</span>
                    </div>
                    <a href="<?= htmlspecialchars('exchange.php') ?>" style="font-size: 0.88rem; font-weight: 500;">
                        Обменять на поощрения &rarr;
                    </a>
                </div>

                <div class="card" style="border-left: 4px solid var(--success);">
                    <div class="muted-text">Всего накоплено / Потрачено</div>
                    <div class="page-title mt-1">
                        <div class="page-title mt-1">
                            <span class="text-success-bold"><?= (int) $wallet['total_earned'] ?></span> /
                            <span class="text-accent-bold"><?= (int) $wallet['total_spent'] ?></span>
                        </div>
                    </div>
                    <a href="<?= htmlspecialchars('transactions.php') ?>" style="font-size: 0.88rem; font-weight: 500;">
                        Полная выписка &rarr;
                    </a>
                </div>

                <div class="card" style="border-left: 4px solid var(--accent);">
                    <div class="muted-text">Активные заявки и заказы</div>
                    <div class="item-title mt-1">
                        На проверке: <span style="color: var(--primary);"><?= $pendingClaimsCount ?></span> &bull;
                        К выдаче: <span class="text-success-bold"><?= $activeOrdersCount ?></span>
                    </div>
                    <a href="<?= htmlspecialchars('submit_activity.php') ?>"
                        style="font-size: 0.88rem; font-weight: 500;">
                        Подать новую заявку &rarr;
                    </a>
                </div>
            </section>

            <section class="card mb-3">
                <div style="margin-bottom: 6px;">
                    <h2 class="card-title" style="margin-bottom: 0;">Статус в программе лояльности</h2>
                    <?php if ($nextLevel): ?>
                        <span class="muted-text">
                            До статуса «<strong>
                                <?= htmlspecialchars($nextLevel['level_name']) ?>
                            </strong>» осталось: <strong>
                                <?= $pointsToNext ?> баллов
                            </strong>
                        </span>
                    <?php else: ?>
                        <span style="font-size: 0.9rem;">
                            Достигнут максимальный уровень программы!
                        </span>
                    <?php endif; ?>
                </div>

                <p class="muted-text">
                    Ваши привилегии:
                    <?= htmlspecialchars($wallet['privileges_text'] ?? 'Базовые привилегии участника программы лояльности.') ?>
                </p>
            </section>

            <section class="card">
                <div>
                    <h2 class="card-title" style="margin-bottom: 0;">Последние операции по счёту</h2>
                    <a href="<?= htmlspecialchars('transactions.php') ?>" class="btn btn-sm mt-1 mb-1 btn-outline">Вся
                        история</a>
                </div>

                <?php if (!empty($recentTransactions)): ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Дата</th>
                                    <th>Основание операции</th>
                                    <th>Код</th>
                                    <th>Сумма</th>
                                    <th>Остаток</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentTransactions as $tran): ?>
                                    <?php $isIncrease = ($tran['operation_type'] === 'increase'); ?>
                                    <tr>
                                        <td>
                                            <?= htmlspecialchars(formatDate($tran['created_at'], true)) ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($tran['reason']) ?>
                                        </td>
                                        <td><span class="role-tag">
                                                <?= htmlspecialchars($tran['reference_code'] ?? '—') ?>
                                            </span></td>
                                        <td class="<?= $isIncrease ? 'success-text-bold' : 'danger-text-bold' ?>">
                                            <?= $isIncrease ? '+' : '-' ?>
                                            <?= (int) $tran['amount'] ?>
                                        </td>
                                        <td><strong>
                                                <?= (int) $tran['balance_after'] ?>
                                            </strong></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="muted-text">
                        По вашему бонусному счёту пока нет операций. Выберите мероприятие и подайте первую заявку на
                        начисление баллов!
                    </p>
                <?php endif; ?>
            </section>

            <section class="card mt-3">
                <div
                    style="display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 12px;">
                    <h2 class="card-title" style="margin-bottom: 0;">Мои обращения</h2>
                    <a href="<?= htmlspecialchars('../contacts.php') ?>" class="btn btn-sm btn-outline">Написать новое
                        обращение</a>
                </div>

                <?php if (!empty($userFeedbackList)): ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Дата</th>
                                    <th>Тема и сообщение</th>
                                    <th>Статус</th>
                                    <th>Ответ сотрудника</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($userFeedbackList as $fb): ?>
                                    <?php $isAnswered = ($fb['status'] === 'answered'); ?>
                                    <tr>
                                        <td style="white-space: nowrap;">
                                            <?= htmlspecialchars(formatDate($fb['created_at'], true)) ?>
                                        </td>
                                        <td>
                                            <strong>
                                                <?= htmlspecialchars($fb['subject']) ?>
                                            </strong>
                                            <div class="muted-text" style="margin-top: 4px; white-space: pre-line;">
                                                <?= htmlspecialchars($fb['message_text']) ?>
                                            </div>
                                        </td>
                                        <td style="white-space: nowrap;">
                                            <span>
                                                <?= $isAnswered ? 'Получен ответ' : 'На рассмотрении' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if (!empty($fb['reply_text'])): ?>
                                                <div style="white-space: pre-line;">
                                                    <?= htmlspecialchars($fb['reply_text']) ?>
                                                </div>
                                            <?php else: ?>
                                                <span class="muted-text">Ожидает ответа</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="muted-text" style="margin-bottom: 0;">
                        Вы ещё не отправляли обращений через форму обратной связи.
                    </p>
                <?php endif; ?>
            </section>

        </div>
    </main>

    <?php include __DIR__ . '/../footer.php'; ?>

</body>

</html>