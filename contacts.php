<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';
require_once 'functions.php';

$errors = [];

$currentUserDb = null;
$formData = [
    'sender_name'  => '',
    'sender_email' => '',
    'subject'      => '',
    'message_text' => '',
];


// Если пользователь авторизован, получаем его актуальные ФИО и почту
if (isCurrentUserLoggedIn()) {
    $userId = (int) $_SESSION['user']['user_id'];
    $userStmt = $pdo->prepare("SELECT user_id, full_name, email FROM users WHERE user_id = :uid LIMIT 1");
    $userStmt->execute([':uid' => $userId]);
    $currentUserDb = $userStmt->fetch() ?: null;

    if ($currentUserDb) {
        $formData['sender_name']  = $currentUserDb['full_name'];
        $formData['sender_email'] = $currentUserDb['email'];
    }
}

// Обработка отправки формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($currentUserDb) {
        $senderName  = $currentUserDb['full_name'];
        $senderEmail = $currentUserDb['email'];
        $userIdToSave = (int) $currentUserDb['user_id'];
    } else {
        $senderName  = trim($_POST['sender_name'] ?? '');
        $senderEmail = trim($_POST['sender_email'] ?? '');
        $userIdToSave = null;

        if ($senderName === '') {
            $errors[] = 'Укажите ваше ФИО.';
        }
        if ($senderEmail === '' || !filter_var($senderEmail, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Укажите корректный адрес электронной почты.';
        }
    }

    $formData['sender_name']  = $senderName;
    $formData['sender_email'] = $senderEmail;
    $formData['subject']      = trim($_POST['subject'] ?? '');
    $formData['message_text'] = trim($_POST['message_text'] ?? '');


    if ($formData['subject'] === '') {
        $errors[] = 'Выберите тему обращения.';
    }

    if ($formData['message_text'] === '') {
        $errors[] = 'Текст сообщения не должен быть пустым';
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO feedback_messages (user_id, sender_name, sender_email, subject, message_text, status)
                 VALUES (:user_id, :sender_name, :sender_email, :subject, :message_text, 'new')"
            );
            $stmt->execute([
                ':user_id'      => $userIdToSave,
                ':sender_name'  => $senderName,
                ':sender_email' => $senderEmail,
                ':subject'      => $formData['subject'],
                ':message_text' => $formData['message_text'],
            ]);

            redirect('contacts.php');
        } catch (PDOException $e) {
            error_log('Ошибка сохранения обращения обратной связи: ' . $e->getMessage());
            $errors[] = 'Не удалось сохранить обращение из-за технической ошибки. Попробуйте позже.';
        }
    }
}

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

    <?php include 'header.php'; ?>

    <main class="main-content">
        <div class="container">
            <section class="card mb-3">
                <h1 class="page-title">
                    Контакты и служба поддержки программы лояльности
                </h1>
                <p style="color: var(--text-muted); max-width: 840px;">
                    По вопросам начисления бонусных баллов, подтверждения участия в мероприятиях и выдачи поощрений
                    вы можете обратиться на выпускающую кафедру или направить сообщение через форму обратной связи.
                </p>
            </section>

            <section style="align-items: start;">
                <div class="card" ; style="margin-bottom: 14px;">
                    <h2 class="card-title">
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
                        <span>Отдел молодежной политики и воспитательной деятельности</span>
                    </div>

                    <div style="margin-bottom: 14px;">
                        <strong style="display: block; color: var(--primary);">Телефон и электронная почта:</strong>
                        <span>Тел.: +7 (495) 500-03-63</span><br>
                        <span>Email: <a href="mailto:loyalty@muiv.ru">info@muiv.ru</a></span>
                    </div>

                    <div>
                        <strong style="display: block; color: var(--primary);">График выдачи наград и
                            консультаций:</strong>
                        <span>Пн–Пт: с 10:00 до 18:00 (перерыв с 13:00 до 14:00)</span><br>
                        <span>Сб, Вс — выходные дни</span>
                    </div>
                </div>

                <div class="card">
                    <h2 class="card-title">Форма обратной связи</h2>

                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul style="padding-left: 18px; margin: 0;">
                                    <?php foreach ($errors as $err): ?>
                                        <li><?= htmlspecialchars($err) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form method="post" action="<?= htmlspecialchars('contacts.php') ?>" novalidate>
                            <div class="form-group">
                                <label for="sender_name" class="form-label">
                                    Ваше ФИО <?php if (!$currentUserDb): ?><span
                                            style="color: var(--danger);">*</span><?php endif; ?>
                                </label>
                                <input type="text" id="sender_name" name="sender_name" class="form-control"
                                    value="<?= htmlspecialchars($formData['sender_name']) ?>"
                                    placeholder="Иванов Иван Иванович" <?= $currentUserDb ? 'readonly disabled' : 'required' ?>>
                            </div>

                            <div class="form-group">
                                <label for="sender_email" class="form-label">
                                    Электронная почта <?php if (!$currentUserDb): ?><span
                                            style="color: var(--danger);">*</span><?php endif; ?>
                                </label>
                                <input type="email" id="sender_email" name="sender_email" class="form-control"
                                    value="<?= htmlspecialchars($formData['sender_email']) ?>" placeholder="example@muiv.ru"
                                    <?= $currentUserDb ? 'readonly disabled' : 'required' ?>>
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
            </section>
        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>

</html>