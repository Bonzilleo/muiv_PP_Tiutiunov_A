<?php

require_once 'db.php';

$levels = [];

try {
    $stmt = $pdo->query(
        "SELECT level_id, level_name, min_points, accrual_multiplier, badge_color, privileges_text, sort_order
         FROM loyalty_levels
         ORDER BY sort_order ASC, min_points ASC"
    );
    $levels = $stmt->fetchAll();
} catch (PDOException $e) {
    $levels = [];
}

?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Уровни лояльности</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php include 'header.php' ?>;

    <main class="main-content">
        <div class="container">

            <section class="card" style="margin-bottom: 24px;">
                <h1 style="font-size: 1.65rem; color: var(--primary-dark); margin-bottom: 10px;">
                    Уровни и привилегии программы лояльности
                </h1>
                <p style="color: var(--text-muted); max-width: 840px;">
                    Ваш статус в программе лояльности МУИВ определяется суммой всех накопленных баллов за время
                    обучения.
                    Чем выше уровень, тем больше коэффициент при начислении последующих баллов за
                    и тем шире список доступных наград.
                </p>
            </section>

            <?php if (!empty($levels)): ?>
                <section class="grid-3" style="margin-bottom: 28px;">
                    <?php foreach ($levels as $level): ?>
                        <div class="card" style="border-top: 4px solid <?= htmlspecialchars($level['badge_color']) ?>;">
                            <div
                                style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; gap: 10px;">
                                <h2 style="font-size: 1.25rem; color: var(--primary-dark);">
                                    <?= htmlspecialchars($level['level_name']) ?>
                                </h2>
                                <span
                                    style="background: <?= htmlspecialchars($level['badge_color']) ?>; color: #fff; font-size: 0.85rem; font-weight: 600; padding: 4px 10px; border-radius: 20px;">
                                    Коэффициент &times;
                                    <?= number_format((float) $level['accrual_multiplier'], 2, '.', '') ?>
                                </span>
                            </div>

                            <div
                                style="font-size: 0.95rem; margin-bottom: 12px; padding: 8px 12px; background: #f8fafc; border-radius: var(--radius);">
                                Как получить: <strong>накопить 
                                    <?= (int) $level['min_points'] ?> баллов
                                </strong>
                            </div>

                            <p style="font-size: 0.93rem; color: var(--text-main);">
                                <?= nl2br(htmlspecialchars($level['privileges_text'] ?? 'Стандартные условия участия в программе лояльности.')) ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </section>

                <section class="card" style="margin-bottom: 24px;">
                    <h2 style="font-size: 1.2rem; color: var(--primary-dark); margin-bottom: 14px;">
                        Сравнительная таблица статусов
                    </h2>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Уровень</th>
                                    <th>Порог баллов</th>
                                    <th>Множитель начисления</th>
                                    <th>Ключевые привилегии</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($levels as $level): ?>
                                    <tr>
                                        <td>
                                            <strong>
                                                <?= htmlspecialchars($level['level_name']) ?>
                                            </strong>
                                        </td>
                                        <td>
                                            <?= (int) $level['min_points'] ?> баллов
                                        </td>
                                        <td>&times;
                                            <?= number_format((float) $level['accrual_multiplier'], 2, '.', '') ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($level['privileges_text'] ?? '—') ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            <?php else: ?>
                <section class="card" style="margin-bottom: 24px;">
                    <p style="color: var(--text-muted);">
                        Информация об уровнях лояльности ещё наполняется.
                    </p>
                </section>
            <?php endif; ?>

            <section class="card">
                <h3 style="font-size: 1.1rem; color: var(--primary-dark); margin-bottom: 8px;">
                    Как рассчитывается бонус с учётом уровня?
                </h3>
                <p style="font-size: 0.93rem; color: var(--text-muted);">
                    При подтверждении заявки менеджером базовый номинал мероприятия умножается на коэффициент вашего
                    текущего уровня с округлением до целого числа в большую сторону. Повышение уровня происходит
                    автоматически при
                    достижении необходимого объёма накопленных баллов. Ваш уровень сохраняется после обмена баллов на
                    награды.
                </p>
            </section>

        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>

</html>