<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'functions.php';

$currentScript = basename($_SERVER['SCRIPT_NAME']);

// 10 пунктов основного меню
$mainMenu = [
    ['title' => 'Главная', 'file' => 'index.php'],
    ['title' => 'О программе', 'file' => 'about.php'],
    ['title' => 'Уровни и статусы', 'file' => 'levels.php'],
    ['title' => 'Как копить баллы', 'file' => 'activities.php'],
    ['title' => 'Витрина наград', 'file' => 'catalog.php'],
    ['title' => 'Новости и акции', 'file' => 'news.php'],
    ['title' => 'Вопросы (FAQ)', 'file' => 'faq.php'],
    ['title' => 'Контакты', 'file' => 'contacts.php'],
    // Панель для пользователя добавлю позже
    ['title' => 'Личный кабинет', 'file' => 'login.php'],
    ['title' => 'Регистрация', 'file' => 'register.php'],
];
?>

<header class="site-header">
    <div class="header-top">
        <div class="container header-top-inner">
            <a href="index.php" class="brand-logo">
                <span class="brand-badge">МУИВ</span>
                <span class="brand-text">
                    <strong>Программа лояльности</strong>
                    <small>Личный кабинет участника</small>
                </span>
            </a>

            <div class="header-user-actions">
                <a href="login.php" class="btn btn-sm btn-outline">Вход</a>
                <a href="register.php" class="btn btn-sm btn-primary">Стать участником</a>

                <button type="button" class="mobile-menu-toggle" id="mobileMenuBtn" aria-label="Открыть меню">
                    ☰
                </button>
            </div>
        </div>
    </div>

    <nav class="main-nav" id="mainNav" aria-label="Основное меню">
        <div class="container">
            <ul class="nav-list">
                <?php foreach ($mainMenu as $item): ?>
                    <?php
                    $isActive = ($currentScript === basename($item['file']));
                    ?>
                    <li class="nav-item">
                        <!-- На панели меню будем помечать темным цветом текущую страницу -->
                        <a href="<?= htmlspecialchars($item['file']) ?>" class="nav-link<?= $isActive ? ' active' : '' ?>">
                            <?= htmlspecialchars($item['title']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </nav>
</header>