<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../auth.php';

$userId = (int) $_SESSION['user']['user_id'];

// Получаем список всех заказов текущего участника
$ordersStmt = $pdo->prepare(
    "SELECT o.order_id, o.points_spent, o.pickup_code, o.pickup_location, o.status, o.created_at, o.issued_at,
            r.title AS reward_title, r.reward_type
     FROM reward_orders o
     JOIN rewards r ON o.reward_id = r.reward_id
     WHERE o.user_id = :uid
     ORDER BY o.created_at DESC, o.order_id DESC"
);

$ordersStmt->execute([':uid' => $userId]);
$orders = $ordersStmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="ru">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Мои заказы</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

    <?php include __DIR__ . '/../header.php'; ?>
    <?php include __DIR__ . '/user_menu.php'; ?>

    <main class="main-content">
        <div class="container">
            <section class="card mb-3">
                <div class="section-header" style="margin-bottom: 6px;">
                    <div>
                        <h1 class="page-title">Мои заказы и награды</h1>
                        <p class="muted-text">
                            Здесь отображаются все оформленные вами обмены баллов.
                        </p>
                    </div>
                </div>
            </section>

            <section class="card">
                <h2 class="card-title">Список заказов</h2>

                <?php if (!empty($orders)): ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>№</th>
                                    <th>Дата заказа</th>
                                    <th>Награда</th>
                                    <th>Списано</th>
                                    <th>Код получения</th>
                                    <th>Пункт выдачи</th>
                                    <th>Статус</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                    <?php
                                    $statusMap = [
                                        'new' => ['label' => 'Оформлен'],
                                        'ready' => ['label' => 'Готов к выдаче'],
                                        'issued' => ['label' => 'Выдан'],
                                        'cancelled' => ['label' => 'Отменён'],
                                    ];
                                    $st = $statusMap[$order['status']] ?? ['label' => $order['status']];
                                    ?>
                                    <tr>
                                        <td>
                                            <?= (int) $order['order_id'] ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars(formatDate($order['created_at'], true)) ?>
                                        </td>
                                        <td>
                                            <strong>
                                                <?= htmlspecialchars($order['reward_title']) ?>
                                            </strong>
                                        </td>
                                        <td>
                                            <?= (int) $order['points_spent'] ?>
                                        </td>
                                        <td><span class="role-tag">
                                                <?= htmlspecialchars($order['pickup_code']) ?>
                                            </span></td>
                                        <td class="muted-text">
                                            <?= htmlspecialchars($order['pickup_location'] ?? 'Кафедра МУИВ') ?>
                                        </td>
                                        <td>
                                            <span>
                                                <?= htmlspecialchars($st['label']) ?>
                                            </span>
                                            <?php if (!empty($ord['issued_at'])): ?>
                                                <div class="muted-text">
                                                    <?= htmlspecialchars(formatDate($ord['issued_at'])) ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="muted-text mb-2">
                        У вас пока нет оформленных заказов на поощрения.
                    </p>
                    <a href="exchange.php" class="btn btn-primary">Перейти к обмену баллов</a>
                <?php endif; ?>
            </section>
        </div>
    </main>

    <?php include __DIR__ . '/../footer.php'; ?>

</body>

</html>