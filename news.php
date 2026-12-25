<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';
require_once 'functions.php';

$searchQuery = trim($_GET['q'] ?? '');

$sql = "SELECT n.news_id, n.title, n.summary, n.content, n.image_path, n.published_at,
               u.full_name AS author_name
        FROM news n
        LEFT JOIN users u ON n.author_id = u.user_id
        WHERE 1=1";
$params = [];

if ($searchQuery !== '') {
    $sql .= " AND (n.title LIKE :q1 OR n.summary LIKE :q2 OR n.content LIKE :q3)";
    $like = '%' . $searchQuery . '%';
    $params[':q1'] = $like;
    $params[':q2'] = $like;
    $params[':q3'] = $like;
}

$sql .= " ORDER BY n.published_at DESC, n.news_id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$newsList = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="ru">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Новости программы лояльности</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php include 'header.php' ?>;

    <main class="main-content">
        <div class="container">

            <section class="card mb-3">
                <h1 class="page-title">
                    Новости и специальные предложения программы лояльности
                </h1>
                <p class="muted-text mb-2">
                    Следите за обновлениями по мероприятиям университета и пополнением витрины наград университета.
                </p>

                <form method="get" action="news.php" style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <input type="text" name="q" class="form-control" style="max-width: 420px;"
                        value="<?= htmlspecialchars($searchQuery) ?>" placeholder="Поиск по новостям и акциям...">
                    <button type="submit" class="btn btn-primary">Найти</button>
                    <?php if ($searchQuery !== ''): ?>
                        <a href="news.php" class="btn btn-outline">Сбросить</a>
                    <?php endif; ?>
                </form>
            </section>

            <?php if (!empty($newsList)): ?>
                <section class="grid-3 mb-3">
                    <?php foreach ($newsList as $item): ?>
                        <?php
                        $previewText = !empty($item['summary']) ? $item['summary'] : $item['content'];
                        if (mb_strlen($previewText) > 150) {
                            $previewText = mb_substr($previewText, 0, 147) . '...';
                        }
                        ?>
                        <article class="card card-flex">
                            <div>
                                <?php if (!empty($item['image_path'])): ?>
                                    <div style="background: #f8fafc; border-radius: 6px; padding: 8px; text-align: center; height: 160px; display: flex; align-items: center; justify-content: center;"
                                        class="mb-2">
                                        <img src="<?= htmlspecialchars(ltrim($item['image_path'], '/')) ?>" alt="<?= htmlspecialchars($item['title']) ?>"
                                            style="max-width: 100%; max-height: 144px; object-fit: contain;">
                                    </div>
                                <?php endif; ?>

                                <div class="muted-text mb-1">
                                    <?= htmlspecialchars(formatDate($item['published_at'])) ?> &bull;
                                    <?= htmlspecialchars($item['author_name'] ?? 'Редакция МУИВ') ?>
                                </div>

                                <h2 class="item-title mb-1">
                                    <a href="news_article.php?id=<?= (int) $item['news_id'] ?>"
                                        style="color: var(--primary-dark);">
                                        <?= htmlspecialchars($item['title']) ?>
                                    </a>
                                </h2>

                                <p class="muted-text mb-2">
                                    <?= htmlspecialchars($previewText) ?>
                                </p>
                            </div>

                            <div class="card-footer-row">
                                <a href="news_article.php?id=<?= (int) $item['news_id'] ?>"
                                    style="font-size: 0.9rem; font-weight: 500;">
                                    Читать полностью &rarr;
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </section>
            <?php else: ?>
                <section class="card">
                    <p class="muted-text">По вашему запросу новостей пока не найдено.</p>
                </section>
            <?php endif; ?>

        </div>
    </main>


    <?php include 'footer.php'; ?>

</body>

</html>