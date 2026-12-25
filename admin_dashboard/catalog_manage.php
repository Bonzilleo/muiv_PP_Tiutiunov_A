<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../auth.php';

requireRole(['admin', 'manager']);

$activeTab = ($_GET['tab'] ?? 'activities') === 'rewards' ? 'rewards' : 'activities';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formType = $_POST['form_type'] ?? '';

    try {
        // Добавление нового мероприятия
        if ($formType === 'add_activity') {
            $catId = (int) ($_POST['category_id'] ?? 0);
            $title = trim($_POST['title'] ?? '');
            $desc = trim($_POST['description'] ?? '');
            $points = (int) ($_POST['points_reward'] ?? 0);
            $eventDate = trim($_POST['event_date'] ?? '');
            $deadlineDate = trim($_POST['deadline_date'] ?? '');
            $organizer = trim($_POST['organizer_unit'] ?? '');

            if ($catId > 0 && $title !== '' && $points > 0 && $eventDate !== '') {
                $stmt = $pdo->prepare(
                    "INSERT INTO activities (category_id, title, description, points_reward, event_date, deadline_date, organizer_unit, is_active)
             VALUES (:cid, :title, :descr, :pts, :edate, :ddate, :org, 1)"
                );
                $stmt->execute([
                    ':cid' => $catId,
                    ':title' => $title,
                    ':descr' => $desc,
                    ':pts' => $points,
                    ':edate' => $eventDate,
                    ':ddate' => $deadlineDate !== '' ? $deadlineDate : null,
                    ':org' => $organizer !== '' ? $organizer : 'Кафедра Бизнес-информатики МУИВ',
                ]);

                // Создаем новую новость о добавлении нового мероприятия
                $authorId = (int)$_SESSION['user']['user_id'];
                $newsStmt = $pdo->prepare(
                    "INSERT INTO news (author_id, title, summary, content, image_path, published_at)
                    VALUES (:author_id, :title, :summary, :content, NULL, NOW())"
                );
                $newsStmt->execute([
                    ':author_id' => $authorId,
                    ':title'     => 'Новое мероприятие: ' . $title,
                    ':summary'   => 'Открыт приём заявок на начисление +' . $points . ' баллов за участие в мероприятии «' . $title . '».',
                    ':content'   => ($desc !== '' ? $desc . "\n\n" : '')
                                . 'Дата проведения: ' . formatDate($eventDate) . '. '
                                . 'Начисление за подтверждённое участие: +' . $points . ' бонусных баллов.',
                ]);

            } else {
            }
            redirect('admin_dashboard/catalog_manage.php?tab=activities');
        }

        // Добавление нового поощрения на витрину (с загрузкой изображения)
        if ($formType === 'add_reward') {
            $title = trim($_POST['title'] ?? '');
            $rewardType = trim($_POST['reward_type'] ?? '');
            $desc = trim($_POST['description'] ?? '');
            $costPoints = (int) ($_POST['cost_points'] ?? 0);
            $stockQty = max(0, (int) ($_POST['stock_qty'] ?? 0));
            $minLevelId = (int) ($_POST['min_level_id'] ?? 1);
            $imagePath = null;

            if (isset($_FILES['reward_image']) && $_FILES['reward_image']['error'] === UPLOAD_ERR_OK) {
                $ext = mb_strtolower(pathinfo($_FILES['reward_image']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png'], true) && (int) $_FILES['reward_image']['size'] <= 5 * 1024 * 1024) {
                    $uploadDir = __DIR__ . '/../uploads/rewards/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0775, true);
                    }
                    $fileName = sprintf('reward_%s.%s', bin2hex(random_bytes(6)), $ext);
                    if (move_uploaded_file($_FILES['reward_image']['tmp_name'], $uploadDir . $fileName)) {
                        $imagePath = 'uploads/rewards/' . $fileName;
                    }
                }
            }

            if ($title !== '' && $rewardType !== '' && $costPoints > 0) {
                $stmt = $pdo->prepare(
                    "INSERT INTO rewards (title, reward_type, description, cost_points, stock_qty, image_path, min_level_id, is_available)
                     VALUES (:title, :rtype, :descr, :cost, :stock, :img, :lvl, 1)"
                );
                $stmt->execute([
                    ':title' => $title,
                    ':rtype' => $rewardType,
                    ':descr' => $desc,
                    ':cost' => $costPoints,
                    ':stock' => $stockQty,
                    ':img' => $imagePath,
                    ':lvl' => $minLevelId,
                ]);

                // Создаем новую новость о добавлении новой награды
                $authorId = (int)$_SESSION['user']['user_id'];
                $newsStmt = $pdo->prepare(
                    "INSERT INTO news (author_id, title, summary, content, image_path, published_at)
                    VALUES (:author_id, :title, :summary, :content, :image_path, NOW())"
                );
                $newsStmt->execute([
                    ':author_id'  => $authorId,
                    ':title'      => 'Новое поощрение на витрине: ' . $title,
                    ':summary'    => 'В каталоге поощрений появилась новая позиция «' . $title . '» стоимостью ' . $costPoints . ' баллов.',
                    ':content'    => ($desc !== '' ? $desc . "\n\n" : '')
                                . 'Категория: ' . $rewardType . '. '
                                . 'Стоимость обмена: ' . $costPoints . ' баллов. Доступно на складе: ' . $stockQty . ' шт.',
                    ':image_path' => $imagePath,
                ]);

            } else {
            }
            redirect('admin_dashboard/catalog_manage.php?tab=rewards');
        }

        // Массовые действия с мероприятиями
         if ($formType === 'bulk_activities' && !empty($_POST['bulk_act'])) {
            $selectedIds = array_map('intval', $_POST['activity_ids'] ?? []);
            $selectedIds = array_filter($selectedIds, fn(int $id): bool => $id > 0);
            $selectedIds = array_values($selectedIds);

            if (empty($selectedIds)) {
                redirect('admin_dashboard/catalog_manage.php?tab=activities');
            }

            $placeholders = implode(',', array_fill(0, count($selectedIds), '?'));
            $newState = ($_POST['bulk_act'] === 'activate') ? 1 : 0;

            $stmt = $pdo->prepare("UPDATE activities SET is_active = $newState WHERE activity_id IN ($placeholders)");
            $stmt->execute($selectedIds);

            redirect('admin_dashboard/catalog_manage.php?tab=activities');
        }

        // Массовые действия с наградами
        if ($formType === 'bulk_rewards' && !empty($_POST['bulk_rew'])) {
            $selectedIds = array_map('intval', $_POST['reward_ids'] ?? []);
            $selectedIds = array_filter($selectedIds, fn(int $id): bool => $id > 0);
            $selectedIds = array_values($selectedIds);

            if (empty($selectedIds)) {
                redirect('admin_dashboard/catalog_manage.php?tab=rewards');
            }

            $placeholders = implode(',', array_fill(0, count($selectedIds), '?'));
            $newState = ($_POST['bulk_rew'] === 'publish') ? 1 : 0;

            $stmt = $pdo->prepare("UPDATE rewards SET is_available = $newState WHERE reward_id IN ($placeholders)");
            $stmt->execute($selectedIds);

            redirect('admin_dashboard/catalog_manage.php?tab=rewards');
        }

        // Корректировка остатка конкретной награды
        if (!empty($_POST['update_stock_id'])) {
            $rid = (int)$_POST['update_stock_id'];
            $qty = max(0, (int)($_POST['stock_values'][$rid] ?? 0));

            $pdo->prepare("UPDATE rewards SET stock_qty = :qty WHERE reward_id = :rid")
                ->execute([':qty' => $qty, ':rid' => $rid]);

            redirect('admin_dashboard/catalog_manage.php?tab=rewards');
        }

    } catch (PDOException $e) {
        error_log('Ошибка управления каталогом: ' . $e->getMessage());
        redirect('admin_dashboard/catalog_manage.php?tab=' . $activeTab);
    }
}

$categories = $pdo->query("SELECT category_id, category_name FROM activity_categories ORDER BY category_id ASC")->fetchAll();
$levels = $pdo->query("SELECT level_id, level_name FROM loyalty_levels ORDER BY sort_order ASC")->fetchAll();

$activities = $pdo->query(
    "SELECT a.activity_id, a.title, a.points_reward, a.event_date, a.organizer_unit, a.is_active, c.category_name
     FROM activities a
     JOIN activity_categories c ON a.category_id = c.category_id
     ORDER BY a.event_date DESC, a.activity_id DESC"
)->fetchAll();

$rewards = $pdo->query(
    "SELECT r.reward_id, r.title, r.reward_type, r.cost_points, r.stock_qty, r.is_available, l.level_name
     FROM rewards r
     JOIN loyalty_levels l ON r.min_level_id = l.level_id
     ORDER BY r.reward_id DESC"
)->fetchAll();

?>


<!DOCTYPE html>
<html lang="ru">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Управление каталогом мероприятий и наград</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <?php include __DIR__ . '/../header.php'; ?>
    <?php include __DIR__ . '/admin_menu.php'; ?>

    <main class="main-content">
        <div class="container">

            <section class="card mb-3">
                <h1 class="page-title">Управление каталогом мероприятий и наград</h1>
                <p class="muted-text">
                    Добавляйте новые мероприятия для начисления баллов, пополняйте витрину наград и управляйте их
                    доступностью.
                </p>
                <div class="mt-2" style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <a href="catalog_manage.php?tab=activities"
                        class="btn btn-sm <?= $activeTab === 'activities' ? 'btn-primary' : 'btn-outline' ?>">
                        Мероприятия и активности
                    </a>
                    <a href="catalog_manage.php?tab=rewards"
                        class="btn btn-sm <?= $activeTab === 'rewards' ? 'btn-primary' : 'btn-outline' ?>">
                        Витрина наград
                    </a>
                </div>
            </section>
            <?php if ($activeTab === 'activities'): ?>
                <!-- Блок 1: Мероприятия -->
                <section class="card mb-3">
                    <details class="mb-3" style="border-bottom: 1px solid var(--border-color); padding-bottom: 14px;">
                        <summary class="btn btn-primary btn-sm" style="cursor: pointer; list-style: none;">
                            + Добавить новое мероприятие
                        </summary>

                        <form method="post" action="catalog_manage.php?tab=activities" class="mt-2">
                            <input type="hidden" name="form_type" value="add_activity">

                            <div class="form-group">
                                <label class="form-label">Категория активности *</label>
                                <select name="category_id" class="form-control" required>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?= (int) $category['category_id'] ?>">
                                            <?= htmlspecialchars($category['category_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Название *</label>
                                <input type="text" name="title" class="form-control" placeholder="" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Описание</label>
                                <textarea name="description" rows="2" class="form-control"
                                    placeholder="Условия участия и получения баллов..."></textarea>
                            </div>

                            <div class="grid-3 mb-2">
                                <div>
                                    <label class="form-label">Номинал баллов *</label>
                                    <input type="number" name="points_reward" class="form-control" min="10" step="10"
                                        value="150" required>
                                </div>
                                <div>
                                    <label class="form-label">Дата проведения *</label>
                                    <input type="date" name="event_date" class="form-control" required>
                                </div>
                                <div>
                                    <label class="form-label">Подразделение / организатор</label>
                                    <input type="text" name="organizer_unit" class="form-control" placeholder=" ">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Дедлайн подачи заявки</label>
                                <input type="date" name="deadline_date" class="form-control">
                            </div>

                            <button type="submit" class="btn btn-primary">Сохранить мероприятие</button>
                        </form>
                    </details>

                    <form method="post" action="catalog_manage.php?tab=activities">
                        <input type="hidden" name="form_type" value="bulk_activities">
                        <div class="section-header">
                            <h2 class="item-title" style="margin-bottom: 0;">Список мероприятий</h2>
                            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                <button type="submit" name="bulk_act" value="activate"
                                    class="btn btn-sm btn-primary">Активировать выбранные</button>
                                <button type="submit" name="bulk_act" value="hide" class="btn btn-sm btn-outline">Скрыть
                                    выбранные</button>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th style="width: 34px;"><input type="checkbox" id="selectAllActivities">
                                        </th>
                                        <th>Мероприятие</th>
                                        <th>Категория</th>
                                        <th>Дата</th>
                                        <th>Баллы</th>
                                        <th>Статус</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($activities as $activity): ?>
                                        <tr>
                                            <td><input type="checkbox" name="activity_ids[]"
                                                    value="<?= (int) $activity['activity_id'] ?>" class="act-cb"></td>
                                            <td>
                                                <strong><?= htmlspecialchars($activity['title']) ?></strong><br>
                                                <span
                                                    class="muted-text"><?= htmlspecialchars($activity['organizer_unit'] ?? '') ?></span>
                                            </td>
                                            <td><?= htmlspecialchars($activity['category_name']) ?></td>
                                            <td><?= htmlspecialchars(formatDate($activity['event_date'])) ?></td>
                                            <td><?= (int) $activity['points_reward'] ?></td>
                                            <td>
                                                <span
                                                    class="<?= (int) $activity['is_active'] === 1 ? 'success-text-bold' : 'danger-text-bold' ?>">
                                                    <?= (int) $activity['is_active'] === 1 ? 'Активно' : 'Скрыто' ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </form>
                </section>
            <?php else: ?>

                <!-- Блок 2: Витрина наград -->
                <section class="card">
                    <details class="mb-3" style="border-bottom: 1px solid var(--border-color); padding-bottom: 14px;">
                        <summary class="btn btn-primary btn-sm" style="cursor: pointer; list-style: none;">
                            Добавить новую награду
                        </summary>

                        <form method="post" action="catalog_manage.php?tab=rewards" enctype="multipart/form-data"
                            class="mt-2">
                            <input type="hidden" name="form_type" value="add_reward">

                            <div class="form-group">
                                <label class="form-label">Название награды *</label>
                                <input type="text" name="title" class="form-control"
                                    placeholder="Например: Фирменный рюкзак МУИВ" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Описание</label>
                                <textarea name="description" rows="2" class="form-control"
                                    placeholder="Характеристики и порядок выдачи..."></textarea>
                            </div>

                            <div class="grid-3 mb-2">
                                <div>
                                    <label class="form-label">Категория награды *</label>
                                    <input type="text" name="reward_type" class="form-control" value="Мерч университета"
                                        required>
                                </div>
                                <div>
                                    <label class="form-label">Стоимость (баллов) *</label>
                                    <input type="number" name="cost_points" class="form-control" min="10" step="10"
                                        value="200" required>
                                </div>
                                <div>
                                    <label class="form-label">Количество на складе *</label>
                                    <input type="number" name="stock_qty" class="form-control" min="0" value="10" required>
                                </div>

                            </div>

                            <div class="form-group">
                                <label class="form-label">Минимальный уровень участника</label>
                                <select name="min_level_id" class="form-control">
                                    <?php foreach ($levels as $lvl): ?>
                                        <option value="<?= (int) $lvl['level_id'] ?>"><?= htmlspecialchars($lvl['level_name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Изображение награды (JPG, PNG до 5 МБ)</label>
                                <input type="file" name="reward_image" class="form-control" accept=".jpg,.jpeg,.png">
                            </div>

                            <button type="submit" class="btn btn-primary">Добавить на витрину</button>
                        </form>
                    </details>

                    <form method="post" action="catalog_manage.php?tab=rewards">
                        <input type="hidden" name="form_type" value="bulk_rewards">
                        <div class="section-header">
                            <h2 class="item-title" style="margin-bottom: 0;">Позиции витрины наград
                            </h2>
                            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                <button type="submit" name="bulk_rew" value="publish"
                                    class="btn btn-sm btn-primary">Опубликовать выбранные</button>
                                <button type="submit" name="bulk_rew" value="unpublish" class="btn btn-sm btn-outline">Снять
                                    с витрины</button>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th style="width: 34px;"><input type="checkbox" id="selectAllRewards"
                                                title="Выбрать все"></th>
                                        <th>Награда</th>
                                        <th>Мин. статус</th>
                                        <th>Цена</th>
                                        <th>Остаток (шт.)</th>
                                        <th>Витрина</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($rewards as $reward): ?>
                                        <tr>
                                            <td><input type="checkbox" name="reward_ids[]" value="<?= (int) $reward['reward_id'] ?>" class="rew-cb"></td>
                                            <td>
                                                <a href="../reward_detail.php?id=<?= (int)$reward['reward_id'] ?>" target="_blank" style="font-weight: 600;">
                                                    <?= htmlspecialchars($reward['title']) ?> 
                                                </a><br>
                                                <span class="muted-text"><?= htmlspecialchars($reward['reward_type']) ?></span>
                                            </td>
                                            <td><?= htmlspecialchars($reward['level_name']) ?></td>
                                            <td><?= (int) $reward['cost_points'] ?></td>
                                            <td>
                                                <div style="display: flex; gap: 6px; align-items: center;">
                                                    <input type="number" name="stock_values[<?= (int) $reward['reward_id'] ?>]"
                                                        value="<?= (int) $reward['stock_qty'] ?>" min="0" class="form-control"
                                                        style="width: 75px; padding: 4px 6px;">
                                                    <button type="submit" name="update_stock_id"
                                                        value="<?= (int) $reward['reward_id'] ?>" class="btn btn-sm btn-outline">
                                                        Ок
                                                    </button>
                                                </div>
                                            </td>
                                            <td>
                                                <span
                                                    class="<?= (int) $reward['is_available'] === 1 ? 'success-text-bold' : 'danger-text-bold' ?>">
                                                    <?= (int) $reward['is_available'] === 1 ? 'Опубликовано' : 'Скрыто' ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </form>
                </section>
            <?php endif; ?>

        </div>
    </main>

    <?php include __DIR__ . '/../footer.php'; ?>

</body>

</html>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const selectAllActivities = document.getElementById('selectAllActivities');
        if (selectAllActivities) {
            selectAllActivities.addEventListener('change', function () {
                document.querySelectorAll('.act-cb').forEach(function (cb) {
                    cb.checked = selectAllActivities.checked;
                });
            });
        }

        const selectAllRewards = document.getElementById('selectAllRewards');
        if (selectAllRewards) {
            selectAllRewards.addEventListener('change', function () {
                document.querySelectorAll('.rew-cb').forEach(function (cb) {
                    cb.checked = selectAllRewards.checked;
                });
            });
        }
    });
</script>