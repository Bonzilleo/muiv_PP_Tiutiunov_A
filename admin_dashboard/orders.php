<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../auth.php';

requireRole(['admin', 'manager']);

$managerId = (int) $_SESSION['user']['user_id'];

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
                    <a href="orders.php?status=active" class="btn btn-sm">Активные (Новые и к
                        выдаче)</a>
                    <a href="orders.php?status=new" class="btn btn-sm">Новые</a>
                    <a href="orders.php?status=ready" class="btn btn-sm">Готовы к выдаче</a>
                    <a href="orders.php?status=issued" class="btn btn-sm">Выданные</a>
                    <a href="orders.php?status=cancelled" class="btn btn-sm">Отменённые</a>
                    <a href="orders.php?status=all" class="btn btn-sm">Все</a>
                </div>

                <form method="get" action=" " style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <input type="hidden" name="status" value=" ">
                    <input type="text" name="q" class="form-control" style="max-width: 380px;" value=" "
                        placeholder="Поиск по коду получения (MUIV-...), ФИО или награде...">
                    <button type="submit" class="btn btn-primary">Найти</button>

                </form>
            </section>

            <section class="card mt-2">
                <form method="post" action=" ">
                    <div class="section-header">
                    <section>
                        <form method="post" action=" ">
                            <div class="section-header">
                                <h2 class="card-title" style="margin-bottom: 0;">Массовые действия</h2>
                                <div class="mt-1" style="display: flex; gap: 8px; flex-wrap: wrap;">
                                    <button type="submit" name="bulk_action" value="bulk_ready"
                                        class="btn btn-sm btn-outline">
                                        Все выбранные &rarr; «Готов к выдаче»
                                    </button>
                                    <button type="submit" name="bulk_action" value="bulk_issued"
                                        class="btn btn-sm btn-primary">
                                        Все выбранные &rarr; «Выдан»
                                    </button>
                                </div>
                            </div>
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
                                        </table>
                                    </div>
                            </section>
                    </section>
            </section>

        </div>
    </main>

    <?php include __DIR__ . '/../footer.php'; ?>

</body>

</html>