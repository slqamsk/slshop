<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';
require_dev();
start_session();

$rows = App\Container::get()->codeRepo()->recent(50);
?>
<!doctype html><html lang="ru"><head>
<meta charset="utf-8">
<title>Коды подтверждения</title>
<link rel="stylesheet" href="<?= url('css/style.css') ?>">
</head><body>
<div class="container" style="padding-top:32px;padding-bottom:32px">
    <h1>Отправленные коды</h1>
    <p class="mb-16"><a href="<?= url('index.php') ?>" class="btn btn-ghost btn-sm">← На главную</a></p>

    <div class="table-wrap">
        <table>
        <thead><tr>
            <th>Email</th><th>Код</th><th>Назначение</th>
            <th>Создан</th><th>Истекает</th><th>Использован</th>
        </tr></thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= htmlspecialchars($r['email']) ?></td>
                <td><code><?= htmlspecialchars($r['code']) ?></code></td>
                <td><?= htmlspecialchars($r['purpose']) ?></td>
                <td><?= htmlspecialchars($r['created_at']) ?></td>
                <td><?= htmlspecialchars($r['expires_at']) ?></td>
                <td><?= $r['used_at'] ? htmlspecialchars($r['used_at']) : '—' ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?>
            <tr><td colspan="6" class="text-muted text-center">Кодов пока нет</td></tr>
        <?php endif; ?>
        </tbody></table>
    </div>
</div>
</body></html>