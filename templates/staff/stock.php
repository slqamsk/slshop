<?php require __DIR__ . '/../_header.php'; ?>
<h1>Быстрая правка остатков</h1>

<?php if ($m = flash_get('success')): ?>
    <div class="alert alert-success"><?= htmlspecialchars($m) ?></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post">
    <div class="table-wrap">
        <table>
        <thead><tr><th>ID</th><th>Название</th><th>Остаток</th></tr></thead>
        <tbody>
        <?php foreach ($products as $p): ?>
            <tr>
                <td><?= (int) $p['id'] ?></td>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td><input type="number" min="0" name="stock[<?= (int) $p['id'] ?>]" value="<?= (int) $p['stock'] ?>" class="quantity-input"></td>
            </tr>
        <?php endforeach; ?>
        </tbody></table>
    </div>
    <p class="mt-16">
        <button type="submit" class="btn btn-primary">Сохранить остатки</button>
        <a href="<?= url('staff/products.php') ?>" class="btn btn-ghost">← К списку товаров</a>
    </p>
</form>
<?php require __DIR__ . '/../_footer.php'; ?>