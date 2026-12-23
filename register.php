<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';
require_once 'functions.php';

$form = [
    'full_name' => '',
    'email' => '',
    'student_card_number' => '',
    'faculty' => '',
    'study_group' => '',
    'phone' => '',
];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['full_name'] = trim($_POST['full_name'] ?? '');
    $form['email'] = mb_strtolower(trim($_POST['email'] ?? ''));
    $form['student_card_number'] = trim($_POST['student_card_number'] ?? '');
    $form['faculty'] = trim($_POST['faculty'] ?? '');
    $form['study_group'] = trim($_POST['study_group'] ?? '');
    $form['phone'] = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';

    if ($form['full_name'] === '' || mb_strlen($form['full_name']) < 5) {
        $errors[] = 'Укажите ФИО полностью.';
    }
    if ($form['email'] === '' || !filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Укажите корректный адрес электронной почты.';
    }
    if ($form['student_card_number'] === '') {
        $errors[] = 'Укажите номер студенческого билета.';
    }
    if ($form['faculty'] === '') {
        $errors[] = 'Выберите факультет МУИВ.';
    }
    if (mb_strlen($password) < 6) {
        $errors[] = 'Пароль должен содержать не менее 6 символов.';
    }
    if ($password !== $passwordConfirm) {
        $errors[] = 'Введённые пароли не совпадают.';
    }

    if (empty($errors)) {
        try {
            $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = :email");
            $checkStmt->execute([':email' => $form['email']]);
            if ((int) $checkStmt->fetchColumn() > 0) {
                $errors[] = 'Пользователь с таким адресом электронной почты уже зарегистрирован.';
            } else {
                $pdo->beginTransaction();

                $roleId = (int) $pdo->query("SELECT role_id FROM roles WHERE role_code = 'student' LIMIT 1")->fetchColumn();
                $baseLevelId = (int) $pdo->query("SELECT level_id FROM loyalty_levels ORDER BY min_points ASC, sort_order ASC LIMIT 1")->fetchColumn();

                if ($roleId === 0) {
                    throw new RuntimeException('В базе данных отсутствуют данные о ролях');
                }

                if ($baseLevelId === 0) {
                    throw new RuntimeException('В базе данных отсутствуют данные об уровнях лояльности');
                }

                $passwordHash = password_hash($password, PASSWORD_DEFAULT);

                $insertUser = $pdo->prepare(
                    "INSERT INTO users (role_id, email, password_hash, full_name, student_card_number, faculty, study_group, phone, is_active)
                     VALUES (:role_id, :email, :password_hash, :full_name, :student_card, :faculty, :study_group, :phone, 1)"
                );
                $insertUser->execute([
                    ':role_id' => $roleId,
                    ':email' => $form['email'],
                    ':password_hash' => $passwordHash,
                    ':full_name' => $form['full_name'],
                    ':student_card' => $form['student_card_number'],
                    ':faculty' => $form['faculty'],
                    ':study_group' => $form['study_group'],
                    ':phone' => $form['phone'],
                ]);

                $newUserId = (int) $pdo->lastInsertId();
                $accountNumber = sprintf('MUIV-%s-%04d', date('Y'), $newUserId);

                $insertWallet = $pdo->prepare(
                    "INSERT INTO user_wallets (user_id, level_id, account_number, current_balance, total_earned, total_spent)
                     VALUES (:user_id, :level_id, :account_number, 0, 0, 0)"
                );
                $insertWallet->execute([
                    ':user_id' => $newUserId,
                    ':level_id' => $baseLevelId,
                    ':account_number' => $accountNumber,
                ]);

                $pdo->commit();

                redirect('login.php');
            }
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('Ошибка регистрации: ' . $e->getMessage());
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
    <title>Регистрация</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php include 'header.php'; ?>

    <main class="main-content">
        <div class="container">

            <section style="max-width: 640px; margin: 0 auto;">
                <div class="card">
                    <h1 style="font-size: 1.55rem; color: var(--primary-dark); margin-bottom: 8px;">
                        Регистрация участника программы лояльности
                    </h1>
                    <p style="font-size: 0.92rem; color: var(--text-muted); margin-bottom: 18px;">
                        После регистрации вам будет присвоен стартовый статус и вы сможете начинать копить баллы.
                    </p>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul style="padding-left: 18px; margin: 0;">
                                <?php foreach ($errors as $err): ?>
                                    <li>
                                        <?= htmlspecialchars($err) ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="<?= htmlspecialchars('register.php') ?>" novalidate>
                        <div class="form-group">
                            <label for="full_name" class="form-label">ФИО полностью <span
                                    style="color: var(--danger);">*</span></label>
                            <input type="text" id="full_name" name="full_name" class="form-control"
                                value="<?= htmlspecialchars($form['full_name']) ?>" placeholder=" " required>
                        </div>


                        <div class="form-group">
                            <label for="email" class="form-label">Электронная почта <span
                                    style="color: var(--danger);">*</span></label>
                            <input type="email" id="email" name="email" class="form-control"
                                value="<?= htmlspecialchars($form['email']) ?>" placeholder=" " required>
                        </div>

                        <div class="form-group">
                            <label for="student_card_number" class="form-label">№ студенческого <span
                                    style="color: var(--danger);">*</span></label>
                            <input type="text" id="student_card_number" name="student_card_number" class="form-control"
                                value="<?= htmlspecialchars($form['student_card_number']) ?>" placeholder=" " required>
                        </div>

                        <div class="form-group">
                            <label for="faculty" class="form-label">Факультет / подразделение <span
                                    style="color: var(--danger);">*</span></label>
                            <select id="faculty" name="faculty" class="form-control" required>
                                <option value="">— Выберите факультет —</option>
                                <?php
                                $faculties = [
                                    'Факультет информационных технологий',
                                    'Факультет экономики и финансов',
                                    'Юридический факультет'
                                ];
                                foreach ($faculties as $faculty):
                                    ?>
                                    <option value="<?= htmlspecialchars($faculty) ?>" <?= $form['faculty'] === $faculty ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($faculty) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="study_group" class="form-label">Учебная группа</label>
                            <input type="text" id="study_group" name="study_group" class="form-control"
                                value="<?= htmlspecialchars($form['study_group']) ?>" placeholder=" ">
                        </div>


                        <div class="form-group">
                            <label for="phone" class="form-label">Контактный телефон</label>
                            <input type="tel" id="phone" name="phone" class="form-control"
                                value="<?= htmlspecialchars($form['phone']) ?>" placeholder=" ">
                        </div>


                        <div class="form-group">
                            <label for="password" class="form-label">Пароль (мин. 6 символов) <span
                                    style="color: var(--danger);">*</span></label>
                            <input type="password" id="password" name="password" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="password_confirm" class="form-label">Подтверждение пароля <span
                                    style="color: var(--danger);">*</span></label>
                            <input type="password" id="password_confirm" name="password_confirm" class="form-control"
                                required>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 8px;">
                            Создать аккаунт
                        </button>
                    </form>

                    <div style="margin-top: 16px; text-align: center; font-size: 0.9rem; color: var(--text-muted);">
                        Уже зарегистрированы в программе? <a href="<?= htmlspecialchars('login.php') ?>">Войти в личный
                            кабинет</a>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>

</html>