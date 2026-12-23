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

    <?php include __DIR__ . '/../header.php' ?>;

    <main class="main-content">
        <div class="container">

            <section class="card mb-3">
                <div class="section-header" style="margin-bottom: 0;">
                    <div>
                        <div class="muted-text mb-1">
                            Бонусный счёт № <strong>
                                
                            </strong>
                        </div>
                    </div>
                </div>
            </section>

            <section class="grid-3 mb-3">
                <div class="card" style="border-left: 4px solid var(--primary);">
                    <div class="muted-text">Доступный баланс</div>
                    <div class="page-title mt-1" style="color: var(--primary);">

                    </div>
                    <a href=" " style="font-size: 0.88rem; font-weight: 500;">
                        Обменять на поощрения &rarr;
                    </a>
                </div>

                <div class="card" style="border-left: 4px solid var(--success);">
                    <div class="muted-text">Всего накоплено / Потрачено</div>
                    <div class="page-title mt-1">
                        <span class="text-success-bold">+
                            
                        </span> /
                        <span class="text-accent-bold">-
                            
                        </span>
                    </div>
                    <a href=" " style="font-size: 0.88rem; font-weight: 500;">
                        Полная выписка и экспорт &rarr;
                    </a>
                </div>

                <div class="card" style="border-left: 4px solid var(--accent);">
                    <div class="muted-text">Активные заявки и заказы</div>
                    <div class="item-title mt-1">
                        На проверке: <span style="color: var(--primary);">

                        </span> &bull;
                        К выдаче: <span class="text-success-bold">

                        </span>
                    </div>
                    <a href=" " style="font-size: 0.88rem; font-weight: 500;">
                        Подать новую заявку &rarr;
                    </a>
                </div>
            </section>

            <section class="card mb-3">
                <div class="section-header">
                    <h2 class="card-title" style="margin-bottom: 0;">Прогресс уровня лояльности</h2>

                </div>

                <p class="muted-text">
                    Ваши привилегии:

                </p>
            </section>

            <section class="card">
                <div class="section-header">
                    <h2 class="card-title" style="margin-bottom: 0;">Последние операции по счёту</h2>
                    <a href=" " class="btn btn-sm btn-outline">Вся история</a>
                </div>

            </section>


        </div>
    </main>

    <?php include __DIR__ . '/../footer.php'; ?>

</body>

</html>