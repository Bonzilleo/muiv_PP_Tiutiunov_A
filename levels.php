<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Уровни лояльности</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php include 'header.php' ?>;

    <main class="main-content">
        <div class="container">

            <section class="card" style="margin-bottom: 24px;">
                <h1 style="font-size: 1.65rem; color: var(--primary-dark); margin-bottom: 10px;">
                    Уровни и привилегии программы лояльности
                </h1>
                <p style="color: var(--text-muted); max-width: 840px;">
                    Ваш статус в программе лояльности МУИВ определяется суммой всех накопленных баллов за время
                    обучения.
                    Чем выше уровень, тем больше коэффициент при начислении последующих баллов за
                    и тем шире список доступных наград.
                </p>
            </section>

            <section class="card" style="margin-bottom: 24px;">
                <h2 style="font-size: 1.2rem; color: var(--primary-dark); margin-bottom: 14px;">
                    Сравнительная таблица статусов
                </h2>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Уровень</th>
                                <th>Порог баллов</th>
                                <th>Множитель начисления</th>
                                <th>Ключевые привилегии</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </section>

            <section class="card">
                <h3 style="font-size: 1.1rem; color: var(--primary-dark); margin-bottom: 8px;">
                    Как рассчитывается бонус с учётом уровня?
                </h3>
                <p style="font-size: 0.93rem; color: var(--text-muted);">
                    При подтверждении заявки менеджером базовый номинал мероприятия умножается на коэффициент вашего
                    текущего уровня с округлением до целого числа в большую сторону. Повышение уровня происходит
                    автоматически при
                    достижении необходимого объёма накопленных баллов. Ваш уровень сохраняется после обмена баллов на
                    награды.
                </p>
            </section>

        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>

</html>