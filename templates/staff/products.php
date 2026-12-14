<?php require __DIR__ . '/../_header.php'; ?>
<h1>Товары</h1>
<p class="mb-16">
    <a href="<?= url('staff/product-form.php') ?>" class="btn btn-primary btn-sm">+ Создать товар</a>
    <a href="<?= url('staff/stock.php') ?>" class="btn btn-secondary btn-sm">Быстрая правка остатков</a>
</p>
<div class="table-wrap">
    <table>
    <thead><tr><th>ID</th><th>Название</th><th>Цена</th><th>Остаток</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($products as $p): ?>
        <tr>
            <td><?= (int) $p['id'] ?></td>
            <td><?= htmlspecialchars($p['name']) ?></td>
            <td><?= number_format((float) $p['price'], 2, '.', ' ') ?> ₽</td>
            <td><?= (int) $p['stock'] ?></td>
            <td><a href="<?= url('staff/product-form.php?id=' . (int) $p['id']) ?>" class="btn btn-ghost btn-sm">Редактировать</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody></table>
</div>
<?php require __DIR__ . '/../_footer.php'; ?>