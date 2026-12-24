<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../auth.php';

$userId = (int) $_SESSION['user']['user_id'];

$avatarErrors = [];
$passwordErrors = [];

$stmt = $pdo->prepare(
    "SELECT u.user_id, u.email, u.password_hash, u.full_name, u.student_card_number,
            u.faculty, u.study_group, u.phone, u.avatar_path, u.created_at,
            r.role_name
     FROM users u
     JOIN roles r ON u.role_id = r.role_id
     WHERE u.user_id = :uid
     LIMIT 1"
);
$stmt->execute([':uid' => $userId]);
$user = $stmt->fetch();

if (!$user) {
    redirect('logout.php');
}

// Обновление аватара профиля
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_avatar') {
    if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] === UPLOAD_ERR_NO_FILE) {
        $avatarErrors[] = 'Выберите файл изображения для загрузки.';
    } elseif ($_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
        $avatarErrors[] = 'Ошибка при загрузке фотографии профиля.';
    } else {
        $fileTmpPath = $_FILES['avatar']['tmp_name'];
        $originalName = $_FILES['avatar']['name'];
        $fileSize = (int) $_FILES['avatar']['size'];
        $extension = mb_strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        $allowedImg = ['jpg', 'jpeg', 'png'];
        if (!in_array($extension, $allowedImg, true)) {
            $avatarErrors[] = 'Для фото профиля допускаются только форматы JPG или PNG.';
        }

        if ((int) $_FILES['avatar']['size'] > 10 * 1024 * 1024) {
            $avatarErrors[] = 'Размер фотографии не должен превышать 10 МБ.';
        }

        if (empty($avatarErrors)) {
            try {
                $avatarDir = __DIR__ . '/../uploads/avatars/';
                if (!is_dir($avatarDir)) {
                    mkdir($avatarDir, 0775, true);
                }

                $newFileName = sprintf('avatar_%d_%s.%s', $userId, bin2hex(random_bytes(8)), $extension);
                $destinationPath = $avatarDir . $newFileName;
                $relativeDbPath = 'uploads/avatars/' . $newFileName;

                if (!move_uploaded_file($fileTmpPath, $destinationPath)) {
                    throw new RuntimeException('Не удалось сохранить файл в каталог uploads/avatars/.');
                }

                $upd = $pdo->prepare("UPDATE users SET avatar_path = :avatar_path WHERE user_id = :uid");
                $upd->execute([
                    ':avatar_path' => $relativeDbPath,
                    ':uid' => $userId,
                ]);

                $_SESSION['user']['avatar_path'] = $relativeDbPath;
                redirect('user_dashboard/profile.php');
            } catch (Throwable $e) {
                error_log('Ошибка загрузки аватара: ' . $e->getMessage());
                $errors[] = 'Не удалось загрузить аватар из-за технической ошибки.';
            }
        }
    }
}

// Обновление пароля пользователя
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'change_password') {
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    $isCurrentValid = password_verify($currentPassword, $user['password_hash']);

    if (!$isCurrentValid) {
        $passwordErrors[] = 'Текущий пароль указан неверно.';
    }
    if (mb_strlen($newPassword) < 6) {
        $passwordErrors[] = 'Новый пароль должен содержать не менее 6 символов.';
    }
    if ($newPassword !== $confirmPassword) {
        $passwordErrors[] = 'Новый пароль и подтверждение не совпадают.';
    }

    if (empty($passwordErrors)) {
        try {
            $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
            $updPass = $pdo->prepare("UPDATE users SET password_hash = :hash WHERE user_id = :uid");
            $updPass->execute([
                ':hash' => $newHash,
                ':uid' => $userId,
            ]);

            redirect('user_dashboard/profile.php');
        } catch (PDOException $e) {
            error_log('Ошибка смены пароля: ' . $e->getMessage());
            $passwordErrors[] = 'Не удалось обновить пароль из-за технической ошибки.';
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
    <title>Профиль участника</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

    <?php include __DIR__ . '/../header.php'; ?>
    <?php include __DIR__ . '/user_menu.php'; ?>

    <main class="main-content">
        <div class="container">

            <section class="card mb-3">
                <div style="display: flex; align-items: center; gap: 18px; flex-wrap: wrap;">
                    <?php if (!empty($user['avatar_path'])): ?>
                        <img src="../<?= htmlspecialchars(ltrim($user['avatar_path'], '/')) ?>" alt="Фото профиля"
                            style="width: 76px; height: 76px; border-radius: 50%; object-fit: cover; border: 2px solid">
                    <?php endif; ?>

                    <div>
                        <h1 class="page-title" style="margin-bottom: 4px;">
                            <?= htmlspecialchars($user['full_name']) ?>
                        </h1>
                        <div class="muted-text">
                            Роль: <span class="role-tag"> <?= htmlspecialchars($user['role_name']) ?> </span> &bull;
                            Email: <strong> <?= htmlspecialchars($user['email']) ?> </strong> &bull;
                            Дата регистрации: <?= htmlspecialchars(formatDate($user['created_at'])) ?>
                        </div>
                    </div>
                </div>
            </section>

            <section class="card mb-3">
                <h2 class="card-title">Учётные данные участника</h2>
                <p class="muted-text mb-2">
                    Если учетные данные не совпадают с актуальными, обратитесь к администратору программы лояльности.
                </p>

                <div class="table-responsive">
                    <table class="data-table">
                        <tbody>
                            <tr>
                                <th style="width: 35%;">ФИО участника</th>
                                <td><strong><?= htmlspecialchars($user['full_name']) ?></strong></td>
                            </tr>
                            <tr>
                                <th>Электронная почта (логин)</th>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                            </tr>
                            <tr>
                                <th>Номер студенческого билета / договора</th>
                                <td><?= htmlspecialchars($user['student_card_number'] ?: '—') ?></td>
                            </tr>
                            <tr>
                                <th>Факультет</th>
                                <td><?= htmlspecialchars($user['faculty'] ?: '—') ?></td>
                            </tr>
                            <tr>
                                <th>Учебная группа</th>
                                <td><?= htmlspecialchars($user['study_group'] ?: '—') ?></td>
                            </tr>
                            <tr>
                                <th>Контактный телефон</th>
                                <td><?= htmlspecialchars($user['phone'] ?: '—') ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="card mb-3">
                <h2 class="card-title">Фотография профиля</h2>

                <?php if (!empty($avatarErrors)): ?>
                    <div class="alert alert-error">
                        <ul style="padding-left: 18px; margin: 0;">
                            <?php foreach ($avatarErrors as $err): ?>
                                <li>
                                    <?= htmlspecialchars($err) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="profile.php" enctype="multipart/form-data" novalidate>
                    <input type="hidden" name="action" value="update_avatar">

                    <div class="form-group">
                        <label for="avatar" class="form-label">Выберите новое фото (JPG или PNG до 10 МБ)</label>
                        <input type="file" id="avatar" name="avatar" class="form-control" accept=".jpg,.jpeg,.png"
                            required>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        Загрузить фото профиля
                    </button>
                </form>
            </section>

            <section class="card">
                <h2 class="card-title">Cменить пароль</h2>

                <?php if (!empty($passwordErrors)): ?>
                    <div class="alert alert-error">
                        <ul style="padding-left: 18px; margin: 0;">
                            <?php foreach ($passwordErrors as $err): ?>
                                <li>
                                    <?= htmlspecialchars($err) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="profile.php" novalidate>
                    <input type="hidden" name="action" value="change_password">

                    <div class="form-group">
                        <label for="current_password" class="form-label">Текущий пароль <span
                                style="color: var(--danger);">*</span></label>
                        <input type="password" id="current_password" name="current_password" class="form-control"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="new_password" class="form-label">Новый пароль (минимум 6 символов) <span
                                style="color: var(--danger);">*</span></label>
                        <input type="password" id="new_password" name="new_password" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password" class="form-label">Подтверждение нового пароля <span
                                style="color: var(--danger);">*</span></label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control"
                            required>
                    </div>

                    <button type="submit" class="btn btn-outline" style="width: 100%;">
                        Обновить пароль
                    </button>
                </form>
            </section>

        </div>
    </main>

    <?php include __DIR__ . '/../footer.php'; ?>

</body>

</html>