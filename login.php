<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';
require_once 'functions.php';
require_once 'auth.php';

$error = '';
$emailInput = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailInput = mb_strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if ($emailInput === '' || $password === '') {
        $error = 'Введите адрес электронной почты и пароль.';
    } else {
        try {
            $stmt = $pdo->prepare(
                "SELECT u.user_id, u.role_id, u.email, u.password_hash, u.full_name,
                        u.student_card_number, u.faculty, u.study_group, u.avatar_path, u.is_active,
                        r.role_code, r.role_name
                 FROM users u
                 JOIN roles r ON u.role_id = r.role_id
                 WHERE u.email = :email
                 LIMIT 1"
            );
            $stmt->execute([':email' => $emailInput]);
            $user = $stmt->fetch();

            $isPasswordValid = $user && password_verify($password, $user['password_hash']);

            if (!$user) {
                $error = 'Неверный адрес электронной почты.';
            } elseif (!$isPasswordValid) {
                $error = 'Неверный пароль.';
            } elseif ((int)$user['is_active'] !== 1) {
                $error = 'Ваша учётная запись заблокирована. Обратитесь к администратору программы.';
            } else {
                loginUserSession($user);
                if (in_array($user['role_code'], ['admin', 'manager'], true)) {
                    redirect('admin_dashboard/index.php');
                }

                redirect('user_dashboard/dashboard.php');
            }
        } catch (PDOException $e) {
            error_log('Ошибка авторизации: ' . $e->getMessage());
            $error = 'Техническая ошибка при проверке учётных данных.';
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
    <title>Войти в личный кабинет</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php include 'header.php'; ?>

    <main class="main-content">
        <div class="container">

            <section style="max-width: 460px; margin: 0 auto;">
                <div class="card">
                    <h1 class="card-title">Вход в систему</h1>
                    <p class="muted-text mb-2">
                        Авторизуйтесь для доступа к личному кабинету участника или панели управления.
                    </p>

                    <?php if ($error !== ''): ?>
                        <div class="alert alert-error">
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="<?= htmlspecialchars('login.php') ?>" novalidate>
                        <div class="form-group">
                            <label for="email" class="form-label">Электронная почта</label>
                            <input type="email" id="email" name="email" class="form-control" value="<?= htmlspecialchars($emailInput) ?>" placeholder=""
                                required>
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">Пароль</label>
                            <input type="password" id="password" name="password" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary mt-1" style="width: 100%;">
                            Войти
                        </button>
                    </form>

                    <div class="muted-text mt-2" style="text-align: center;">
                        Ещё нет учётной записи? <a href="<?= htmlspecialchars('register.php') ?>">Зарегистрироваться</a>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>

</html>