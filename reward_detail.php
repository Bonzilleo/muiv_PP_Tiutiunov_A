<!DOCTYPE html>
<html lang="ru">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Описание награды</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php include 'header.php' ?>;

    <main class="main-content">
        <div class="container">

            <section class="card" style="margin-bottom: 24px;">
                <div
                    style="display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 14px;">
                    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                        <span class="role-tag">
                            Категория
                        </span>
                        <span
                            style="font-size: 0.82rem; font-weight: 600; padding: 3px 10px; border-radius: var(--radius);">
                            Минимальный статус:

                        </span>
                    </div>
                </div>

                <h1 style="font-size: 1.65rem; color: var(--primary-dark); margin-bottom: 16px;">
                    Название награды
                </h1>

                <div style="align-items: start;">
                    <div>
                        <div style="border-radius: var(--radius); padding: 48px 20px; text-align: center; color: var(--text-muted); margin-bottom: 16px;">
                            <strong style="display: block; font-size: 1.05rem; color: var(--primary-dark); margin-bottom: 4px;">
                                Ссылка на фото
                            </strong>
                        </div>

                        <h2 style="font-size: 1.15rem; color: var(--primary-dark); margin-bottom: 8px;">
                            Описание
                        </h2>

                        <p style="font-size: 0.96rem; color: var(--text-main); line-height: 1.65; margin-bottom: 14px;">
                            Описание награды
                        </p>

                        <h2 style="font-size: 1.15rem; color: var(--primary-dark); margin-bottom: 8px;">
                            Стоимость
                        </h2>

                        <p style="font-size: 1.25rem; font-weight: 700; color: var(--accent); margin-bottom: 14px;">
                            N баллов
                        </p>

                        <p style="margin-bottom: 6px;">
                            В наличии: <strong> WIP </strong>
                        </p>
                    </div>
                </div>
            </section>


        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>

</html>