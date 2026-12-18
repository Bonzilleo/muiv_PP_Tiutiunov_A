<!DOCTYPE html>
<html lang="ru">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Витрина наград</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php include 'header.php' ?>;

    <main class="main-content">
        <div class="container">
            <section class="card" style="margin-bottom: 24px;">
                <h1 style="font-size: 1.65rem; color: var(--primary-dark); margin-bottom: 10px;">
                    Витрина наград МУИВ
                </h1>
                <p style="color: var(--text-muted); max-width: 840px; margin-bottom: 18px;">
                    Обменивайте накопленные бонусные баллы на награды от университета МУИВ.
                </p>

                <form method="get" action=" " style="display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end;">
                    <div style="flex: 1; min-width: 200px;">
                        <label for="type" class="form-label">Категория награды</label>
                        <select name="type" id="type" class="form-control">

                        </select>
                    </div>

                    <div style="flex: 1; min-width: 180px;">
                        <label for="max_points" class="form-label">Максимум баллов</label>
                        <input type="number" name="max_points" id="max_points" class="form-control"
                            value=" " placeholder="Например: 500">
                    </div>

                    <div style="flex: 1; min-width: 190px;">
                        <label for="sort" class="form-label">Сортировка</label>
                        <select name="sort" id="sort" class="form-control">

                        </select>
                    </div>

                    <div style="display: flex; gap: 8px;">
                        <button type="submit" class="btn btn-primary">Применить</button>
                    </div>
                </form>

            </section>

            <section class="grid-3">
                <article class="card" style="display: flex; flex-direction: column; justify-content: space-between;">
                    <p style="color: var(--text-muted); max-width: 840px; margin-bottom: 18px;">
                        Карточка награды
                    </p>
                </article>

            </section>

        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>

</html>