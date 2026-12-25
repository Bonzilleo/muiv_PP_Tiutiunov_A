<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../auth.php';

requireRole(['admin', 'manager']);

// Обработка комментария менеджера
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $messageId = isset($_POST['message_id']) ? (int) $_POST['message_id'] : 0;
    $action = $_POST['action'] ?? '';

    if ($messageId > 0 && $action === 'reply') {
        $commentText = trim($_POST['manager_comments'] ?? '');
        if ($commentText !== '') {
            $stmt = $pdo->prepare(
                "UPDATE feedback_messages
                 SET reply_text = :comment, status = 'answered'
                 WHERE message_id = :mid"
            );
            $stmt->execute([
                ':comment' => $commentText,
                ':mid' => $messageId,
            ]);
        }
    }
    redirect('admin_dashboard/reports_feedback.php');
}

// Фильтрация и поиск по обращениям
$statusFilter = $_GET['status'] ?? 'new';
$searchQuery = trim($_GET['q'] ?? '');

$sql = "SELECT message_id, sender_name, sender_email, subject, message_text, status, reply_text, created_at
        FROM feedback_messages
        WHERE 1=1";
$params = [];

if (in_array($statusFilter, ['new', 'answered'], true)) {
    $sql .= " AND status = :status";
    $params[':status'] = $statusFilter;
}

if ($searchQuery !== '') {
    $sql .= " AND (sender_name LIKE :q1 OR sender_email LIKE :q2 OR subject LIKE :q3)";
    $like = '%' . $searchQuery . '%';
    $params[':q1'] = $like;
    $params[':q2'] = $like;
    $params[':q3'] = $like;
}

$sql .= " ORDER BY created_at DESC, message_id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$messages = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="ru">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Обратная связь и отчеты</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <?php include __DIR__ . '/../header.php'; ?>
    <?php include __DIR__ . '/admin_menu.php'; ?>
    <main class="main-content">
        <div class="container">
            <section class="card mb-3">
                <div class="section-header" style="margin-bottom: 8px;">
                    <div>
                        <h1 class="page-title">Сводная отчётность и обращения</h1>
                        <p class="muted-text">
                            Формирование отчётных документов по активности участников, выданным наградам и журналу
                            обращений обратной связи.
                        </p>
                    </div>
                    <div class="mt-2" style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <a href="reports_feedback.php?export=xlsx" class="btn btn-primary">
                            Сводная ведомость (.xlsx)
                        </a>
                        <a href="reports_feedback.php?export=docx" class="btn btn-outline">
                            Аналитическая справка (.docx)
                        </a>
                        <a href="reports_feedback.php?export=feedback_docx" class="btn btn-outline">
                            Журнал обращений (.docx)
                        </a>
                    </div>
                </div>
            </section>

            <section class="card mb-3">
                <h2 class="card-title">Входящие обращения обратной связи</h2>

                <div style="display: flex; gap: 8px; flex-wrap: wrap;" class="mb-2">
                    <a href="reports_feedback.php?status=new"
                        class="btn btn-sm <?= $statusFilter === 'new' ? 'btn-primary' : 'btn-outline' ?>">Новые</a>
                    <a href="reports_feedback.php?status=answered"
                        class="btn btn-sm <?= $statusFilter === 'answered' ? 'btn-primary' : 'btn-outline' ?>">Отвеченные</a>
                    <a href="reports_feedback.php?status=all"
                        class="btn btn-sm <?= $statusFilter === 'all' ? 'btn-primary' : 'btn-outline' ?>">Все
                        обращения</a>
                </div>

                <form method="get" action="reports_feedback.php" style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <input type="hidden" name="status" value="<?= htmlspecialchars($statusFilter) ?>">
                    <input type="text" name="q" class="form-control" style="max-width: 380px;"
                        value="<?= htmlspecialchars($searchQuery) ?>" placeholder="Поиск по ФИО, email или теме...">
                    <button type="submit" class="btn btn-primary">Найти</button>
                    <?php if ($searchQuery !== ''): ?>
                        <a href="reports_feedback.php?status=<?= htmlspecialchars($statusFilter) ?>"
                            class="btn btn-outline">Сбросить</a>
                    <?php endif; ?>
                </form>
            </section>

            <section class="card">
                <h2 class="card-title">Список обращений</h2>

                <?php if (!empty($messages)): ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>№ / Дата</th>
                                    <th>Отправитель</th>
                                    <th>Тема и текст вопроса</th>
                                    <th>Статус</th>
                                    <th style="min-width: 280px;">Комментарий менеджера</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $statusLabels = [
                                    'new' => ['text' => 'Новое'],
                                    'answered' => ['text' => 'Отвечено'],
                                ];
                                foreach ($messages as $msg):
                                    $status = $statusLabels[$msg['status']] ?? ['text' => $msg['status']];
                                    ?>
                                    <tr>
                                        <td>
                                            <strong>#
                                                <?= (int) $msg['message_id'] ?>
                                            </strong><br>
                                            <span>
                                                <?= htmlspecialchars(formatDate($msg['created_at'], true)) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <strong>
                                                <?= htmlspecialchars($msg['sender_name']) ?>
                                            </strong><br>
                                            <span>
                                                <?= htmlspecialchars($msg['sender_email']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <strong>
                                                <?= htmlspecialchars($msg['subject']) ?>
                                            </strong>
                                            <div class="mt-1">
                                                <?= nl2br(htmlspecialchars($msg['message_text'])) ?>
                                            </div>
                                        </td>
                                        <td><span>
                                                <?= htmlspecialchars($status['text']) ?>
                                            </span></td>
                                        <td>
                                            <?php if (!empty($msg['reply_text'])): ?>
                                                <div class="mb-1"
                                                    style="background: #f8fafc; border-left: 3px solid var(--primary); padding: 6px 10px; border-radius: 4px; font-size: 0.88rem;">
                                                    <strong>Текущий ответ:</strong><br>
                                                    <?= nl2br(htmlspecialchars($msg['reply_text'])) ?>
                                                </div>
                                            <?php endif; ?>

                                            <form method="post" action="reports_feedback.php">
                                                <input type="hidden" name="message_id" value="<?= (int) $msg['message_id'] ?>">
                                                <textarea name="manager_comments" rows="2" class="form-control mb-1"
                                                    style="font-size: 0.85rem; padding: 6px 8px;"
                                                    placeholder="Комментарий менеджера по обращению..."><?= htmlspecialchars($msg['manager_comments'] ?? '') ?></textarea>
                                                <button type="submit" name="action" value="reply"
                                                    class="btn btn-primary btn-sm">
                                                    <?= !empty($msg['reply_text']) ? 'Обновить комментарий' : 'Сохранить комментарий' ?>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="muted-text">Обращений по выбранному фильтру не найдено.</p>
                <?php endif; ?>
            </section>
        </div>
    </main>

    <?php include __DIR__ . '/../footer.php'; ?>

</body>

</html>