<?php require __DIR__ . '/_header.php'; ?>
<div class="auth-form">
    <h1>Регистрация</h1>

    <?php if ($errors): ?>
        <ul class="errors">
        <?php foreach ($errors as $msg): ?><li><?= htmlspecialchars($msg) ?></li><?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" class="form">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($old['email']) ?>" required class="form-control">
        </div>
        <div class="form-group">
            <label>Имя</label>
            <input type="text" name="name" value="<?= htmlspecialchars($old['name']) ?>" required class="form-control">
        </div>
        <div class="form-group">
            <label>Пароль</label>
            <input type="password" name="password" required minlength="6" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%">Зарегистрироваться</button>
    </form>

    <p class="auth-footer-link">Уже есть аккаунт? <a href="<?= url('login.php') ?>">Войти</a></p>
</div>
<?php require __DIR__ . '/_footer.php'; ?>