<?php require __DIR__ . '/_header.php'; ?>
<h1>Оформление заказа</h1>

<?php if ($errors): ?>
    <ul class="errors">
    <?php foreach ($errors as $m): ?><li><?= htmlspecialchars($m) ?></li><?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" class="form" style="max-width:560px">
    <div class="form-group">
        <label>Имя</label>
        <input type="text" name="customer_name" value="<?= htmlspecialchars($old['customer_name']) ?>" required class="form-control">
    </div>
    <div class="form-group">
        <label>Телефон</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($old['phone']) ?>" required class="form-control">
    </div>
    <div class="form-group">
        <label>Адрес</label>
        <input type="text" name="address" value="<?= htmlspecialchars($old['address']) ?>" required class="form-control">
    </div>

    <fieldset>
        <legend>Доставка</legend>
        <label><input type="radio" name="delivery" value="courier" <?= $old['delivery'] === 'courier' ? 'checked' : '' ?>> Курьер</label>
        <label><input type="radio" name="delivery" value="pickup"  <?= $old['delivery'] === 'pickup'  ? 'checked' : '' ?>> Самовывоз</label>
    </fieldset>

    <fieldset>
        <legend>Оплата</legend>
        <label><input type="radio" name="payment" value="card" <?= $old['payment'] === 'card' ? 'checked' : '' ?>> Картой</label>
        <label><input type="radio" name="payment" value="cash" <?= $old['payment'] === 'cash' ? 'checked' : '' ?>> Наличными</label>
    </fieldset>

    <div class="cart-total" style="margin-top:16px">
        <span>Итого:</span>
        <strong><?= number_format((float) $total, 2, '.', ' ') ?> ₽</strong>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Подтвердить заказ</button>
        <a href="<?= url('cart.php') ?>" class="btn btn-ghost">← В корзину</a>
    </div>
</form>
<?php require __DIR__ . '/_footer.php'; ?>