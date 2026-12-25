<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';
require_once 'functions.php';

$rewards = [];
$rewardTypes = [];

$selectedType = trim($_GET['type'] ?? '');
$sortBy = $_GET['sort'] ?? 'cost_asc';
$maxPoints = isset($_GET['max_points']) && $_GET['max_points'] !== '' ? (int)$_GET['max_points'] : 0;

try {
    // Получаем из БД уникальные названия категорий наград из таблицы наград
    $rewardTypes = $pdo->query(
        "SELECT DISTINCT reward_type
         FROM rewards
         WHERE is_available = 1
         ORDER BY reward_type ASC"
    )->fetchAll(PDO::FETCH_COLUMN);

    $sql = "SELECT r.reward_id, r.title, r.reward_type, r.description,
                   r.cost_points, r.stock_qty, r.image_path,
                   l.level_name, l.badge_color
            FROM rewards r
            JOIN loyalty_levels l ON r.min_level_id = l.level_id
            WHERE r.is_available = 1";
    $params = [];

    if ($selectedType !== '') {
        $sql .= " AND r.reward_type = :reward_type";
        $params[':reward_type'] = $selectedType;
    }

    if ($maxPoints > 0) {
        $sql .= " AND r.cost_points <= :max_points";
        $params[':max_points'] = $maxPoints;
    }

    switch ($sortBy) {
        case 'cost_desc':
            $sql .= " ORDER BY r.cost_points DESC, r.reward_id DESC";
            break;
        case 'newest':
            $sql .= " ORDER BY r.created_at DESC";
            break;
        case 'cost_asc':
        default:
            $sql .= " ORDER BY r.cost_points ASC, r.reward_id DESC";
            break;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rewards = $stmt->fetchAll();
} catch (PDOException $e) {
    $rewardTypes = [];
    $rewards = [];
}

?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Витрина наград</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php include 'header.php'; ?>

    <main class="main-content">
        <div class="container">
            <section class="card mb-3">
                <h1 class="page-title">
                    Витрина наград МУИВ
                </h1>
                <p class="muted-text mb-2">
                    Обменивайте накопленные бонусные баллы на награды от университета МУИВ.
                </p>

                <?php if (!isCurrentUserLoggedIn()): ?>
                    <div class="alert alert-info mb-2"
                        style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                        <span>Чтобы обменять баллы на награды, войдите в личный кабинет.</span>
                        <a href="login.php" class="btn btn-sm btn-primary">Войти в личный кабинет</a>
                    </div>
                <?php endif; ?>

                <form method="get" action="<?= htmlspecialchars('catalog.php') ?>"
                    style="display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end;">
                    <div style="flex: 1; min-width: 200px;">
                        <label for="type" class="form-label">Категория награды</label>
                        <select name="type" id="type" class="form-control">
                            <option value="">Все категории</option>
                            <?php foreach ($rewardTypes as $type): ?>
                                <option value="<?= htmlspecialchars($type) ?>" <?= $selectedType === $type ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($type) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div style="flex: 1; min-width: 180px;">
                        <label for="max_points" class="form-label">Максимум баллов</label>
                        <input type="number" name="max_points" id="max_points" class="form-control"
                            value="<?= $maxPoints > 0 ? $maxPoints : '' ?>" placeholder="Например: 500">
                    </div>

                    <div style="flex: 1; min-width: 190px;">
                        <label for="sort" class="form-label">Сортировка</label>
                        <select name="sort" id="sort" class="form-control">
                            <option value="cost_asc" <?= $sortBy === 'cost_asc' ? 'selected' : '' ?>>Сначала дешевые
                            </option>
                            <option value="cost_desc" <?= $sortBy === 'cost_desc' ? 'selected' : '' ?>>Сначала дорогие
                            </option>
                            <option value="newest" <?= $sortBy === 'newest' ? 'selected' : '' ?>>Новые награды</option>
                        </select>
                    </div>

                    <div style="display: flex; gap: 8px;">
                        <button type="submit" class="btn btn-primary">Применить</button>
                        <?php if ($maxPoints > 0 || $selectedType !== ''): ?>
                            <a href="<?= htmlspecialchars('catalog.php') ?>" class="btn btn-outline">Сбросить</a>
                        <?php endif; ?>
                    </div>
                </form>

            </section>

            <?php if (!empty($rewards)): ?>
                <section class="grid-3">
                    <?php foreach ($rewards as $reward): ?>
                        <?php $inStock = ((int) $reward['stock_qty'] > 0); ?>
                        <article class="card" style="display: flex; flex-direction: column; justify-content: space-between;">
                            <div>
                                <div
                                    style="display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 10px; flex-wrap: wrap;">
                                    <span class="role-tag"><?= htmlspecialchars($reward['reward_type']) ?></span>
                                    <span
                                        style="font-size: 0.78rem; font-weight: 600; color: #fff; background: <?= htmlspecialchars($reward['badge_color']) ?>; padding: 2px 8px; border-radius: var(--radius);">
                                        <?= htmlspecialchars($reward['level_name']) ?>
                                    </span>
                                </div>

                                <?php if (!empty($reward['image_path'])): ?>
                                    <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: 6px; padding: 10px; text-align: center; height: 150px; display: flex; align-items: center; justify-content: center;"
                                        class="mb-1">
                                        <img src="<?= htmlspecialchars(ltrim($reward['image_path'], '/')) ?>"
                                            alt="<?= htmlspecialchars($reward['title']) ?>"
                                            style="max-width: 100%; max-height: 130px; object-fit: contain;">
                                    </div>
                                <?php endif; ?>

                                <h2 style="font-size: 1.12rem; margin-bottom: 8px;">
                                    <a href="<?= htmlspecialchars('reward_detail.php?id=' . (int) $reward['reward_id']) ?>"
                                        style="color: var(--primary-dark);">
                                        <?= htmlspecialchars($reward['title']) ?>
                                    </a>
                                </h2>

                                <?php if (!empty($reward['description'])): ?>
                                    <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 14px;">
                                        <?= htmlspecialchars($reward['description']) ?>
                                    </p>
                                <?php endif; ?>
                            </div>

                            <div>
                                <div style="font-size: 0.85rem; margin-bottom: 10px;">
                                    <?= $inStock ? 'В наличии: ' . (int) $reward['stock_qty'] . ' шт.' : 'Временно закончилось' ?>
                                </div>
                                <div
                                    style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--border-color); padding-top: 12px; gap: 8px;">
                                    <strong class="accent-text-bold">
                                        <?= (int) $reward['cost_points'] ?> баллов
                                    </strong>
                                    <div style="display: flex; gap: 6px;">
                                        <a href="<?= htmlspecialchars('reward_detail.php?id=' . (int) $reward['reward_id']) ?>"
                                            class="btn btn-sm btn-outline">
                                            Подробнее
                                        </a>
                                        <?php if ($inStock && getCurrentUserRole() === 'student'): ?>
                                            <a href="<?= htmlspecialchars('user_dashboard/exchange.php?reward_id=' . (int) $reward['reward_id']) ?>"
                                                class="btn btn-sm btn-primary">
                                                Обменять
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </section>
            <?php else: ?>
                <section class="card">
                    <p style="color: var(--text-muted);">
                        По заданным условиям награды не найдены.
                    </p>
                </section>
            <?php endif; ?>

        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>

</html>