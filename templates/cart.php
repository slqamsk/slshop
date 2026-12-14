<?php require __DIR__ . '/_header.php'; ?>
<h1>Корзина</h1>

<?php if ($m = flash_get('success')): ?>
    <div class="alert alert-success"><?= htmlspecialchars($m) ?></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<?php if (!$items): ?>
    <div class="empty-state">
        <p>Корзина пуста</p>
        <a href="<?= url('catalog.php') ?>" class="btn btn-primary">Перейти в каталог</a>
    </div>
<?php else: ?>
<form method="post">
    <input type="hidden" name="action" value="update">
    <div class="table-wrap">
        <table>
        <thead><tr><th>Товар</th><th>Цена</th><th>Кол-во</th><th>Сумма</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($items as $it): ?>
            <tr>
                <td><a href="<?= url('product.php?id=' . (int) $it['product_id']) ?>"><?= htmlspecialchars($it['name']) ?></a></td>
                <td><?= number_format((float) $it['price'], 2, '.', ' ') ?> ₽</td>
                <td>
                    <input type="number" name="quantity[<?= (int) $it['product_id'] ?>]"
                           value="<?= (int) $it['quantity'] ?>" min="0"
                           <?= is_employee() ? 'max="' . (int) $it['stock'] . '"' : '' ?>
                           class="quantity-input">
                </td>
                <td><?= number_format((float) $it['price'] * (int) $it['quantity'], 2, '.', ' ') ?> ₽</td>
                <td>
                    <button type="submit" form="remove-<?= (int) $it['product_id'] ?>" class="btn btn-danger btn-sm">Удалить</button>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        </table>
    </div>
    <p class="mt-16"><button type="submit" class="btn btn-secondary">Обновить</button></p>
</form>

<?php foreach ($items as $it): ?>
    <form method="post" id="remove-<?= (int) $it['product_id'] ?>">
        <input type="hidden" name="action" value="remove">
        <input type="hidden" name="product_id" value="<?= (int) $it['product_id'] ?>">
    </form>
<?php endforeach; ?>

<div class="cart-total">
    <span>Итого:</span>
    <strong><?= number_format((float) $total, 2, '.', ' ') ?> ₽</strong>
</div>
<p class="mt-16"><a href="<?= url('checkout.php') ?>" class="btn btn-primary">Оформить заказ</a></p>
<?php endif; ?>
<?php require __DIR__ . '/_footer.php'; ?>