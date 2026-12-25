<!DOCTYPE html>
<html lang="ru">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Обратная связь и отчеты</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <?php include __DIR__ . '/../header.php'; ?>
    <?php include __DIR__ . '/admin_menu.php'; ?>
    <main class="main-content">
        <div class="container">

            <section class="card mb-3">
                <div class="section-header" style="margin-bottom: 8px;">
                    <div>
                        <h1 class="page-title">Сводная отчётность и обращения</h1>
                        <p class="muted-text">
                            Формирование отчётных документов по активности участников, выданным наградам и журналу
                            обращений обратной связи.
                        </p>
                    </div>
                    <div class="mt-2" style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <a href=" " class="btn btn-primary">
                            Сводная ведомость (.xlsx)
                        </a>
                        <a href=" " class="btn btn-outline">
                            Аналитическая справка (.docx)
                        </a>
                        <a href=" " class="btn btn-outline">
                            Журнал обращений (.docx)
                        </a>
                    </div>
                </div>
            </section>

            <section class="card mb-3">
                <h2 class="card-title">Входящие обращения обратной связи</h2>

                <div style="display: flex; gap: 8px; flex-wrap: wrap;" class="mb-2">
                    <a href=" "
                        class="btn btn-sm">Новые</a>
                    <a href=" "
                        class="btn btn-sm">Отвеченные</a>
                    <a href=" "
                        class="btn btn-sm">Все обращения</a>
                </div>

                <form method="get" action=" " style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <input type="hidden" name="status" value=" ">
                    <input type="text" name="q" class="form-control" style="max-width: 380px;"
                        value=" " placeholder="Поиск по ФИО, email или теме...">
                    <button type="submit" class="btn btn-primary">Найти</button>
                </form>
            </section>

            <section class="card">
                <h2 class="card-title">Список обращений</h2>

                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>№ / Дата</th>
                                    <th>Отправитель</th>
                                    <th>Тема и текст вопроса</th>
                                    <th>Статус</th>
                                    <th style="min-width: 280px;">Комментарий менеджера</th>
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