<?php
$formData = [
    'sender_name'  => '',
    'sender_email' => '',
    'subject'      => '',
    'message_text' => '',
];
?>

<!DOCTYPE html>
<html lang="ru">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Контакты</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php include 'header.php' ?>;

    <main class="main-content">
        <div class="container">
            <section class="card" style="margin-bottom: 24px;">
                <h1 style="font-size: 1.65rem; color: var(--primary-dark); margin-bottom: 10px;">
                    Контакты и служба поддержки программы лояльности
                </h1>
                <p style="color: var(--text-muted); max-width: 840px;">
                    По вопросам начисления бонусных баллов, подтверждения участия в мероприятиях и выдачи поощрений
                    вы можете обратиться на выпускающую кафедру или направить сообщение через форму обратной связи.
                </p>
            </section>

            <section style="align-items: start;">
                <div class="card"; style="margin-bottom: 14px;">
                    <h2 style="font-size: 1.25rem; color: var(--primary-dark); margin-bottom: 14px;">
                        Контактная информация
                    </h2>

                    <div style="margin-bottom: 14px;">
                        <strong style="display: block; color: var(--primary);">Университет:</strong>
                        <span>
                            ЧОУВО «Московский университет имени С.Ю. Витте»
                        </span>
                    </div>

                    <div style="margin-bottom: 14px;">
                        <strong style="display: block; color: var(--primary);">Адрес главного корпуса:</strong>
                        <span>115432, г. Москва, 2-й Кожуховский проезд, д. 12, стр. 1</span>
                    </div>

                    <div style="margin-bottom: 14px;">
                        <strong style="display: block; color: var(--primary);">Координатор программы
                            лояльности:</strong>
                        <span>WIP</span>
                    </div>

                    <div style="margin-bottom: 14px;">
                        <strong style="display: block; color: var(--primary);">Телефон и электронная почта:</strong>
                        <span>Тел.: WIP</span><br>
                        <span>Email: <a href="mailto:loyalty@muiv.ru">WIP</a></span>
                    </div>

                    <div>
                        <strong style="display: block; color: var(--primary);">График выдачи поощрений и
                            консультаций:</strong>
                        <span>Пн–Пт: с 10:00 до 18:00 (перерыв с 13:00 до 14:00)</span><br>
                        <span style="font-size: 0.88rem; color: var(--text-muted);">Сб, Вс — выходные дни</span>
                    </div>
                </div>

                <div class="card">
                    <h2 style="font-size: 1.25rem; color: var(--primary-dark); margin-bottom: 14px;">
                        Форма обратной связи
                    </h2>

                    <form method="post" action="<?= htmlspecialchars('contacts.php') ?>" novalidate>
                        <div class="form-group">
                            <label for="sender_name" class="form-label">Ваше ФИО <span
                                    style="color: var(--danger);">*</span></label>
                            <input type="text" id="sender_name" name="sender_name" class="form-control"
                                value="<?= htmlspecialchars($formData['sender_name']) ?>"
                                placeholder="Например: Смирнов Алексей Петрович" required>
                        </div>

                        <div class="form-group">
                            <label for="sender_email" class="form-label">Электронная почта <span
                                    style="color: var(--danger);">*</span></label>
                            <input type="email" id="sender_email" name="sender_email" class="form-control"
                                value="<?= htmlspecialchars($formData['sender_email']) ?>" placeholder="student@muiv.ru" required>
                        </div>

                        <div class="form-group">
                            <label for="subject" class="form-label">Тема обращения <span
                                    style="color: var(--danger);">*</span></label>
                            <select id="subject" name="subject" class="form-control" required>
                                <option value="">— Выберите тему —</option>
                                <?php
                                $subjects = [
                                    'Начисление баллов за мероприятие',
                                    'Подтверждение статуса заявки',
                                    'Обмен баллов и выдача поощрений',
                                    'Технический вопрос по работе личного кабинета',
                                    'Предложение по развитию программы лояльности',
                                ];
                                foreach ($subjects as $subj):
                                    ?>
                                    <option value="<?= htmlspecialchars($subj) ?>" <?= $formData['subject'] === $subj ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($subj) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="message_text" class="form-label">Текст сообщения <span
                                    style="color: var(--danger);">*</span></label>
                            <textarea id="message_text" name="message_text" rows="5" class="form-control"
                                placeholder="Опишите ваш вопрос или ситуацию..."
                                required><?= htmlspecialchars($formData['message_text']) ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%;">
                            Отправить сообщение
                        </button>
                    </form>

                </div>


    </main>

    <?php include 'footer.php'; ?>

</body>

</html>