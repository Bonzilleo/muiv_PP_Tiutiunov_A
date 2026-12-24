<?php

$currentScript = basename($_SERVER['SCRIPT_NAME']);

$adminMenuItems = [
    ['title' => 'Дашборд и сводка',        'file' => 'index.php'],
    ['title' => 'Модерация заявок',        'file' => 'claims.php'],
    ['title' => 'Заказы наград',        'file' => 'orders.php'],
    ['title' => 'Пользователи и роли',     'file' => 'users.php'],
    ['title' => 'Каталог наград и событий','file' => 'catalog_manage.php'],
    ['title' => 'Обратная связь и отчёты', 'file' => 'reports_feedback.php'],
];
?>
<nav aria-label="Меню панели управления" class="card mb-3" style="padding: 10px;">
    <ul style="list-style: none; display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; margin: 0;">
        <?php foreach ($adminMenuItems as $item): ?>
            <?php $active = ($currentAdminPage === $item['file']); ?>
            <li>
                <a href="<?= htmlspecialchars($item['file']) ?>"
                   class="btn btn-sm <?= $active ? 'btn-primary' : 'btn-outline' ?>">
                    <?= htmlspecialchars($item['title']) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>