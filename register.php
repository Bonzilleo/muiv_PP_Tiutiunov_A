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

    <?php include 'header.php' ?>;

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

                    <form method="post" action=" " novalidate>
                        <div class="form-group">
                            <label for="full_name" class="form-label">ФИО полностью <span
                                    style="color: var(--danger);">*</span></label>
                            <input type="text" id="full_name" name="full_name" class="form-control"
                                value=" " placeholder=" " required>
                        </div>

                        <div style="gap: 12px;">
                            <div class="form-group">
                                <label for="email" class="form-label">Электронная почта <span
                                        style="color: var(--danger);">*</span></label>
                                <input type="email" id="email" name="email" class="form-control"
                                    value=" " placeholder=" " required>
                            </div>

                            <div class="form-group">
                                <label for="student_card_number" class="form-label">№ студенческого <span
                                        style="color: var(--danger);">*</span></label>
                                <input type="text" id="student_card_number" name="student_card_number"
                                    class="form-control" value=" "
                                    placeholder=" " required>
                            </div>
                        </div>

                        <div style="gap: 12px;">
                            <div class="form-group">
                                <label for="study_group" class="form-label">Учебная группа</label>
                                <input type="text" id="study_group" name="study_group" class="form-control"
                                    value=" " placeholder=" ">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="phone" class="form-label">Контактный телефон</label>
                            <input type="tel" id="phone" name="phone" class="form-control"
                                value=" " placeholder=" ">
                        </div>

                        <div style="gap: 12px;">
                            <div class="form-group">
                                <label for="password" class="form-label">Пароль (мин. 6 символов) <span
                                        style="color: var(--danger);">*</span></label>
                                <input type="password" id="password" name="password" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="password_confirm" class="form-label">Подтверждение пароля <span
                                        style="color: var(--danger);">*</span></label>
                                <input type="password" id="password_confirm" name="password_confirm"
                                    class="form-control" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 8px;">
                            Создать аккаунт
                        </button>
                    </form>

                    <div style="margin-top: 16px; text-align: center; font-size: 0.9rem; color: var(--text-muted);">
                        Уже зарегистрированы в программе? <a href=" ">Войти в личный кабинет</a>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>

</html>