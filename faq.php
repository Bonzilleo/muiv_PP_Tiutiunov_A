<!DOCTYPE html>
<html lang="ru">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Вопросы (FAQ)</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php include 'header.php' ?>;

    <main class="main-content">
        <div class="container">
            <section class="card" style="margin-bottom: 24px;">
                <h1 style="font-size: 1.65rem; color: var(--primary-dark); margin-bottom: 10px;">
                    Часто задаваемые вопросы (FAQ)
                </h1>
                <p style="color: var(--text-muted); max-width: 820px; margin-bottom: 12px;">
                    Здесь собраны ответы на популярные вопросы о регистрации в программе лояльности МУИВ,
                    подтверждении достижений, расчёте бонусных баллов и получении наград.
                </p>
            </section>

            <section class="card" style="margin-bottom: 24px;">
                <details>
                    <summary><strong style="font-size: 1.15rem; color: var(--primary-dark); margin-bottom: 12px;">Кто может зарегистрироваться в программе
                            лояльности МУИВ?</strong>
                    </summary>
                    <div style="color: var(--text-muted); max-width: 820px; margin-bottom: 12px;">
                        <p>Участниками программы могут стать студенты всех форм обучения (очной, очно-заочной, заочной)
                            Московского университета имени С.Ю. Витте.</p>
                    </div>
                </details>
            </section>

            <section class="card" style="margin-bottom: 24px;">
                <details>
                    <summary><strong style="font-size: 1.15rem; color: var(--primary-dark); margin-bottom: 12px;">Нужно ли указывать номер студенческого билета при регистрации?</strong>
                    </summary>
                    <div style="color: var(--text-muted); max-width: 820px; margin-bottom: 12px;">
                        <p>Да, указание номера студенческого билета необходимо для идентификации обучающегося университета и корректного подтверждения заявок менеджерами.</p>
                    </div>
                </details>
            </section>

            <section class="card" style="margin-bottom: 24px;">
                <details>
                    <summary><strong style="font-size: 1.15rem; color: var(--primary-dark); margin-bottom: 12px;">За какие мероприятия и достижения начисляются бонусные баллы?</strong>
                    </summary>
                    <div style="color: var(--text-muted); max-width: 820px; margin-bottom: 12px;">
                        <p>Актуальный список мероприятий унивеситета с указанием номинала баллов доступен в разделе «Как копить баллы».</p>
                    </div>
                </details>
            </section>

            <section class="card" style="margin-bottom: 24px;">
                <details>
                    <summary><strong style="font-size: 1.15rem; color: var(--primary-dark); margin-bottom: 12px;">Как подать заявку на начисление баллов и какие файлы прикреплять?</strong>
                    </summary>
                    <div style="color: var(--text-muted); max-width: 820px; margin-bottom: 12px;">
                        <p>После авторизации перейдите в личный кабинет на страницу «Подать заявку на баллы», выберите мероприятие из списка и прикрепите скан-копию или фото сертификата участника, фотоотчет (форматы PDF, JPG, PNG).</p>
                    </div>
                </details>
            </section>

            <section class="card" style="margin-bottom: 24px;">
                <details>
                    <summary><strong style="font-size: 1.15rem; color: var(--primary-dark); margin-bottom: 12px;">Сколько времени занимает проверка заявки менеджером?'</strong>
                    </summary>
                    <div style="color: var(--text-muted); max-width: 820px; margin-bottom: 12px;">
                        <p>Стандартный срок проверки заявки и приложенного подтверждающего документа куратором кафедры составляет от 1 до 3 рабочих дней. 
                           Статус заявки можно отслеживать в вашем личном кабинете.</p>
                    </div>
                </details>
            </section>

            <section class="card"
                style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                <div>
                    <h2 style="font-size: 1.15rem; color: var(--primary-dark); margin-bottom: 4px;">
                        Не нашли ответ на свой вопрос?
                    </h2>
                    <p style="font-size: 0.92rem; color: var(--text-muted);">
                        Напишите обращение о программе лояльности через форму обратной связи.
                    </p>
                </div>
                <a href="<?= htmlspecialchars('contacts.php') ?>" class="btn btn-primary">Задать вопрос</a>
            </section>

        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>

</html>