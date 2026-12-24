<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../auth.php';

$userId = (int) $_SESSION['user']['user_id'];
$preselectedRewardId = isset($_GET['reward_id']) ? (int)$_GET['reward_id'] : 0;

// Получаем данные счета пользователя
$walletStmt = $pdo->prepare(
    "SELECT w.wallet_id, w.account_number, w.current_balance, w.total_spent,
            l.level_name, l.sort_order AS user_level_order
     FROM user_wallets w
     JOIN loyalty_levels l ON w.level_id = l.level_id
     WHERE w.user_id = :uid
     LIMIT 1"
);

$walletStmt->execute([':uid' => $userId]);
$wallet = $walletStmt->fetch();

if (!$wallet) {
    redirect('user_dashboard/dashboard.php');
}

// Получаем список актуальных наград
$rewards = $pdo->query(
    "SELECT r.reward_id, r.title, r.reward_type, r.description, r.cost_points, r.stock_qty,
            l.level_name, l.badge_color, l.sort_order AS min_level_order
     FROM rewards r
     JOIN loyalty_levels l ON r.min_level_id = l.level_id
     WHERE r.is_available = 1
     ORDER BY r.cost_points ASC, r.reward_id DESC"
)->fetchAll();

?>

<!DOCTYPE html>
<html lang="ru">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Обмен баллов</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

    <?php include __DIR__ . '/../header.php'; ?>
    <?php include __DIR__ . '/user_menu.php'; ?>

    <main class="main-content">
        <div class="container">
            <section class="card mb-3">
                <div class="section-header" style="margin-bottom: 0;">
                    <div>
                        <h1 class="page-title">Обмен баллов на награды</h1>
                        <p class="muted-text">
                            Выберите награду из витрины. После подтверждения баллы спишутся со счёта.
                        </p>
                    </div>
                    <div class="card" style="padding: 12px 18px; border-left: 4px solid var(--primary);">
                        <div class="muted-text">Доступный баланс:</div>
                        <div class="page-title" style="color: var(--primary); margin-bottom: 2px;">
                            <?= (int) $wallet['current_balance'] ?> баллов
                        </div>
                        <div class="muted-text">Уровень: <strong><?= htmlspecialchars($wallet['level_name']) ?></strong>
                        </div>
                    </div>
                </div>
            </section>

            <?php if (!empty($rewards)): ?>
                <section class="grid-3">
                    <?php foreach ($rewards as $item): ?>
                        <?php
                        $cost = (int) $item['cost_points'];
                        $inStock = ((int) $item['stock_qty'] > 0);
                        $levelRequired = ((int) $wallet['user_level_order'] >= (int) $item['min_level_order']);
                        $balanceRequired = ((int) $wallet['current_balance'] >= $cost);
                        $isSelected = ($preselectedRewardId === (int) $item['reward_id']);
                        ?>
                        <article class="card card-flex" style="<?= $isSelected ? 'border: 2px solid var(--primary);' : '' ?>">
                            <div>
                                <div class="section-header" style="margin-bottom: 8px;">
                                    <span class="role-tag">
                                        <?= htmlspecialchars($item['reward_type']) ?>
                                    </span>
                                    <span
                                        style="font-size: 0.78rem; font-weight: 600; color: #fff; background: <?= htmlspecialchars($item['badge_color']) ?>; padding: 2px 8px; border-radius: 12px;">
                                        От уровня:
                                        <?= htmlspecialchars($item['level_name']) ?>
                                    </span>
                                </div>

                                <h2 class="item-title">
                                    <?= htmlspecialchars($item['title']) ?>
                                </h2>

                                <?php if (!empty($item['description'])): ?>
                                    <p class="muted-text mb-2">
                                        <?= htmlspecialchars($item['description']) ?>
                                    </p>
                                <?php endif; ?>
                            </div>

                            <div>
                                <div class="mb-1">
                                    В наличии: <strong>
                                        <?= (int) $item['stock_qty'] ?> шт.
                                    </strong>
                                </div>

                                <div class="mb-1">
                                    <span class="muted-text">Стоимость:</span>
                                    <strong>
                                        <?= $cost ?> баллов
                                    </strong>
                                </div>

                                <?php if (!$inStock): ?>
                                    <button type="button" class="btn btn-outline btn-sm" style="width: 100%; opacity: 0.6;"
                                        disabled>
                                        Нет в наличии
                                    </button>
                                <?php elseif (!$levelRequired): ?>
                                    <button type="button" class="btn btn-outline btn-sm" style="width: 100%; opacity: 0.7;"
                                        disabled>
                                        Нужен уровень «<?= htmlspecialchars($item['level_name']) ?>»
                                    </button>
                                <?php elseif (!$balanceRequired): ?>
                                    <button type="button" class="btn btn-outline btn-sm" style="width: 100%; opacity: 0.7;"
                                        disabled>
                                        Не хватает <?= $cost - (int) $wallet['current_balance'] ?> баллов
                                    </button>
                                <?php else: ?>
                                    <form method="post" action="exchange.php"
                                        onsubmit="return confirm('Обменять <?= $cost ?> баллов на «<?= htmlspecialchars($item['title']) ?>»?');">
                                        <input type="hidden" name="reward_id" value="<?= (int) $item['reward_id'] ?>">
                                        <button type="submit" class="btn btn-primary btn-sm" style="width: 100%;">
                                            Обменять за <?= $cost ?> баллов
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </section>
            <?php else: ?>
                <section class="card">
                    <p class="muted-text">В каталоге пока нет доступных поощрений для обмена.</p>
                </section>
            <?php endif; ?>

        </div>
    </main>

    <?php include __DIR__ . '/../footer.php'; ?>

</body>

</html>