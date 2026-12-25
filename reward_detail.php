<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';
require_once 'functions.php';

$reward = null;
$userWallet = null;
$rewardId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$isStaff = in_array(getCurrentUserRole(), ['admin', 'manager'], true);
$isAvailable = $isStaff ? '' : 'AND r.is_available = 1';

if ($rewardId > 0) {
    try {
        $stmt = $pdo->prepare(
            "SELECT r.reward_id, r.title, r.reward_type, r.description,
                    r.cost_points, r.stock_qty, r.image_path, r.is_available, r.created_at,
                    l.level_id AS min_level_id, l.level_name, l.badge_color, l.sort_order AS min_level_order
             FROM rewards r
             JOIN loyalty_levels l ON r.min_level_id = l.level_id
             WHERE r.reward_id = :id $isAvailable
             LIMIT 1"
        );
        $stmt->execute([':id' => $rewardId]);
        $reward = $stmt->fetch() ?: null;
    } catch (PDOException $e) {
        $reward = null;
    }
}

// Если пользователь авторизован, получем его баланс и текущий уровень
if ($reward && isCurrentUserLoggedIn()) {
    try {
        $walletStmt = $pdo->prepare(
            "SELECT w.current_balance, l.level_name, l.sort_order AS user_level_order
             FROM user_wallets w
             JOIN loyalty_levels l ON w.level_id = l.level_id
             WHERE w.user_id = :user_id
             LIMIT 1"
        );
        $walletStmt->execute([':user_id' => (int) $_SESSION['user']['user_id']]);
        $userWallet = $walletStmt->fetch() ?: null;
    } catch (PDOException $e) {
        $userWallet = null;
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
                <?php
                $inStock = ((int) $reward['stock_qty'] > 0);
                $costPoints = (int) $reward['cost_points'];
                ?>

                <?php if (getCurrentUserRole() === 'student' && $userWallet): ?>
                    <section class="card mb-2" style="padding: 12px 18px; border-left: 4px solid var(--primary);">
                        <div class="muted-text">Доступный баланс:</div>
                        <div class="page-title" style="color: var(--primary); margin-bottom: 2px;">
                            <?= (int) $userWallet['current_balance'] ?> баллов
                        </div>
                        <div class="muted-text">Уровень: <strong><?= htmlspecialchars($userWallet['level_name']) ?></strong>
                        </div>
                    </section>
                <?php endif; ?>

                <section class="card mb-3">
                    <div class="section-header" style="margin-bottom: 12px;">
                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                            <span class="role-tag"><?= htmlspecialchars($reward['reward_type']) ?></span>
                            <span
                                style="font-size: 0.82rem; font-weight: 600; color: #fff; background: <?= htmlspecialchars($reward['badge_color']) ?>; padding: 3px 10px; border-radius: 12px;">
                                Минимальный уровень: <?= htmlspecialchars($reward['level_name']) ?>
                            </span>
                            <?php if ((int) $reward['is_available'] === 0): ?>
                                <span class="role-tag" style="background: #fee2e2; color: #991b1b;">
                                    Скрыто с витрины
                                </span>
                            <?php endif; ?>
                        </div>
                        <span class="muted-text">
                            Добавлено: <?= htmlspecialchars(formatDate($reward['created_at'])) ?>
                        </span>
                    </div>

                    <h1 class="page-title mb-2"><?= htmlspecialchars($reward['title']) ?></h1>

                    <?php if (!empty($reward['image_path'])): ?>
                        <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius); padding: 16px; text-align: center;"
                            class="mb-2">
                            <img src="<?= htmlspecialchars(ltrim($reward['image_path'], '/')) ?>"
                                alt="<?= htmlspecialchars($reward['title']) ?>"
                                style="max-width: 100%; max-height: 280px; width: auto; height: auto; object-fit: contain; border-radius: 6px;">
                        </div>
                    <?php endif; ?>

                    <h2 class="card-title">Описание награды</h2>
                    <p class="muted-text mb-3" style="line-height: 1.65;">
                        <?= htmlspecialchars($reward['description']) ?>
                    </p>
                    <div class="mb-3"
                        style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius); padding: 20px;">
                        <div class="muted-text">Стоимость обмена</div>
                        <div class="page-title accent-text-bold mt-1 mb-2"><?= $costPoints ?> баллов</div>

                        <div class="mb-2" style="font-size: 0.94rem;">
                            <div class="mb-1">
                                Наличие:
                                <strong>
                                    <?= $inStock ? (int) $reward['stock_qty'] . ' шт. доступно' : 'Нет в наличии' ?>
                                </strong>
                            </div>
                        </div>
                    </div>

                    <?php if (getCurrentUserRole() === 'student' && $userWallet): ?>
                        <?php
                        $requiredPoints = ((int) $userWallet['current_balance'] >= $costPoints);
                        $requiredLevel = ((int) $userWallet['user_level_order'] >= (int) $reward['min_level_order']);
                        ?>

                        <?php if (!$inStock): ?>
                            <button type="button" class="btn btn-outline" style="width: 100%; opacity: 0.6;" disabled>
                                Временно нет в наличии
                            </button>
                        <?php elseif (!$requiredLevel): ?>
                            <div class="alert alert-error mb-1">
                                Для обмена требуется уровень не ниже «<?= htmlspecialchars($reward['level_name']) ?>».
                            </div>
                            <a href="levels.php" class="btn btn-outline" style="width: 100%;">
                                Узнать как повысить уровень
                            </a>
                        <?php elseif (!$requiredPoints): ?>
                            <div class="alert alert-error mb-1">
                                Не хватает <?= $costPoints - (int) $userWallet['current_balance'] ?> баллов для оформления обмена.
                            </div>
                            <a href="activities.php" class="btn btn-primary" style="width: 100%;">
                                Посмотреть как накопить баллы
                            </a>
                        <?php else: ?>
                            <a href="user_dashboard/exchange.php?reward_id=<?= (int) $reward['reward_id'] ?>"
                                class="btn btn-primary" style="width: 100%;">
                                Оформить обмен баллов
                            </a>
                        <?php endif; ?>
                    <?php elseif (!isCurrentUserLoggedIn()): ?>
                        <p class="mt-2 mb-2">
                            Войдите в личный кабинет участника программы лояльности, чтобы обменять накопленные баллы на это
                            поощрение.
                        </p>
                        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                            <a href="login.php" class="btn btn-primary" style="flex: 1;">Войти в кабинет</a>
                            <a href="register.php" class="btn btn-outline" style="flex: 1;">Регистрация</a>
                        </div>
                    <?php endif; ?>

                </section>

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