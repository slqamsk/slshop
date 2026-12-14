<?php
$u = current_user();
$cartCount = 0;
if ($u) {
    try { $cartCount = App\Container::get()->cartService()->countItems((int) $u['id']); }
    catch (Throwable $e) {}
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'Магазин') ?></title>
    <link rel="stylesheet" href="<?= url('css/style.css') ?>">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a href="<?= url('index.php') ?>" class="logo">Магазин</a>
        <nav class="nav">
            <a href="<?= url('catalog.php') ?>">Каталог</a>
            <a href="<?= url('cart.php') ?>">Корзина<?php if ($cartCount > 0): ?> <span class="badge"><?= $cartCount ?></span><?php endif; ?></a>
            <?php if ($u): ?>
                <?php if ($u['role'] === 'employee'): ?>
                    <a href="<?= url('staff/products.php') ?>">Товары</a>
                <?php endif; ?>
                <span class="user-greeting"><?= htmlspecialchars($u['name']) ?></span>
                <a href="<?= url('logout.php') ?>" class="btn btn-ghost btn-sm">Выйти</a>
            <?php else: ?>
                <a href="<?= url('login.php') ?>">Войти</a>
                <a href="<?= url('register.php') ?>" class="btn btn-primary btn-sm">Регистрация</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">