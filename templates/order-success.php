<?php require __DIR__ . '/_header.php'; ?>
<div class="order-box">
    <h1>Заказ №<?= (int) $order['id'] ?> оформлен</h1>
    <p class="text-muted mb-16">Сумма: <?= number_format((float) $order['total'], 2, '.', ' ') ?> ₽</p>
    <p class="text-muted mb-16">
        Доставка: <?= $order['delivery_method'] === 'courier' ? 'курьер' : 'самовывоз' ?>,
        оплата: <?= $order['payment_method'] === 'card' ? 'картой' : 'наличными' ?>
    </p>

    <h2>Состав заказа</h2>
    <div class="table-wrap">
        <table>
        <thead><tr><th>Товар</th><th>Цена</th><th>Кол-во</th><th>Сумма</th></tr></thead>
        <tbody>
        <?php foreach ($items as $it): ?>
            <tr>
                <td><?= htmlspecialchars($it['name']) ?></td>
                <td><?= number_format((float) $it['price'], 2, '.', ' ') ?> ₽</td>
                <td><?= (int) $it['quantity'] ?></td>
                <td><?= number_format((float) $it['price'] * (int) $it['quantity'], 2, '.', ' ') ?> ₽</td>
            </tr>
        <?php endforeach; ?>
        </tbody></table>
    </div>

    <p class="mt-24"><a href="<?= url('index.php') ?>" class="btn btn-primary">На главную</a></p>
</div>
<?php require __DIR__ . '/_footer.php'; ?>