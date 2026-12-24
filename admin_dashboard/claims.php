<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../auth.php';

requireRole(['admin', 'manager']);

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
                        <p class="text-muted-block">
                            Проверьте прикреплённые участниками подтверждающие документы и примите решение по заявке.
                        </p>
                    </div>
                </div>

                <div style="display: flex; gap: 8px; flex-wrap: wrap;">

                </div>
            </section>

            <section class="card">
                <h2 class="card-title">Список заявок
                </h2>

                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>№ / Дата</th>
                                <th>Участник</th>
                                <th>Мероприятие и комментарий</th>
                                <th>Файл</th>
                                <th>Статус / Баллы</th>
                                <th style="min-width: 260px;">Решение по заявке</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>

            </section>

        </div>
    </main>

    <?php include __DIR__ . '/../footer.php'; ?>

</body>

</html>