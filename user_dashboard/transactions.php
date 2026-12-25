<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../auth.php';

$userId = (int) $_SESSION['user']['user_id'];

$walletStmt = $pdo->prepare(
    "SELECT wallet_id, account_number, current_balance, total_earned, total_spent
     FROM user_wallets
     WHERE user_id = :uid
     LIMIT 1"
);
$walletStmt->execute([':uid' => $userId]);
$wallet = $walletStmt->fetch();

$filterType = $_GET['type'] ?? '';
$dateFrom = trim($_GET['date_from'] ?? '');
$dateTo = trim($_GET['date_to'] ?? '');

$transactions = [];

if ($wallet) {
    $sql = "SELECT t.transaction_id, t.operation_type, t.amount, t.balance_after,
                   t.reason, t.reference_code, t.created_at,
                   m.full_name AS manager_name
            FROM transactions t
            LEFT JOIN users m ON t.manager_id = m.user_id
            WHERE t.wallet_id = :wid";
    $params = [':wid' => (int) $wallet['wallet_id']];

    if (in_array($filterType, ['accrual', 'deduction'], true)) {
        $sql .= " AND t.operation_type = :op_type";
        $params[':op_type'] = $filterType;
    }

    if ($dateFrom !== '') {
        $sql .= " AND DATE(t.created_at) >= :date_from";
        $params[':date_from'] = $dateFrom;
    }

    if ($dateTo !== '') {
        $sql .= " AND DATE(t.created_at) <= :date_to";
        $params[':date_to'] = $dateTo;
    }

    $sql .= " ORDER BY t.created_at DESC, t.transaction_id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $transactions = $stmt->fetchAll();
}

?>

<!DOCTYPE html>
<html lang="ru">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Журнал транзакций</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

    <?php include __DIR__ . '/../header.php'; ?>
    <?php include __DIR__ . '/user_menu.php'; ?>

    <main class="main-content">
        <div class="container">
            <section class="card mb-3">
                <div class="section-header">
                    <div>
                        <h1 class="page-title">История начислений и списаний баллов</h1>
                        <p class="muted-text">
                            Бонусный счёт № <strong><?= htmlspecialchars($wallet['account_number'] ?? '—') ?></strong>.
                            Здесь отображаются все начисления за активность и списания при обмене на поощрения.
                        </p>
                    </div>
                    <a href=" " class="btn btn-outline">
                        Выгрузить выписку (.xlsx)
                    </a>
                </div>

                <form method="get" action="transactions.php"
                    style="display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end;" class="mt-2">
                    <div style="min-width: 180px;">
                        <label for="type" class="form-label">Тип операции</label>
                        <select name="type" id="type" class="form-control">
                            <option value="">Все операции</option>
                            <option value="accrual" <?= $filterType === 'increase' ? 'selected' : '' ?>>Только начисления
                                (+)</option>
                            <option value="deduction" <?= $filterType === 'deduction' ? 'selected' : '' ?>>Только списания
                                (-)</option>
                        </select>
                    </div>

                    <div style="min-width: 160px;">
                        <label for="date_from" class="form-label">Период с</label>
                        <input type="date" name="date_from" id="date_from" class="form-control"
                            value="<?= htmlspecialchars($dateFrom) ?>">
                    </div>

                    <div style="min-width: 160px;">
                        <label for="date_to" class="form-label">Период по</label>
                        <input type="date" name="date_to" id="date_to" class="form-control"
                            value="<?= htmlspecialchars($dateTo) ?>">
                    </div>

                    <div style="display: flex; gap: 8px;">
                        <button type="submit" class="btn btn-primary">Показать</button>
                        <?php if ($filterType !== '' || $dateFrom !== '' || $dateTo !== ''): ?>
                            <a href="transactions.php" class="btn btn-outline">Сбросить</a>
                        <?php endif; ?>
                    </div>
                </form>
            </section>
            <?php if ($wallet): ?>
                <section class="grid-3 mb-3">
                    <div class="card">
                        <div class="muted-text">Текущий баланс</div>
                        <div class="page-title mt-1">
                            <?= (int) $wallet['current_balance'] ?> баллов
                        </div>
                    </div>
                    <div class="card">
                        <div class="muted-text">Всего начислено</div>
                        <div class="page-title mt-1">
                            <?= (int) $wallet['total_earned'] ?> баллов
                        </div>
                    </div>
                    <div class="card">
                        <div class="muted-text">Всего списано</div>
                        <div class="page-title mt-1">
                            <?= (int) $wallet['total_spent'] ?> баллов
                        </div>
                    </div>
                </section>
            <?php endif; ?>

            <section class="card">
                <h2 class="card-title">Журнал операций</h2>

                <?php if (!empty($transactions)): ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Дата и время</th>
                                    <th>Тип</th>
                                    <th>Основание операции</th>
                                    <th>Документ</th>
                                    <th>Сумма</th>
                                    <th>Остаток после</th>
                                    <th>Ответственный</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($transactions as $tran): ?>
                                    <?php $isIncrease = ($tran['operation_type'] === 'increase'); ?>
                                    <tr>
                                        <td>
                                            <?= htmlspecialchars(formatDate($tran['created_at'], true)) ?>
                                        </td>
                                        <td>
                                            <span class="role-tag">
                                                <?= $isIncrease ? 'Начисление' : 'Списание' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($tran['reason']) ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($tran['reference_code'] ?? '—') ?>
                                        </td>
                                        <td class="<?= $isIncrease ? 'success-text-bold' : 'danger-text-bold' ?>">
                                            <?= $isIncrease ? '+' : '-' ?>
                                            <?= (int) $tran['amount'] ?>
                                        </td>
                                        <td><strong>
                                                <?= (int) $tran['balance_after'] ?>
                                            </strong></td>
                                        <td class="muted-text">
                                            <?= htmlspecialchars($tran['manager_name'] ?? 'Система') ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="muted-text">
                        По выбранным условиям операций не найдено.
                    </p>
                <?php endif; ?>

            </section>
        </div>
    </main>

    <?php include __DIR__ . '/../footer.php'; ?>

</body>

</html>