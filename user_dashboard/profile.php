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

                    <div>
                        <h1 class="page-title" style="margin-bottom: 4px;">
                            ФИО
                        </h1>
                        <div class="muted-text">
                            Роль: <span class="role-tag"> Гость </span> &bull;
                            Email: <strong> Почта </strong> &bull;
                            Дата регистрации: Дата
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
                                <td><strong>ФИО</strong></td>
                            </tr>
                            <tr>
                                <th>Электронная почта (логин)</th>
                                <td>Почта</td>
                            </tr>
                            <tr>
                                <th>Номер студенческого билета / договора</th>
                                <td>123456789</td>
                            </tr>
                            <tr>
                                <th>Факультет</th>
                                <td>Факультет</td>
                            </tr>
                            <tr>
                                <th>Учебная группа</th>
                                <td>1111</td>
                            </tr>
                            <tr>
                                <th>Контактный телефон</th>
                                <td>+8(999)999-99-99</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="card mb-3">
                <h2 class="card-title">Фотография профиля</h2>

                <form method="post" action=" " enctype="multipart/form-data" novalidate>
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

                <form method="post" action=" " novalidate>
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