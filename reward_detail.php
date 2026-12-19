<?php

$reward = null;

require_once 'db.php';

$rewardId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($rewardId > 0) {
    try {
        $stmt = $pdo->prepare(
            "SELECT r.reward_id, r.title, r.reward_type, r.description,
                    r.cost_points, r.stock_qty, r.image_path, r.is_available, r.created_at,
                    l.level_id AS min_level_id, l.level_name, l.badge_color, l.sort_order AS min_level_order
             FROM rewards r
             JOIN loyalty_levels l ON r.min_level_id = l.level_id
             WHERE r.reward_id = :id AND r.is_available = 1
             LIMIT 1"
        );
        $stmt->execute([':id' => $rewardId]);
        $reward = $stmt->fetch() ?: null;
    } catch (PDOException $e) {
        $reward = null;
    }
}

?>

<!DOCTYPE html>
<html lang="ru">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Описание награды</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php include 'header.php' ?>;

    <main class="main-content">
        <div class="container">

            <?php if ($reward): ?>
                <?php $costPoints = (int) $reward['cost_points']; ?>

                <section class="card" style="margin-bottom: 24px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 14px;">
                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                            <span class="role-tag">
                                <?= htmlspecialchars($reward['reward_type']) ?>
                            </span>
                            <span
                                style="font-size: 0.82rem; font-weight: 600; color: #fff; background: <?= htmlspecialchars($reward['badge_color']) ?>; padding: 3px 10px; border-radius: var(--radius);">
                                Минимальный статус: <?= htmlspecialchars($reward['level_name']) ?>
                            </span>
                        </div>
                    </div>

                    <h1 style="font-size: 1.65rem; color: var(--primary-dark); margin-bottom: 16px;">
                        <?= htmlspecialchars($reward['title']) ?>
                    </h1>

                    <div style="align-items: start;">
                        <div>
                            <?php if (!empty($reward['image_path'])): ?>
                                <img src="<?= htmlspecialchars($reward['image_path']) ?>"
                                    alt="<?= htmlspecialchars($reward['title']) ?>"
                                    style="width: 100%; max-height: 340px; object-fit: cover; border-radius: var(--radius); border: 1px solid var(--border-color); margin-bottom: 16px;">
                            <?php endif; ?>

                            <h2 style="font-size: 1.15rem; color: var(--primary-dark); margin-bottom: 8px;">
                                Описание
                            </h2>

                            <p style="font-size: 0.96rem; color: var(--text-main); line-height: 1.65; margin-bottom: 14px;">
                                <?= htmlspecialchars($reward['description']) ?>
                            </p>

                            <h2 style="font-size: 1.15rem; color: var(--primary-dark); margin-bottom: 8px;">
                                Стоимость
                            </h2>

                            <p style="font-size: 1.25rem; font-weight: 700; color: var(--accent); margin-bottom: 14px;">
                                <?= $costPoints ?> баллов
                            </p>

                            <p style="margin-bottom: 6px;">
                                В наличии доступно: <strong><?= (int) $reward['stock_qty'] ?> шт.</strong>
                            </p>
                        </div>
                    </div>
                </section>
                <div>
                    <a href="<?= htmlspecialchars('catalog.php') ?>" class="btn btn-outline">&larr; Вернуться на витрину наград</a>
                </div>

            <?php else: ?>
                <section class="card">
                    <h1 style="font-size: 1.5rem; color: var(--primary-dark); margin-bottom: 10px;">
                        Награда не найдена
                    </h1>
                    <p style="color: var(--text-muted); margin-bottom: 16px;">
                        Возможно, выбранная позиция была снята с витрины или указана некорректная ссылка.
                    </p>
                    <a href="<?= htmlspecialchars('catalog.php') ?>" class="btn btn-primary">Перейти в каталог наград</a>
                </section>
            <?php endif; ?>

        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>

</html>