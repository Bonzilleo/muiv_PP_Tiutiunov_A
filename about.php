<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Кабинет программы лояльности</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php include 'header.php' ?>;

    <main class="main-content">
        <div class="container">
            <section class="card" style="margin-bottom: 24px;">
                <h1 style="font-size: 1.65rem; color: var(--primary-dark); margin-bottom: 12px;">
                    О программе лояльности МУИВ
                </h1>
                <p style="font-size: 1rem; margin-bottom: 12px;">
                    Это цифровая система поощрения учебной, научной и общественной активности студентов Московского
                    университета имени С.Ю. Витте.
                </p>
                <p style="color: var(--text-muted);">
                    Программа создана для поддержки инициативных обучающихся и повышения вовлечённости в жизнь
                    университета.
                </p>
            </section>

            <section class="card" style="margin-bottom: 24px;">
                <h2 style="font-size: 1.2rem; color: var(--primary); margin-bottom: 10px;">
                    Кто может стать участником
                </h2>
                <ul style="padding-left: 20px; color: var(--text-main);">
                    <li style="margin-bottom: 8px;">Студенты очной, очно-заочной и заочной форм обучения всех
                        факультетов
                        МУИВ.</li>
                </ul>
            </section>

            <section class="card" style="margin-bottom: 24px;">
                <h2 style="font-size: 1.2rem; color: var(--primary); margin-bottom: 10px;">
                    Основные цели программы
                </h2>
                <ul style="padding-left: 20px; color: var(--text-main);">
                    <li style="margin-bottom: 8px;">Стимулирование участия студентов в мероприятиях университета
                    </li>
                </ul>
            </section>

            <section class="card" style="margin-bottom: 24px;">
                <h2 style="font-size: 1.25rem; color: var(--primary-dark); margin-bottom: 14px;">
                    Правила начисления и использования баллов
                </h2>
                <div class="grid-3">
                    <div
                        style="padding: 12px; background: #f8fafc; border-radius: var(--radius); border: 1px solid var(--border-color);">
                        <strong style="color: var(--primary); display: block; margin-bottom: 6px;">Шаг 1. Участие в
                            событии</strong>
                        <span style="font-size: 0.92rem; color: var(--text-muted);">
                            Выберите актуальное мероприятие в разделе «Как копить баллы» и примите в нём участие.
                        </span>
                    </div>

                    <div
                        style="padding: 12px; background: #f8fafc; border-radius: var(--radius); border: 1px solid var(--border-color);">
                        <strong style="color: var(--primary); display: block; margin-bottom: 6px;">Шаг 2. Загрузка
                            подтверждения</strong>
                        <span style="font-size: 0.92rem; color: var(--text-muted);">
                            В личном кабинете прикрепите скан грамоты, сертификата, диплома или фотоотчета.
                        </span>
                    </div>

                    <div
                        style="padding: 12px; background: #f8fafc; border-radius: var(--radius); border: 1px solid var(--border-color);">
                        <strong style="color: var(--primary); display: block; margin-bottom: 6px;">Шаг 3. Проверка и
                            зачисление</strong>
                        <span style="font-size: 0.92rem; color: var(--text-muted);">
                            Менеджер проверяет заявку в течение 3 рабочих дней и начисляет баллы с учётом вашего
                            уровня лояльности.
                        </span>
                    </div>
                </div>
            </section>

            <section class="card"
                style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                <div>
                    <h3 style="font-size: 1.15rem; color: var(--primary-dark); margin-bottom: 4px;">
                        Готовы присоединиться к программе?
                    </h3>
                    <p style="font-size: 0.92rem; color: var(--text-muted);">
                        Ознакомьтесь со шкалой уровней или создайте личный кабинет участника прямо сейчас.
                    </p>
                </div>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="<?= htmlspecialchars('levels.php') ?>" class="btn btn-outline">Уровни и статусы</a>
                </div>
            </section>
        </div>
    </main>
    <?php include 'footer.php'; ?>

</body>

</html>