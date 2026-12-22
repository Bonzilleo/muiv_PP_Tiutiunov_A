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

    <?php include 'header.php' ?>;

    <main class="main-content">
        <div class="container">

            <section style="max-width: 460px; margin: 0 auto;">
                <div class="card">
                    <h1 class="card-title">Вход в систему</h1>
                    <p class="muted-text mb-2">
                        Авторизуйтесь для доступа к личному кабинету участника или панели управления.
                    </p>

                    <form method="post" action=" " novalidate>
                        <div class="form-group">
                            <label for="email" class="form-label">Электронная почта</label>
                            <input type="email" id="email" name="email" class="form-control"
                                value=" " placeholder="" required>
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">Пароль</label>
                            <input type="password" id="password" name="password" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary mt-1" style="width: 100%;">
                            Войти
                        </button>
                    </form>

                    <div class="text-sm-muted mt-2" style="text-align: center;">
                        Ещё нет учётной записи? <a href="<?= htmlspecialchars('register.php') ?>">Зарегистрироваться</a>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>

</html>