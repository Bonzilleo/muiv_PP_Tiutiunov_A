<?php
require_once 'db.php';

$selectedCategory = isset($_GET['category']) ? (int)$_GET['category'] : 0;

$activities = [];

try {
    $categories = $pdo->query(
        "SELECT category_id, category_name, short_code
         FROM activity_categories
         WHERE is_active = 1
         ORDER BY category_name ASC"
    )->fetchAll();

    $sql = "SELECT a.activity_id, a.title, a.description, a.points_reward,
                   a.event_date, a.deadline_date, a.organizer_unit,
                   c.category_name, c.short_code
            FROM activities a
            JOIN activity_categories c ON a.category_id = c.category_id
            WHERE a.is_active = 1";
    $params = [];

    if ($selectedCategory > 0) {
        $sql .= " AND a.category_id = :category_id";
        $params[':category_id'] = $selectedCategory;
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $activities = $stmt->fetchAll();

} catch (PDOException $e) {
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

    <?php include 'header.php' ?>;

    <main class="main-content">
        <div class="container">

            <section class="card" style="margin-bottom: 24px;">
                <h1 style="font-size: 1.65rem; color: var(--primary-dark); margin-bottom: 10px;">
                    Каталог мероприятий и активностей МУИВ
                </h1>
                <p style="color: var(--text-muted); max-width: 840px; margin-bottom: 18px;">
                    Выберите направление деятельности, примите участие в мероприятии или активности
                    и подайте заявку с подтверждающим документом в личном кабинете для зачисления бонусных баллов.
                </p>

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

                    <div style="flex: 2; min-width: 240px;">
                        <label for="q" class="form-label">Поиск по названию</label>

                    </div>

                    <div style="display: flex; gap: 8px;">
                        <button type="submit" class="btn btn-primary">Найти</button>
                        <a href=" " class="btn btn-outline">Сбросить</a>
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
                                    <strong style="color: var(--accent); font-size: 1.05rem;">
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
                                <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap;">
                                    <span>Организатор: <?= htmlspecialchars($activity['organizer_unit']) ?> </span>
                                </div>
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