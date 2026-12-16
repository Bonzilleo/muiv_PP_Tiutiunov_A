<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';
require_once 'functions.php';

// Отобразим на главной странице количество активных пользователей, мероприятий и наград
// Данные получим из базы данных
$stats = [
    'users_count' => 0,
    'activities_count' => 0,
    'rewards_count' => 0,
];

try {
    $stats['users_count'] = (int) $pdo->query(
        "SELECT COUNT(*) FROM users u JOIN roles r ON u.role_id = r.role_id WHERE r.role_code = 'student' AND u.is_active = 1"
    )->fetchColumn();

    $stats['activities_count'] = (int) $pdo->query(
        "SELECT COUNT(*) FROM activities WHERE is_active = 1"
    )->fetchColumn();

    $stats['rewards_count'] = (int) $pdo->query(
        "SELECT COUNT(*) FROM rewards WHERE is_available = 1 AND stock_qty > 0"
    )->fetchColumn();

    // Выведем 3 награды на главную страницу
    $rewardsStmt = $pdo->query(
        "SELECT r.reward_id, r.title, r.reward_type, r.cost_points, r.stock_qty, l.level_name
         FROM rewards r
         JOIN loyalty_levels l ON r.min_level_id = l.level_id
         WHERE r.is_available = 1
         ORDER BY r.cost_points ASC
         LIMIT 3"
    );
    $featuredRewards = $rewardsStmt->fetchAll();

    // Выведем последние новости (до 3 записей)
    $newsStmt = $pdo->query(
        "SELECT news_id, title, slug, summary, published_at
         FROM news
         ORDER BY published_at DESC
         LIMIT 3"
    );
    $latestNews = $newsStmt->fetchAll();
} catch (PDOException $e) {
    $featuredRewards = [];
    $latestNews = [];
}

?>

<!DOCTYPE html>
<html lang="ru">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Кабинет программы лояльности</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php include 'header.php' ?>;

    <main class="main-content">
        <div class="container">
            <section class="card" style="margin-bottom: 24px; border-left: 5px solid var(--primary);">
                <h1 style="font-size: 1.75rem; color: var(--text-main); margin-bottom: 10px;">
                    Программа лояльности для студентов и слушателей МУИВ
                </h1>
                <p style="font-size: 1.05rem; color: var(--text-main); max-width: 820px; margin-bottom: 18px;">
                    Участвуйте в мероприятиях
                    Московского университета имени С.Ю. Витте, накапливайте бонусные баллы в личном кабинете
                    и обменивайте их на награды из каталога.
                </p>
                <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                    <a href="register.php" class="btn btn-primary">Зарегистрироваться в программе</a>
                    <a href="about.php" class="btn btn-outline">Узнать правила участия</a>
                </div>
            </section>

            <section class="grid-3" style="margin-bottom: 28px;">
                <div class="card">
                    <div style="font-size: 0.88rem; color: var(--text-muted); margin-bottom: 4px;">Активных участников
                    </div>
                    <div style="font-size: 1.8rem; font-weight: 700; color: var(--text-main);">
                        <?= $stats['users_count'] ?>
                    </div>
                    <p style="font-size: 0.88rem; color: var(--text-muted); margin-top: 6px;">
                        Студенты и слушатели программ МУИВ
                    </p>
                </div>

                <div class="card">
                    <div style="font-size: 0.88rem; color: var(--text-muted); margin-bottom: 4px;">Доступных активностей
                    </div>
                    <div style="font-size: 1.8rem; font-weight: 700; color: var(--text-main);">
                        <?= $stats['activities_count'] ?>
                    </div>
                    <p style="font-size: 0.88rem; color: var(--text-muted); margin-top: 6px; margin-bottom: 10px;">
                        Мероприятия, за которые начисляются бонусные баллы
                    </p>
                    <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                        <a href="activities.php" class="btn btn-primary">Открыть все мероприятия</a>
                    </div>
                </div>

                <div class="card">
                    <div style="font-size: 0.88rem; color: var(--text-muted); margin-bottom: 4px;">Поощрений на витрине
                    </div>
                    <div style="font-size: 1.8rem; font-weight: 700; color: var(--text-main);">
                        <?= $stats['rewards_count'] ?>
                    </div>
                    <p style="font-size: 0.88rem; color: var(--text-muted); margin-top: 6px; margin-bottom: 10px;">
                        Доступно для обмена в каталоге наград
                    </p>
                    <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                        <a href="catalog.php" class="btn btn-primary">Открыть всю витрину</a>
                    </div>
                </div>
            </section>

            <section style="margin-bottom: 28px;">
                <div
                    style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; flex-wrap: wrap; gap: 10px;">
                    <h2 style="font-size: 1.35rem; color: var(--primary-dark);">Как работает программа лояльности</h2>
                    <a href="levels.php">Подробнее об уровнях &rarr;</a>
                </div>
                <div class="grid-3">
                    <div class="card">
                        <h3 style="font-size: 1.05rem; margin-bottom: 8px; color: var(--text-main);">1. Регистрация и
                            статус
                        </h3>
                        <p style="font-size: 0.93rem; color: var(--text-muted);">
                            Создайте учётную запись участника программы, получите персональный бонусный счёт
                            и стартовый уровень лояльности.
                        </p>
                    </div>
                    <div class="card">
                        <h3 style="font-size: 1.05rem; margin-bottom: 8px; color: var(--text-main);">2. Подтверждение
                            активности</h3>
                        <p style="font-size: 0.93rem; color: var(--text-muted);">
                            Выберите мероприятие из каталога, загрузите в личном кабинете диплом, сертификат
                            или фотоотчёт и получите баллы после проверки менеджером.
                        </p>
                    </div>
                    <div class="card">
                        <h3 style="font-size: 1.05rem; margin-bottom: 8px; color: var(--text-main);">3. Обмен на
                            вознаграждения</h3>
                        <p style="font-size: 0.93rem; color: var(--text-muted);">
                            Повышайте свой статус для увеличения коэффициента начисления и обменивайте
                            накопленные баллы на фирменные награды университета МУИВ.
                        </p>
                    </div>
                </div>
            </section>

            <section style="margin-bottom: 28px;">
                <div
                    style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; flex-wrap: wrap; gap: 10px;">
                    <h2 style="font-size: 1.35rem; color: var(--primary-dark);">Популярные поощрения</h2>
                    <a href="catalog.php">Открыть всю витрину &rarr;</a>
                </div>

                <div class="card">
                        <p style="color: var(--text-muted);">
                            Витрина наград программы лояльности еще наполняется. Актуальный перечень скоро появится в
                            каталоге.
                        </p>
                </div>
            </section>

            <section>
                <div
                    style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; flex-wrap: wrap; gap: 10px;">
                    <h2 style="font-size: 1.35rem; color: var(--primary-dark);">Последние новости и акции</h2>
                    <a href="<?= htmlspecialchars('news.php') ?>">Все новости &rarr;</a>
                </div>

                <div class="card">
                        <p style="color: var(--text-muted);">
                            Новостная лента программы лояльности еще наполняется.
                        </p>
                </div>
            </section>
        </div>
    </main>


    <?php include 'footer.php'; ?>

</body>

</html>