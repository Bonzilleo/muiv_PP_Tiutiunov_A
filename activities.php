<!DOCTYPE html>
<html lang="ru">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Каталог мероприятий</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php include 'header.php' ?>;

    <main class="main-content">
        <div class="container">

            <section class="card" style="margin-bottom: 24px;">
                <h1 style="font-size: 1.65rem; color: var(--primary-dark); margin-bottom: 10px;">
                    Каталог мероприятий и активностей МУИВ
                </h1>
                <p style="color: var(--text-muted); max-width: 840px; margin-bottom: 18px;">
                    Выберите направление деятельности, примите участие в мероприятии или активности
                    и подайте заявку с подтверждающим документом в личном кабинете для зачисления бонусных баллов.
                </p>

                <form method="get" action=" " style="display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end;">
                    <div style="flex: 1; min-width: 220px;">
                        <label for="category" class="form-label">Направление активности</label>
                        <select name="category" id="category" class="form-control">
                            <option value="0">Все направления</option>

                        </select>
                    </div>

                    <div style="flex: 2; min-width: 240px;">
                        <label for="q" class="form-label">Поиск по названию</label>

                    </div>

                    <div style="display: flex; gap: 8px;">
                        <button type="submit" class="btn btn-primary">Найти</button>
                        <a href=" " class="btn btn-outline">Сбросить</a>
                    </div>
                </form>
            </section>

            <section class="grid-3">
                <article class="card" style="display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 10px; flex-wrap: wrap;">
                            <span class="role-tag">Категория мероприятия</span>
                            <strong style="color: var(--accent); font-size: 1.05rem;">
                            N баллов
                            </strong>
                        </div>

                        <h2 style="font-size: 1.12rem; color: var(--primary-dark); margin-bottom: 8px;">
                            Название мероприятия
                        </h2>

                        <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 14px;">
                            Описание мероприятия
                        </p>
                    </div>

                    <div style="border-top: 1px solid var(--border-color); padding-top: 12px; font-size: 0.86rem; color: var(--text-muted);">
                        <div style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 6px; margin-bottom: 10px;">
                            <span>Дата проведения: <strong> ДАТА </strong></span>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap;">
                            <span>Организатор: Университет </span>
                        </div>
                    </div>
                </article>
            </section>

        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>

</html>