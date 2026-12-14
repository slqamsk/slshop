<?php require __DIR__ . '/_header.php'; ?>
<a href="<?= url('catalog.php') ?>" class="back-link">← В каталог</a>

<div class="product-detail">
    <div class="product-info">
        <h1><?= htmlspecialchars($product['name']) ?></h1>
        <div class="product-description"><?= nl2br(htmlspecialchars($product['description'])) ?></div>
    </div>
    <div>
        <div class="product-price-block">
            <span class="price"><?= number_format((float) $product['price'], 2, '.', ' ') ?> ₽</span>
        </div>

        <?php if (is_employee()): ?>
            <p class="text-muted mb-16">Остаток на складе: <strong><?= (int) $product['stock'] ?></strong></p>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ((int) $product['stock'] > 0): ?>
        <form method="post" class="product-actions-box">
            <div class="form-group" style="margin-bottom:0">
                <label for="quantity">Количество</label>
                <input type="number" id="quantity" name="quantity" value="1" min="1"
                       <?= is_employee() ? 'max="' . (int) $product['stock'] . '"' : '' ?>
                       class="quantity-input">
            </div>
            <button type="submit" class="btn btn-primary">В корзину</button>
        </form>
        <?php else: ?>
            <div class="product-actions-box">
                <p class="text-muted" style="margin:0">Нет в наличии</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php require __DIR__ . '/_footer.php'; ?>