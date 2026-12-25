<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';
require_once 'functions.php';

$newsId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$article = null;

if ($newsId > 0) {
    $stmt = $pdo->prepare(
        "SELECT n.news_id, n.title, n.summary, n.content, n.image_path, n.published_at,
                u.full_name AS author_name
         FROM news n
         LEFT JOIN users u ON n.author_id = u.user_id
         WHERE n.news_id = :id
         LIMIT 1"
    );
    $stmt->execute([':id' => $newsId]);
    $article = $stmt->fetch() ?: null;
}

$pageTitle = $article ? $article['title'] : 'Новость не найдена';

?>
<!DOCTYPE html>
<html lang="ru">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?= $pageTitle ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php include 'header.php'; ?>

    <main class="main-content">
        <div class="container">

            <?php if ($article): ?>
                <article class="card mb-3">
                    <div class="muted-text mb-1">
                        Опубликовано: <strong>
                            <?= htmlspecialchars(formatDate($article['published_at'], true)) ?>
                        </strong> &bull;
                        Автор: <strong>
                            <?= htmlspecialchars($article['author_name'] ?? 'Редакция МУИВ') ?>
                        </strong>
                    </div>

                    <h1 class="page-title mb-2">
                        <?= htmlspecialchars($article['title']) ?>
                    </h1>

                    <?php if (!empty($article['image_path'])): ?>
                        <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius); padding: 16px; text-align: center;"
                            class="mb-2">
                            <img src="<?= htmlspecialchars(ltrim($article['image_path'], '/')) ?>" alt="<?= htmlspecialchars($article['title']) ?>"
                                style="max-width: 100%; max-height: 280px; object-fit: contain; border-radius: 6px;">
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($article['summary'])): ?>
                        <p class="mb-2"
                            style="font-weight: 500; color: var(--primary-dark); background: #f8fafc; padding: 12px 16px; border-left: 4px solid var(--primary); border-radius: 4px;">
                            <?= htmlspecialchars($article['summary']) ?>
                        </p>
                    <?php endif; ?>

                    <div style="line-height: 1.7; font-size: 0.98rem;">
                        <?= nl2br(htmlspecialchars($article['content'])) ?>
                    </div>
                </article>

                <div>
                    <a href="news.php" class="btn btn-outline">&larr; Вернуться ко всем новостям</a>
                </div>
            <?php else: ?>
                <section class="card">
                    <h1 class="page-title">Публикация не найдена</h1>
                    <p class="muted-text mb-2">Возможно, новость была удалена или указана неверная ссылка.</p>
                    <a href="news.php" class="btn btn-primary">К списку новостей</a>
                </section>
            <?php endif; ?>

        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>

</html>