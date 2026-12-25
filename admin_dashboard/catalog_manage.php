<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../auth.php';

requireRole(['admin', 'manager']);

$activeTab = ($_GET['tab'] ?? 'activities') === 'rewards' ? 'rewards' : 'activities';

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
                    Добавляйте новые мероприятия для начисления баллов, пополняйте витрину поощрений и управляйте их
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
                            Добавить новое мероприятие
                        </summary>

                        <form method="post" action=" " class="mt-2">
                            <input type="hidden" name="form_type" value="add_activity">

                            <div class="form-group">
                                <label class="form-label">Категория активности *</label>
                                <select name="category_id" class="form-control" required>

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

                    <form method="post" action=" ">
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

                                </tbody>
                            </table>
                        </div>
                    </form>
                </section>
            <?php else: ?>
                <!-- Блок 2: Витрина поощрений -->
                <section class="card">
                    <details class="mb-3" style="border-bottom: 1px solid var(--border-color); padding-bottom: 14px;">
                        <summary class="btn btn-primary btn-sm" style="cursor: pointer; list-style: none;">
                            Добавить новую награду
                        </summary>

                        <form method="post" action=" " enctype="multipart/form-data"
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

                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Изображение награды (JPG, PNG до 5 МБ)</label>
                                <input type="file" name="reward_image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                            </div>

                            <button type="submit" class="btn btn-primary">Добавить на витрину</button>
                        </form>
                    </details>

                    <form method="post" action=" ">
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
                                        <th style="width: 34px;"><input type="checkbox" id="selectAllRewards" title="Выбрать все"></th>
                                        <th>Поощрение</th>
                                        <th>Мин. статус</th>
                                        <th>Цена</th>
                                        <th>Остаток (шт.)</th>
                                        <th>Витрина</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                    </form>
                </section>
            <?php endif; ?>
            
        </div>
    </main>

</body>

</html>