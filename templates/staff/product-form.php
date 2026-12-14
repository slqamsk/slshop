<?php require __DIR__ . '/../_header.php'; ?>
<h1><?= $id > 0 ? 'Редактирование' : 'Создание' ?> товара</h1>

<?php if ($errors): ?>
    <ul class="errors">
    <?php foreach ($errors as $m): ?><li><?= htmlspecialchars($m) ?></li><?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" class="form" style="max-width:560px">
    <div class="form-group">
        <label>Название</label>
        <input type="text" name="name" value="<?= htmlspecialchars((string) $form['name']) ?>" required class="form-control">
    </div>
    <div class="form-group">
        <label>Описание</label>
        <textarea name="description" rows="4" class="form-control"><?= htmlspecialchars((string) $form['description']) ?></textarea>
    </div>
    <div class="form-group">
        <label>Цена</label>
        <input type="number" step="0.01" min="0" name="price" value="<?= htmlspecialchars((string) $form['price']) ?>" required class="form-control">
    </div>
    <div class="form-group">
        <label>Остаток</label>
        <input type="number" min="0" name="stock" value="<?= (int) $form['stock'] ?>" required class="form-control">
    </div>
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Сохранить</button>
        <a href="<?= url('staff/products.php') ?>" class="btn btn-ghost">Отмена</a>
    </div>
</form>
<?php require __DIR__ . '/../_footer.php'; ?>