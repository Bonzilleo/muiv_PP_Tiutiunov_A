<!DOCTYPE html>
<html lang="ru">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Обмен баллов</title>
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
                        <h1 class="page-title">Обмен баллов на награды</h1>
                        <p class="muted-text">
                            Выберите награду из витрины. После подтверждения баллы спишутся со счёта.
                        </p>
                    </div>
                    <div class="card" style="padding: 12px 18px; border-left: 4px solid var(--primary);">
                        <div class="muted-text">Доступный баланс:</div>
                        <div class="page-title" style="color: var(--primary); margin-bottom: 2px;">
                            N баллов
                        </div>
                        <div class="muted-text">Статус:
                        </div>
                    </div>
                </div>
            </section>

            <section class="grid-3">
                <article class="card card-flex">
                    <div>
                        <div class="section-header" style="margin-bottom: 8px;">
                            <span class="role-tag">
                                Тип награды
                            </span>
                            <span style="font-size: 0.78rem; font-weight: 600; padding: 2px 8px; border-radius: 12px;">
                                От уровня: Уровень
                            </span>
                        </div>

                        <h2 class="item-title">
                            Название
                        </h2>

                        <p class="muted-text mb-2">
                            Описание
                        </p>

                    </div>

                    <div>
                        <div class="mb-1">
                            В наличии: <strong> N шт. </strong>
                        </div>

                        <div class="mb-1">
                            <span class="muted-text">Стоимость:</span>
                            <strong> N баллов </strong>
                        </div>

                        <button type="button" class="btn btn-outline btn-sm" style="width: 100%; opacity: 0.6;"
                            disabled>
                            Нет в наличии
                        </button>
                    </div>
                </article>
            </section>

        </div>
    </main>

    <?php include __DIR__ . '/../footer.php'; ?>

</body>

</html>