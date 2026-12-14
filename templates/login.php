<?php require __DIR__ . '/_header.php'; ?>
<div class="auth-form">
    <h1>Вход</h1>

    <?php if ($m = flash_get('success')): ?>
        <div class="alert alert-success"><?= htmlspecialchars($m) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" class="form">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required class="form-control">
        </div>
        <div class="form-group">
            <label>Пароль</label>
            <input type="password" name="password" required class="form-control">
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%">Войти</button>
    </form>

    <p class="auth-footer-link">Нет аккаунта? <a href="<?= url('register.php') ?>">Зарегистрироваться</a></p>
</div>
<?php require __DIR__ . '/_footer.php'; ?>