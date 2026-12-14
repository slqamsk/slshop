<?php
declare(strict_types=1);
require __DIR__ . '/../bootstrap.php';
require_dev();
start_session();

use App\Service\MigrationService;

$messages = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $svc = new MigrationService(db(), __DIR__ . '/../migrations', __DIR__ . '/../seeds');
        $applied = $svc->applyPendingSeeds();
        $messages[] = $applied ? 'Применено: ' . implode(', ', $applied) : 'Сидов нет';
    } catch (Throwable $e) {
        $messages[] = 'ОШИБКА: ' . $e->getMessage();
    }
}

$pending = [];
try {
    $svc = new MigrationService(db(), __DIR__ . '/../migrations', __DIR__ . '/../seeds');
    $pending = $svc->pendingSeeds();
} catch (Throwable $e) {
    $messages[] = 'Состояние недоступно: ' . $e->getMessage();
}
?>
<!doctype html><html lang="ru"><head>
<meta charset="utf-8">
<title>Наполнение</title>
<link rel="stylesheet" href="<?= url('css/style.css') ?>">
</head><body>
<div class="container" style="padding-top:32px;padding-bottom:32px">
    <h1>Наполнение тестовыми данными</h1>
    <form method="post" class="mb-16">
        <button type="submit" class="btn btn-primary">Применить сиды</button>
    </form>

    <?php if ($messages): ?>
        <h2>Результат</h2>
        <ul class="errors" style="list-style:none">
            <?php foreach ($messages as $m): ?>
                <li><?= htmlspecialchars($m) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <h2>Статус</h2>
    <p>Ожидают: <strong><?= $pending ? implode(', ', $pending) : '—' ?></strong></p>
    <p class="mt-16">
        <a href="<?= url('admin.php') ?>" class="btn btn-ghost">Миграции</a>
        <a href="<?= url('index.php') ?>" class="btn btn-ghost">На главную</a>
    </p>
</div>
</body></html>