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
                            Бонусный счёт №.
                            Здесь отображаются все начисления за активность и списания при обмене на поощрения.
                        </p>
                    </div>
                    <a href=" " class="btn btn-outline">
                        Выгрузить выписку (.xlsx)
                    </a>
                </div>

                <form method="get" action=" "
                    style="display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end;" class="mt-2">
                    <div style="min-width: 180px;">
                        <label for="type" class="form-label">Тип операции</label>
                        <select name="type" id="type" class="form-control">
                            <option value="">Все операции</option>

                        </select>
                    </div>

                    <div style="min-width: 160px;">
                        <label for="date_from" class="form-label">Период с</label>
                        <input type="date" name="date_from" id="date_from" class="form-control" value=" ">
                    </div>

                    <div style="min-width: 160px;">
                        <label for="date_to" class="form-label">Период по</label>
                        <input type="date" name="date_to" id="date_to" class="form-control" value=" ">
                    </div>

                    <div style="display: flex; gap: 8px;">
                        <button type="submit" class="btn btn-primary">Показать</button>
                    </div>
                </form>
            </section>

            <section class="grid-3 mb-3">
                <div class="card">
                    <div class="muted-text">Текущий баланс</div>
                    <div class="page-title mt-1">
                        N баллов
                    </div>
                </div>
                <div class="card">
                    <div class="muted-text">Всего начислено</div>
                    <div class="page-title mt-1">
                        N баллов
                    </div>
                </div>
                <div class="card">
                    <div class="muted-text">Всего списано</div>
                    <div class="page-title mt-1">
                        N баллов
                    </div>
                </div>
            </section>

            <section class="card">
                <h2 class="card-title">Журнал операций</h2>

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

                            </tbody>
                        </table>
                    </div>
            </section>
        </div>
    </main>

    <?php include __DIR__ . '/../footer.php'; ?>

</body>

</html>