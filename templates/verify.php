<?php require __DIR__ . '/_header.php'; ?>
<div class="auth-form">
    <h1>Подтверждение email</h1>
    <p class="text-muted text-center mb-16">
        Код подтверждения создан для <strong><?= htmlspecialchars($email) ?></strong>.
    </p>
    <p class="text-muted text-center mb-16">
        На тестовом стенде код можно увидеть на
        <a href="<?= url('test-codes.php') ?>">служебной странице кодов</a>.
    </p>

    <?php if ($errors): ?>
        <ul class="errors">
        <?php foreach ($errors as $msg): ?><li><?= htmlspecialchars($msg) ?></li><?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" class="form">
        <div class="form-group">
            <label>Код</label>
            <input type="text" name="code" required autofocus autocomplete="one-time-code" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%">Подтвердить</button>
    </form>
</div>
<?php require __DIR__ . '/_footer.php'; ?>