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
                            Сотрудник: ФИО (РОЛЬ)
                        </p>
                    </div>
                    <a href="reports_feedback.php" class="btn btn-outline">Перейти к отчётам и обращениям</a>
                </div>
            </section>

            <section class="grid-3 mb-3">
                <div class="card" style="border-left: 4px solid var(--primary);">
                    <div class="muted-text">Участников программы</div>
                    <div class="page-title mt-1" style="color: var(--primary);">
                        N
                    </div>
                    <a href=" " style="font-size: 0.88rem; font-weight: 500;">Управление пользователями
                        &rarr;</a>
                </div>

                <div class="card" style="border-left: 4px solid var(--accent);">
                    <div class="muted-text">Заявок на проверке</div>
                    <div class="page-title mt-1 text-accent-bold">
                        N
                    </div>
                    <a href=" " style="font-size: 0.88rem; font-weight: 500;">Перейти к модерации &rarr;</a>
                </div>

                <div class="card" style="border-left: 4px solid var(--success);">
                    <div class="muted-text">Активных заказов к выдаче</div>
                    <div class="page-title mt-1 text-success-bold">
                        N
                    </div>
                    <a href=" " style="font-size: 0.88rem; font-weight: 500;">Управление заказами &rarr;</a>
                </div>
            </section>

        </div>
    </main>

    <?php include __DIR__ . '/../footer.php'; ?>

</body>

</html>