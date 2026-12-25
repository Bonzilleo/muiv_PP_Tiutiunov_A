<!DOCTYPE html>
<html lang="ru">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Управление пользователями</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <?php include __DIR__ . '/../header.php'; ?>
    <?php include __DIR__ . '/admin_menu.php'; ?>

    <main class="main-content">
        <div class="container">

            <section class="card mb-3">
                <h1 class="page-title">Управление пользователями</h1>
                <p class="muted-text mb-2">
                    Редактирование учетных данных, назначение ролей и блокировка пользователей, а также ручная
                    корректировка баллов.
                </p>

                <div style="display: flex; gap: 8px; flex-wrap: wrap;" class="mb-2">
                    <a href="users.php?role=all"
                        class="btn btn-sm">Все</a>
                    <a href="users.php?role=student"
                        class="btn btn-sm">Студенты</a>
                    <a href="users.php?role=manager"
                        class="btn btn-sm">Менеджеры</a>
                    <a href="users.php?role=admin"
                        class="btn btn-sm">Администраторы</a>
                </div>

                <form method="get" action="users.php" style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <input type="hidden" name="role" value=" ">
                    <input type="text" name="q" class="form-control" style="max-width: 380px;"
                        value=" "
                        placeholder="Поиск по ФИО, email, группе или студ. билету...">
                    <button type="submit" class="btn btn-primary">Найти</button>

                </form>
            </section>

            <section class="card">
                <div class="mb-3" style="border-bottom: 1px solid var(--border-color); padding-bottom: 14px;">
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">

                        <button type="button" class="btn btn-outline btn-sm" style="opacity: 0.55; cursor: not-allowed;"
                            disabled>
                            Редактировать профиль (выберите в таблице)
                        </button>

                        <button type="button" class="btn btn-outline btn-sm" style="opacity: 0.55; cursor: not-allowed;"
                            disabled>
                            Редактировать счет (выберите в таблице)
                        </button>
                    </div>

                </div>

                <h2 class="card-title">Зарегистрированные пользователи</h2>

                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Участник / Контакты</th>
                                <th>Учебные данные</th>
                                <th>Роль и статус</th>
                                <th>Баланс и уровень</th>
                                <th>Управление</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>

    <?php include __DIR__ . '/../footer.php'; ?>

</body>

</html>