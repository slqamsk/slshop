<?php require __DIR__ . '/_header.php'; ?>
<div class="hero">
    <h1>Добро пожаловать в учебный магазин</h1>
    <p>Демонстрационное приложение для курса по автоматизированному тестированию</p>
</div>

<h2>Рекомендуемые товары</h2>
<?php if (!$products): ?>
    <div class="empty-state"><p>Товаров пока нет</p></div>
<?php else: ?>
<div class="products-grid">
    <?php foreach ($products as $p): ?>
        <div class="product-card">
            <h3><a href="<?= url('product.php?id=' . (int) $p['id']) ?>"><?= htmlspecialchars($p['name']) ?></a></h3>
            <div class="price"><?= number_format((float) $p['price'], 2, '.', ' ') ?> ₽</div>
            <?php if (is_employee()): ?>
                <div class="stock-info">Остаток: <?= (int) $p['stock'] ?></div>
            <?php endif; ?>
            <div class="actions">
                <a href="<?= url('product.php?id=' . (int) $p['id']) ?>" class="btn btn-primary btn-sm">Подробнее</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<p class="mt-24"><a href="<?= url('catalog.php') ?>" class="btn btn-secondary">Весь каталог →</a></p>
<?php require __DIR__ . '/_footer.php'; ?>