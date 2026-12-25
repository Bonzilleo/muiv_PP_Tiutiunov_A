<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../auth.php';

$userId = (int) $_SESSION['user']['user_id'];
$preselectedActivityId = isset($_GET['activity_id']) ? (int) $_GET['activity_id'] : 0;

$errors = [];
$selectedActivityId = $preselectedActivityId;
$participantComment = '';

// Получаем список всех активных мероприятий (is_active = 1)
$activities = $pdo->query(
    "SELECT a.activity_id, a.title, a.points_reward, a.event_date, c.category_name
     FROM activities a
     JOIN activity_categories c ON a.category_id = c.category_id
     WHERE a.is_active = 1
     ORDER BY a.event_date DESC, a.title ASC"
)->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selectedActivityId = isset($_POST['activity_id']) ? (int) $_POST['activity_id'] : 0;
    $participantComment = trim($_POST['participant_comment'] ?? '');

    if ($selectedActivityId <= 0) {
        $errors[] = 'Выберите мероприятие или активность из списка.';
    }

    // Проверка загрузки подтверждающего файла
    if (!isset($_FILES['proof_file']) || $_FILES['proof_file']['error'] === UPLOAD_ERR_NO_FILE) {
        $errors[] = 'Прикрепите файл, подтверждающий участие (сертификат, диплом или фото).';
    } elseif ($_FILES['proof_file']['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Ошибка при загрузке файла на сервер. Попробуйте выбрать другой файл.';
    } else {
        $fileTmpPath = $_FILES['proof_file']['tmp_name'];
        $originalName = $_FILES['proof_file']['name'];
        $fileSize = (int) $_FILES['proof_file']['size'];
        $extension = mb_strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'];
        if (!in_array($extension, $allowedExtensions, true)) {
            $errors[] = 'Недопустимый формат файла. Разрешены: PDF, JPG, PNG, DOC, DOCX.';
        }

        if ($fileSize > 50 * 1024 * 1024) {
            $errors[] = 'Размер файла не должен превышать 50 МБ.';
        }
    }

    if (empty($errors)) {
        try {
            $uploadDir = __DIR__ . '/../uploads/proofs/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            $newFileName = sprintf('proof_%d_%s.%s', $userId, bin2hex(random_bytes(8)), $extension);
            $destinationPath = $uploadDir . $newFileName;
            $relativeDbPath = 'uploads/proofs/' . $newFileName;

            if (!move_uploaded_file($fileTmpPath, $destinationPath)) {
                throw new RuntimeException('Не удалось сохранить файл в каталог uploads/proofs/.');
            }

            $insertStmt = $pdo->prepare(
                "INSERT INTO activity_claims (user_id, activity_id, proof_file_path, participant_comment, status)
                 VALUES (:user_id, :activity_id, :proof_file_path, :participant_comment, 'pending')"
            );
            $insertStmt->execute([
                ':user_id' => $userId,
                ':activity_id' => $selectedActivityId,
                ':proof_file_path' => $relativeDbPath,
                ':participant_comment' => $participantComment,
            ]);

            redirect('user_dashboard/submit_activity.php');
        } catch (Throwable $e) {
            error_log('Ошибка подачи заявки: ' . $e->getMessage());
            $errors[] = 'Не удалось сохранить заявку из-за технической ошибки.';
        }
    }
}

// Получаем список всех заявок от пользователя
$claimsStmt = $pdo->prepare(
    "SELECT ac.claim_id, ac.proof_file_path, ac.participant_comment, ac.manager_comment,
            ac.awarded_points, ac.status, ac.created_at,
            a.title AS activity_title, a.points_reward
     FROM activity_claims ac
     JOIN activities a ON ac.activity_id = a.activity_id
     WHERE ac.user_id = :user_id
     ORDER BY ac.created_at DESC, ac.claim_id DESC"
);
$claimsStmt->execute([':user_id' => $userId]);
$myClaims = $claimsStmt->fetchAll();

?>


<!DOCTYPE html>
<html lang="ru">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Подать заявку на получение баллов</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

    <?php include __DIR__ . '/../header.php'; ?>
    <?php include __DIR__ . '/user_menu.php'; ?>

    <main class="main-content">
        <div class="container">

            <section class="card mb-3">
                <h1 class="page-title">Подать заявку на начисление баллов</h1>
                <p class="muted-text mb-2">
                    Выберите мероприятие, в котором вы приняли участие, и загрузите подтверждающий документ
                    (скан грамоты, сертификата или фотоотчёт в формате PDF, JPG, PNG, DOCX размером до 50 МБ).
                </p>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-error">
                        <ul style="padding-left: 18px; margin: 0;">
                            <?php foreach ($errors as $err): ?>
                                <li>
                                    <?= htmlspecialchars($err) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="submit_activity.php" enctype="multipart/form-data" novalidate>
                    <div class="form-group">
                        <label for="activity_id" class="form-label">Мероприятие / активность <span
                                style="color: var(--danger);">*</span></label>
                        <select id="activity_id" name="activity_id" class="form-control" required>
                            <option value="">— Выберите мероприятие из списка —</option>
                            <?php foreach ($activities as $activity): ?>
                                <option value="<?= (int) $activity['activity_id'] ?>"
                                    <?= $selectedActivityId === (int) $activity['activity_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($activity['title']) ?> (+<?= (int) $activity['points_reward'] ?> баллов)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="proof_file" class="form-label">Подтверждающий файл <span
                                style="color: var(--danger);">*</span></label>
                        <input type="file" id="proof_file" name="proof_file" class="form-control"
                            accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" required>
                    </div>

                    <div class="form-group">
                        <label for="participant_comment" class="form-label">Комментарий к заявке (необязательно)</label>
                        <textarea id="participant_comment" name="participant_comment" rows="3" class="form-control"
                            placeholder="Укажите роль в мероприятии, занятое место или номер секции..."><?= htmlspecialchars($participantComment) ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        Отправить заявку на проверку
                    </button>
                </form>
            </section>

            <section class="card">
                <h2 class="card-title">Мои заявки на подтверждение активности. Всего <?= count($myClaims) ?></h2>

                <?php if (!empty($myClaims)): ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>№</th>
                                    <th>Дата подачи</th>
                                    <th>Мероприятие</th>
                                    <th>Файл</th>
                                    <th>Статус</th>
                                    <th>Баллы</th>
                                    <th>Комментарий менеджера</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($myClaims as $claim): ?>
                                    <?php
                                    $statusLabels = [
                                        'pending' => ['text' => 'На рассмотрении'],
                                        'approved' => ['text' => 'Подтверждена'],
                                        'rejected' => ['text' => 'Отклонена'],
                                    ];
                                    $st = $statusLabels[$claim['status']] ?? ['text' => $claim['status']];
                                    ?>
                                    <tr>
                                        <td>#<?= (int) $claim['claim_id'] ?></td>
                                        <td><?= htmlspecialchars(formatDate($claim['created_at'], true)) ?></td>
                                        <td><?= htmlspecialchars($claim['activity_title']) ?></td>
                                        <td>
                                            <a href="../<?= htmlspecialchars(ltrim($claim['proof_file_path'], '/')) ?>"
                                                target="_blank" class="btn btn-sm btn-outline">
                                                Открыть файл
                                            </a>
                                        </td>
                                        <td><?= htmlspecialchars($st['text']) ?></td>
                                        <td>
                                            <?php if ($claim['status'] === 'approved'): ?>
                                                <strong class="success-text-bold">+<?= (int) $claim['awarded_points'] ?></strong>
                                            <?php else: ?>
                                                <span class="muted-text"><?= (int) $claim['points_reward'] ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="muted-text"><?= htmlspecialchars($claim['manager_comment'] ?? '—') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="muted-text">
                        Вы ещё не подавали заявок на начисление баллов. Заполните форму выше, чтобы отправить первую заявку.
                    </p>
                <?php endif; ?>
            </section>

        </div>
    </main>

    <?php include __DIR__ . '/../footer.php'; ?>

</body>

</html>