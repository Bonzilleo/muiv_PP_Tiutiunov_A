<?php

$currentScript = basename($_SERVER['SCRIPT_NAME']);

$userMenuItems = [
    ['title' => 'Сводка и баланс',        'file' => 'dashboard.php'],
    ['title' => 'История операций',       'file' => 'transactions.php'],
    ['title' => 'Подать заявку на баллы', 'file' => 'submit_activity.php'],
    ['title' => 'Обмен баллов',           'file' => 'exchange.php'],
    ['title' => 'Мои заказы и награды',   'file' => 'my_orders.php'],
    ['title' => 'Профиль и настройки',    'file' => 'profile.php'],
];
?>
<nav aria-label="Меню личного кабинета" class="card mb-3" style="padding: 10px;">
    <ul style="list-style: none; display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; margin: 0;">
        <?php foreach ($userMenuItems as $item): ?>
            <?php $active = ($currentScript === $item['file']); ?>
            <li>
                <a href="<?= htmlspecialchars($item['file']) ?>"
                   class="btn btn-sm <?= $active ? 'btn-primary' : 'btn-outline' ?>">
                    <?= htmlspecialchars($item['title']) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>