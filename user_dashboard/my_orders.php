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

                        </tbody>
                    </table>
                </div>
            </section>

        </div>
    </main>

    <?php include __DIR__ . '/../footer.php'; ?>

</body>

</html>