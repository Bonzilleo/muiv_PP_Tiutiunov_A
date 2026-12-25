<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../auth.php';

requireRole(['admin', 'manager']);

$managerId = (int) $_SESSION['user']['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Попытка массового подверждения заявок
        if (!empty($_POST['bulk_action'])) {
            $selectedIds = array_map('intval', $_POST['selected_orders'] ?? []);
            $selectedIds = array_filter($selectedIds, fn(int $id): bool => $id > 0);

            if (empty($selectedIds)) {
                redirect('admin_dashboard/orders.php');
            }

            $placeholders = implode(',', array_fill(0, count($selectedIds), '?'));

            if ($_POST['bulk_action'] === 'bulk_ready') {
                $stmt = $pdo->prepare("UPDATE reward_orders SET status = 'ready' WHERE status = 'new' AND order_id IN ($placeholders)");
                $stmt->execute($selectedIds);
            } elseif ($_POST['bulk_action'] === 'bulk_issued') {
                $stmt = $pdo->prepare("UPDATE reward_orders SET status = 'issued', issued_at = NOW() WHERE status IN ('new', 'ready') AND order_id IN ($placeholders)");
                $stmt->execute($selectedIds);
            }
            redirect('admin_dashboard/orders.php');
        }

        // Одиночное подтверждение или отказ заявки
        if (!empty($_POST['row_action']) && str_contains($_POST['row_action'], ':')) {
            [$action, $idStr] = explode(':', $_POST['row_action'], 2);
            $orderId = (int) $idStr;

            if ($action === 'ready') {
                $pdo->prepare("UPDATE reward_orders SET status = 'ready' WHERE order_id = :oid AND status = 'new'")
                    ->execute([':oid' => $orderId]);
            } elseif ($action === 'issued') {
                $pdo->prepare("UPDATE reward_orders SET status = 'issued', issued_at = NOW() WHERE order_id = :oid AND status IN ('new', 'ready')")
                    ->execute([':oid' => $orderId]);
            } elseif ($action === 'cancel') {
                $pdo->beginTransaction();
                $orderStmt = $pdo->prepare("SELECT reward_id FROM reward_orders WHERE order_id = :oid AND status IN ('new', 'ready') FOR UPDATE");
                $orderStmt->execute([':oid' => $orderId]);
                $rewardId = (int) $orderStmt->fetchColumn();

                // Если заказ отменен, возвращаем товар на склад, а баллы нет.
                if ($rewardId > 0) {
                    $pdo->prepare("UPDATE reward_orders SET status = 'cancelled' WHERE order_id = :oid")
                        ->execute([':oid' => $orderId]);
                    $pdo->prepare("UPDATE rewards SET stock_qty = stock_qty + 1 WHERE reward_id = :rid")
                        ->execute([':rid' => $rewardId]);
                }
                $pdo->commit();
            }
            redirect('admin_dashboard/orders.php');
        }
    } catch (Throwable $e) {
        redirect('admin_dashboard/orders.php');
    }
}

// Фильтрация и поиск
$statusFilter = $_GET['status'] ?? 'active';
$searchQuery = trim($_GET['q'] ?? '');

$sql = "SELECT o.order_id, o.points_spent, o.pickup_code, o.pickup_location, o.status, o.created_at, o.issued_at,
               u.full_name, u.study_group, u.student_card_number,
               r.title AS reward_title
        FROM reward_orders o
        JOIN users u ON o.user_id = u.user_id
        JOIN rewards r ON o.reward_id = r.reward_id
        WHERE 1=1";
$params = [];

if ($statusFilter === 'active') {
    $sql .= " AND o.status IN ('new', 'ready')";
} elseif (in_array($statusFilter, ['new', 'ready', 'issued', 'cancelled'], true)) {
    $sql .= " AND o.status = :status";
    $params[':status'] = $statusFilter;
}

if ($searchQuery !== '') {
    $sql .= " AND (o.pickup_code LIKE :q1 OR u.full_name LIKE :q2 OR r.title LIKE :q3)";
    $likeValue = '%' . $searchQuery . '%';
    $params[':q1'] = $likeValue;
    $params[':q2'] = $likeValue;
    $params[':q3'] = $likeValue;
}

$sql .= " ORDER BY o.created_at DESC, o.order_id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

?>


<!DOCTYPE html>
<html lang="ru">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Управление заказами</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <?php include __DIR__ . '/../header.php'; ?>
    <?php include __DIR__ . '/admin_menu.php'; ?>

    <main class="main-content">
        <div class="container">

            <section class="card mb-3">
                <h1 class="page-title">Управление заказами</h1>
                <p class="muted-text mb-2">
                    Контролируйте заявки участников на обмен баллов, подтверждайте готовность и фиксируйте выдачу
                    наград.
                </p>

                <div style="display: flex; gap: 8px; flex-wrap: wrap;" class="mb-2">
                    <a href="orders.php?status=active"
                        class="btn btn-sm <?= $statusFilter === 'active' ? 'btn-primary' : 'btn-outline' ?>">Активные
                        (Новые и к
                        выдаче)</a>
                    <a href="orders.php?status=new"
                        class="btn btn-sm <?= $statusFilter === 'new' ? 'btn-primary' : 'btn-outline' ?>">Новые</a>
                    <a href="orders.php?status=ready"
                        class="btn btn-sm <?= $statusFilter === 'ready' ? 'btn-primary' : 'btn-outline' ?>">Готовы к
                        выдаче</a>
                    <a href="orders.php?status=issued"
                        class="btn btn-sm <?= $statusFilter === 'issued' ? 'btn-primary' : 'btn-outline' ?>">Выданные</a>
                    <a href="orders.php?status=cancelled"
                        class="btn btn-sm <?= $statusFilter === 'cancelled' ? 'btn-primary' : 'btn-outline' ?>">Отменённые</a>
                    <a href="orders.php?status=all"
                        class="btn btn-sm <?= $statusFilter === 'all' ? 'btn-primary' : 'btn-outline' ?>">Все</a>
                </div>

                <form method="get" action="orders.php" style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <input type="hidden" name="status" value="<?= htmlspecialchars($statusFilter) ?>">
                    <input type="text" name="q" class="form-control" style="max-width: 380px;"
                        value="<?= htmlspecialchars($searchQuery) ?>"
                        placeholder="Поиск по коду получения, ФИО или награде...">
                    <button type="submit" class="btn btn-primary">Найти</button>
                    <?php if ($searchQuery !== ''): ?>
                        <a href="orders.php?status=<?= htmlspecialchars($statusFilter) ?>"
                            class="btn btn-outline">Сбросить</a>
                    <?php endif; ?>
                </form>
            </section>

            <section class="card mt-2">
                <form method="post" action="orders.php">
                    <div class="section-header">
                        <h2 class="card-title" style="margin-bottom: 0;">Массовые действия</h2>
                        <div class="mt-1" style="display: flex; gap: 8px; flex-wrap: wrap;">
                            <button type="submit" name="bulk_action" value="bulk_ready" class="btn btn-sm btn-outline">
                                Все выбранные &rarr; «Готов к выдаче»
                            </button>
                            <button type="submit" name="bulk_action" value="bulk_issued" class="btn btn-sm btn-primary">
                                Все выбранные &rarr; «Выдан»
                            </button>
                        </div>
                    </div>
                    <?php if (!empty($orders)): ?>
                        <section class="mt-3">
                            <form method="post" action="orders.php">
                                <div class="section-header ">
                                    <h2 class="card-title">Список заказов</h2>
                                </div>
                                <div class="table-responsive">
                                    <table class="data-table">
                                        <thead>
                                            <tr>
                                                <th style="width: 36px;"><input type="checkbox" id="selectAllOrders"
                                                        title="Выбрать все"></th>
                                                <th>№ / Дата</th>
                                                <th>Участник</th>
                                                <th>Поощрение</th>
                                                <th>Код выдачи</th>
                                                <th>Статус</th>
                                                <th>Действия</th>
                                            </tr>
                                        </thead>
                                        <?php
                                        $statusMap = [
                                            'new' => ['label' => 'Оформлен'],
                                            'ready' => ['label' => 'Готов к выдаче'],
                                            'issued' => ['label' => 'Выдан'],
                                            'cancelled' => ['label' => 'Отменён'],
                                        ];
                                        foreach ($orders as $ord):
                                            $st = $statusMap[$ord['status']] ?? ['label' => $ord['status'], 'class' => ''];
                                            ?>
                                            <tr>
                                                <td>
                                                    <?php if (in_array($ord['status'], ['new', 'ready'], true)): ?>
                                                        <input type="checkbox" name="selected_orders[]"
                                                            value="<?= (int) $ord['order_id'] ?>" class="order-checkbox">
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <strong>#
                                                        <?= (int) $ord['order_id'] ?>
                                                    </strong><br>
                                                    <span class="text-sm-muted">
                                                        <?= htmlspecialchars(formatDate($ord['created_at'], true)) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <strong>
                                                        <?= htmlspecialchars($ord['full_name']) ?>
                                                    </strong><br>
                                                    <span class="text-sm-muted">
                                                        <?= htmlspecialchars($ord['study_group'] ?: 'Без группы') ?> &bull;
                                                        <?= htmlspecialchars($ord['student_card_number'] ?: '—') ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <strong>
                                                        <?= htmlspecialchars($ord['reward_title']) ?>
                                                    </strong><br>
                                                    <span class="text-sm-muted">Списано:
                                                        <?= (int) $ord['points_spent'] ?> баллов
                                                    </span>
                                                </td>
                                                <td><span class="role-tag">
                                                        <?= htmlspecialchars($ord['pickup_code']) ?>
                                                    </span></td>
                                                <td>
                                                    <span>
                                                        <?= htmlspecialchars($st['label']) ?>
                                                    </span>
                                                    <?php if (!empty($ord['issued_at'])): ?>
                                                        <div class="text-sm-muted">
                                                            <?= htmlspecialchars(formatDate($ord['issued_at'], true)) ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                                                        <?php if ($ord['status'] === 'new'): ?>
                                                            <button type="submit" name="row_action"
                                                                value="ready:<?= (int) $ord['order_id'] ?>"
                                                                class="btn btn-sm btn-outline">
                                                                Готов к выдаче
                                                            </button>
                                                        <?php endif; ?>
                                                        <?php if (in_array($ord['status'], ['new', 'ready'], true)): ?>
                                                            <button type="submit" name="row_action"
                                                                value="issued:<?= (int) $ord['order_id'] ?>"
                                                                class="btn btn-sm btn-primary">
                                                                Выдать
                                                            </button>
                                                            <button type="submit" name="row_action"
                                                                value="cancel:<?= (int) $ord['order_id'] ?>"
                                                                class="btn btn-sm btn-outline"
                                                                onclick="return confirm('Отменить заказ #<?= (int) $ord['order_id'] ?>?');">
                                                                Отменить
                                                            </button>
                                                        <?php endif; ?>
                                                        <?php if (in_array($ord['status'], ['issued', 'cancelled'], true)): ?>
                                                            <span class="text-sm-muted">—</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </table>
                                </div>
                        </section>
                    <?php else: ?>
                        <p class="muted-text mt-2">По заданным фильтрам заказов не найдено.</p>
                    <?php endif; ?>
            </section>
        </div>
    </main>

    <?php include __DIR__ . '/../footer.php'; ?>

</body>

</html>

<script>
    // Скрипт JS для выделения чекбокса всех видимых заказов, если отмечен чекбокс в столбце таблицы
    document.addEventListener('DOMContentLoaded', function () {
        const selectAll = document.getElementById('selectAllOrders');
        if (selectAll) {
            selectAll.addEventListener('change', function () {
                document.querySelectorAll('.order-checkbox').forEach(function (cb) {
                    cb.checked = selectAll.checked;
                });
            });
        }
    });
</script>