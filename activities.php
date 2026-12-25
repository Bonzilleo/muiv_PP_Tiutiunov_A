<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';
require_once 'functions.php';

$selectedCategory = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$sortBy = $_GET['sort'] ?? 'earliest_deadline';
$minPoints = isset($_GET['min_points']) && $_GET['min_points'] !== '' ? (int)$_GET['min_points'] : 0;

$categories = [];
$activities = [];

try {
    $categories = $pdo->query(
        "SELECT category_id, category_name, short_code
         FROM activity_categories
         WHERE is_active = 1
         ORDER BY category_name ASC"
    )->fetchAll();

    $sql = "SELECT a.activity_id, a.title, a.description, a.points_reward,
                   a.event_date, a.deadline_date, a.organizer_unit, a.created_at,
                   c.category_name, c.short_code
            FROM activities a
            JOIN activity_categories c ON a.category_id = c.category_id
            WHERE a.is_active = 1";
    $params = [];

    if ($selectedCategory > 0) {
        $sql .= " AND a.category_id = :category_id";
        $params[':category_id'] = $selectedCategory;
    }

    if ($minPoints > 0) {
        $sql .= " AND a.points_reward >= :min_points";
        $params[':min_points'] = $minPoints;
    }

    switch ($sortBy) {
        case 'earliest_deadline':
            $sql .= " ORDER BY a.event_date DESC, a.deadline_date DESC";
            break;
        case 'newest':
            $sql .= " ORDER BY a.created_at DESC";
            break;
        case 'cost_desc':
        default:
            $sql .= " ORDER BY a.points_reward DESC";
            break;
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $activities = $stmt->fetchAll();

} catch (PDOException $e) {
    $categories = [];
    $activities = [];
}

?>


<!DOCTYPE html>
<html lang="ru">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Каталог мероприятий</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php include 'header.php'; ?>

    <main class="main-content">
        <div class="container">

            <section class="card mb-3">
                <h1 class="page-title">
                    Каталог мероприятий и активностей МУИВ
                </h1>
                <p class="muted-text mb-2">
                    Выберите направление деятельности, примите участие в мероприятии или активности
                    и подайте заявку с подтверждающим документом в личном кабинете для зачисления бонусных баллов.
                </p>

                <?php if (!isCurrentUserLoggedIn()): ?>
                    <div class="alert alert-info mb-2" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                        <span>Чтобы подать заявку на начисление баллов за участие в мероприятии, войдите в личный кабинет.</span>
                        <a href="login.php" class="btn btn-sm btn-primary">Войти в личный кабинет</a>
                    </div>
                <?php endif; ?>

                <form method="get" action="<?= htmlspecialchars('activities.php') ?>" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end;">
                    <div style="flex: 1; min-width: 220px;">
                        <label for="category" class="form-label">Направление активности</label>
                        <select name="category" id="category" class="form-control">
                            <option value="0">Все направления</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= (int)$category['category_id'] ?>" <?= $selectedCategory === (int)$category['category_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($category['category_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div style="flex: 1; min-width: 180px;">
                        <label for="min_points" class="form-label">Минимум баллов</label>
                        <input type="number" name="min_points" id="min_points" class="form-control" value="<?= $minPoints > 0 ? $minPoints : '' ?>"
                            placeholder="Например: 100">
                    </div>

                    <div style="flex: 1; min-width: 190px;">
                        <label for="sort" class="form-label">Сортировка</label>
                        <select name="sort" id="sort" class="form-control">
                            <option value="earliest_deadline" <?= $sortBy === 'earliest_deadline' ? 'selected' : '' ?>>Ближайшие мероприятия</option>
                            <option value="newest" <?= $sortBy === 'newest' ? 'selected' : '' ?>>Новые мероприятия</option>
                            <option value="cost_desc" <?= $sortBy === 'cost_desc' ? 'selected' : '' ?>>Наибольшие баллы за участие</option>
                        </select>
                    </div>

                    <div style="display: flex; gap: 8px;">
                        <button type="submit" class="btn btn-primary">Найти</button>
                        <?php if ($selectedCategory > 0 || $minPoints > 0): ?>
                            <a href="<?= htmlspecialchars('activities.php') ?>" class="btn btn-outline">Сбросить</a>
                        <?php endif; ?>
                    </div>
                </form>
            </section>

            <?php if (!empty($activities)): ?>
                <section class="grid-3">
                    <?php foreach ($activities as $activity): ?>
                        <article class="card" style="display: flex; flex-direction: column; justify-content: space-between;">
                            <div>
                                <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 10px; flex-wrap: wrap;">
                                    <span class="role-tag">
                                        <?= htmlspecialchars($activity['category_name']) ?>
                                    </span>
                                    <strong class="accent-text-bold">
                                        <?= (int)$activity['points_reward'] ?> баллов
                                    </strong>
                                </div>

                                <h2 style="font-size: 1.12rem; color: var(--primary-dark); margin-bottom: 8px;">
                                    <?= htmlspecialchars($activity['title']) ?>
                                </h2>

                                <?php if (!empty($activity['description'])): ?>
                                <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 14px;">
                                    <?= htmlspecialchars($activity['description']) ?>
                                </p>
                                <?php endif; ?>
                            </div>

                            <div style="border-top: 1px solid var(--border-color); padding-top: 12px; font-size: 0.86rem; color: var(--text-muted);">
                                <div style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 6px; margin-bottom: 10px;">
                                    <span>Дата проведения: <strong><?= htmlspecialchars(formatDate($activity['event_date'])) ?></strong></span>
                                </div>
                                <div class="mb-1" style="display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap;">
                                    <span>Организатор: <?= htmlspecialchars($activity['organizer_unit']) ?> </span>
                                </div>
                                <?php if (getCurrentUserRole() === 'student'): ?>
                                    <a href="user_dashboard/submit_activity.php?activity_id=<?= (int)$activity['activity_id'] ?>" class="btn btn-sm btn-primary">
                                        Оставить заявку
                                    </a>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </section>
            <?php else: ?>
                <section class="card">
                    <p style="color: var(--text-muted);">
                        По заданным условиям мероприятия не найдены.
                    </p>
                </section>
            <?php endif; ?>

        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>

</html>