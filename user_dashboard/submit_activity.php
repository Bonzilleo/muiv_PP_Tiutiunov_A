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
                <p class="text-muted-block mb-2">
                    Выберите мероприятие, в котором вы приняли участие, и загрузите подтверждающий документ
                    (скан грамоты, сертификата или фотоотчёт в формате PDF, JPG, PNG, DOCX размером до 50 МБ).
                </p>

                <form method="post" action=" " enctype="multipart/form-data" novalidate>
                    <div class="form-group">
                        <label for="activity_id" class="form-label">Мероприятие / активность <span
                                style="color: var(--danger);">*</span></label>
                        <select id="activity_id" name="activity_id" class="form-control" required>
                            <option value="">— Выберите мероприятие из списка —</option>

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
                            placeholder="Укажите роль в мероприятии, занятое место или номер секции..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        Отправить заявку на проверку
                    </button>
                </form>
            </section>

            <section class="card">
                <h2 class="card-title">Мои заявки на подтверждение активности</h2>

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
                                <th>Комментарий модератора</th>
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