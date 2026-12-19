<!DOCTYPE html>
<html lang="ru">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Новости программы лояльности</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php include 'header.php' ?>;

    <main class="main-content">
        <div class="container">

            <section class="card" style="margin-bottom: 24px;">
                <h1 style="font-size: 1.65rem; color: var(--primary-dark); margin-bottom: 10px;">
                    Новости и специальные предложения программы лояльности
                </h1>
                <p style="color: var(--text-muted); max-width: 840px; margin-bottom: 18px;">
                    Следите за обновлениями по мероприятиям университета и пополнением витрины наград университета.
                </p>

                <form method="get" action=" " style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <input type="text" name="q" class="form-control" style="max-width: 420px;" value=" ";>
                    <button type="submit" class="btn btn-primary">Найти</button>
                </form>
            </section>

            <section class="grid-3" style="margin-bottom: 24px;">
                <article class="card" style="display: flex; flex-direction: column; justify-content: space-between;">
                     <div>
                        <img src=" " alt="Фотография новости" style="width: 100%; height: 170px; object-fit: cover; border-radius: 6px; margin-bottom: 12px;">

                        <div style="font-size: 0.82rem; color: var(--text-muted); margin-bottom: 6px;">
                                Дата публикации новости - WIP; Автор - WIP
                        </div>

                        <h2 style="font-size: 1.1rem; margin-bottom: 8px;">
                            <a href=" " style="color: var(--primary-dark);">
                                    Заголовок новости
                            </a>
                        </h2>

                        <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 14px;">
                                Обрезанное содержание новости до ~150 символов
                        </p>
                    </div>

                    <div style="border-top: 1px solid var(--border-color); padding-top: 10px;">
                        <a href=" " style="font-size: 0.9rem; font-weight: 500;">
                                Читать полностью &rarr;
                        </a>
                    </div>       
                </article>
            </section>

        </div>
    </main>


    <?php include 'footer.php'; ?>

</body>

</html>