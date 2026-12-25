<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../auth.php';

requireRole(['admin', 'manager']);

// Сводные показатели по системе лояльности
$generalStats = [
    'students_count',
    'pending_claims',
    'active_orders'
];

$studentsCount = $pdo->query("SELECT COUNT(*) FROM users u JOIN roles r ON u.role_id = r.role_id WHERE r.role_code = 'student'")->fetchColumn();
$generalStats['students_count'] = $studentsCount;

$pendingClaimsCount = $pdo->query("SELECT COUNT(*) FROM activity_claims WHERE status = 'pending'")->fetchColumn();
$generalStats['pending_claims'] = $pendingClaimsCount;

$activeOrdersCount = $pdo->query("SELECT COUNT(*) FROM reward_orders WHERE status IN ('new', 'ready')")->fetchColumn();
$generalStats['active_orders'] = $activeOrdersCount;

// Последние 5 заявок, ожидающих проверки
$latestPendingClaims = $pdo->query(
    "SELECT ac.claim_id, ac.created_at, u.full_name, u.study_group, a.title AS activity_title, a.points_reward
     FROM activity_claims ac
     JOIN users u ON ac.user_id = u.user_id
     JOIN activities a ON ac.activity_id = a.activity_id
     WHERE ac.status = 'pending'
     ORDER BY ac.created_at ASC
     LIMIT 5"
)->fetchAll();

// Последние 5 новых заказов на поощрения
$latestOrders = $pdo->query(
    "SELECT o.order_id, o.pickup_code, o.points_spent, o.status, o.created_at,
            u.full_name, r.title AS reward_title
     FROM reward_orders o
     JOIN users u ON o.user_id = u.user_id
     JOIN rewards r ON o.reward_id = r.reward_id
     WHERE o.status IN ('new', 'ready')
     ORDER BY o.created_at DESC
     LIMIT 5"
)->fetchAll();

?>

<!DOCTYPE html>
<html lang="ru">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Панель управления</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <?php include __DIR__ . '/../header.php'; ?>
    <?php include __DIR__ . '/admin_menu.php'; ?>

    <main class="main-content">
        <div class="container">
            <section class="card mb-3">
                <div class="section-header" style="margin-bottom: 0;">
                    <div>
                        <h1 class="page-title">Панель управления программой лояльности</h1>
                        <p class="muted-text">
                            Сотрудник: <strong><?= htmlspecialchars($_SESSION['user']['full_name']) ?></strong>
                            (<span class="role-tag"><?= htmlspecialchars($_SESSION['user']['role_name']) ?></span>)
                        </p>
                    </div>
                    <a href=" " class="btn btn-outline">Перейти к отчётам и обращениям</a>
                </div>
            </section>

            <section class="grid-3 mb-3">
                <div class="card" style="border-left: 4px solid var(--primary);">
                    <div class="muted-text">Участников программы</div>
                    <div class="page-title mt-1" style="color: var(--primary);">
                        <?= $generalStats['students_count'] ?>
                    </div>
                    <a href="users.php"" style=" font-size: 0.88rem; font-weight: 500;">Управление пользователями
                        &rarr;</a>
                </div>

                <div class="card" style="border-left: 4px solid var(--accent);">
                    <div class="muted-text">Заявок на проверке</div>
                    <div class="page-title mt-1" style="color: var(--primary);">
                        <?= $generalStats['pending_claims'] ?>
                    </div>
                    <a href="claims.php" style="font-size: 0.88rem; font-weight: 500;">Модерация заявок &rarr;</a>
                </div>

                <div class="card" style="border-left: 4px solid var(--success);">
                    <div class="muted-text">Активных заказов к выдаче</div>
                    <div class="page-title mt-1" style="color: var(--primary);">
                        <?= $generalStats['active_orders'] ?>
                    </div>
                    <a href="orders.php" style="font-size: 0.88rem; font-weight: 500;">Управление заказами &rarr;</a>
                </div>
            </section>

            <section class="card mb-3">
                <div class="section-header">
                    <h2 class="card-title" style="margin-bottom: 0;">Заявки на начисление баллов, ожидающие проверки
                    </h2>
                    <a href="claims.php" class="btn btn-sm btn-outline">Все заявки</a>
                </div>

                <?php if (!empty($latestPendingClaims)): ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>№</th>
                                    <th>Дата</th>
                                    <th>Участник</th>
                                    <th>Группа</th>
                                    <th>Мероприятие</th>
                                    <th>Базовый номинал</th>
                                    <th>Действие</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($latestPendingClaims as $claim): ?>
                                    <tr>
                                        <td>#
                                            <?= (int) $claim['claim_id'] ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars(formatDate($claim['created_at'], true)) ?>
                                        </td>
                                        <td><strong>
                                                <?= htmlspecialchars($claim['full_name']) ?>
                                            </strong></td>
                                        <td>
                                            <?= htmlspecialchars($claim['study_group'] ?: '—') ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($claim['activity_title']) ?>
                                        </td>
                                        <td class="success-text-bold">+
                                            <?= (int) $claim['points_reward'] ?>
                                        </td>
                                        <td>
                                            <a href="claims.php" class="btn btn-sm btn-primary">Проверить</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="muted-text">Новых заявок на рассмотрении нет.</p>
                <?php endif; ?>
            </section>

            <section class="card">
                <div class="section-header">
                    <h2 class="card-title" style="margin-bottom: 0;">Активные заказы поощрений</h2>
                    <a href="orders.php" class="btn btn-sm btn-outline">Все заказы</a>
                </div>

                <?php if (!empty($latestOrders)): ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>№</th>
                                    <th>Дата</th>
                                    <th>Участник</th>
                                    <th>Поощрение</th>
                                    <th>Код получения</th>
                                    <th>Статус</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($latestOrders as $order): ?>
                                    <tr>
                                        <td>
                                            <?= (int) $order['order_id'] ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars(formatDate($order['created_at'], true)) ?>
                                        </td>
                                        <td><strong>
                                                <?= htmlspecialchars($order['full_name']) ?>
                                            </strong></td>
                                        <td>
                                            <?= htmlspecialchars($order['reward_title']) ?>
                                        </td>
                                        <td><span class="role-tag">
                                                <?= htmlspecialchars($order['pickup_code']) ?>
                                            </span></td>
                                        <td>
                                            <span>
                                                <?= $order['status'] === 'ready' ? 'Готов к выдаче' : 'Новый' ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="muted-text">Активных заказов, ожидающих выдачи, сейчас нет.</p>
                <?php endif; ?>
            </section>

        </div>
    </main>

    <?php include __DIR__ . '/../footer.php'; ?>

</body>

</html>