<?php require __DIR__ . '/_header.php'; ?>
<h1>Каталог</h1>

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
                <a href="<?= url('product.php?id=' . (int) $p['id']) ?>" class="btn btn-secondary btn-sm">Подробнее</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php if ($pages > 1): ?>
<div class="pagination">
    <?php for ($i = 1; $i <= $pages; $i++): ?>
        <?php if ($i === $page): ?>
            <span class="current"><?= $i ?></span>
        <?php else: ?>
            <a href="<?= url('catalog.php?page=' . $i) ?>"><?= $i ?></a>
        <?php endif; ?>
    <?php endfor; ?>
</div>
<?php endif; ?>
<?php require __DIR__ . '/_footer.php'; ?>