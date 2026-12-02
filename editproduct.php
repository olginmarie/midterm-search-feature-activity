<?php
require_once __DIR__ . '/core/auth.php';
requireLogin();
require_once __DIR__ . '/core/dbConfig.php';
require_once __DIR__ . '/core/models.php';
$q = searchQueryValue($_GET['q'] ?? null);
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$product = $id ? findProduct($pdo, $id) : null;
if (!$product) {
    header('Location: index.php?q=' . rawurlencode($q) . '&error=error_missing');
    exit;
}
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Edit Product | Euxcos Lipstick Shop</title><link rel="stylesheet" href="styles.css"></head><body>
<?php require __DIR__ . '/core/header.php'; ?>
<main class="container narrow">
    <section class="page-heading"><p class="eyebrow">INVENTORY DETAILS</p><h1>Edit lipstick</h1><p class="subtitle">Update <?= e($product['product_name']) ?> in shade <?= e($product['shade']) ?>.</p></section>
    <section class="card"><form action="core/handleForms.php" method="post" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="action" value="product_update"><input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>"><input type="hidden" name="q" value="<?= e($q) ?>">
        <label>Product name<input name="product_name" maxlength="120" required value="<?= e($product['product_name']) ?>"></label>
        <label>Shade<input name="shade" maxlength="80" required value="<?= e($product['shade']) ?>"></label>
        <label>Finish<select name="finish"><?php foreach (['Matte', 'Satin', 'Gloss', 'Cream'] as $finish): ?><option <?= $product['finish'] === $finish ? 'selected' : '' ?>><?= e($finish) ?></option><?php endforeach; ?></select></label>
        <label>Price (₱)<input type="number" name="price" min="0" max="999999.99" step="0.01" required value="<?= e($product['price']) ?>"></label>
        <label>Stock quantity<input type="number" name="stock" min="0" max="1000000" required value="<?= (int) $product['stock'] ?>"></label>
        <label class="full-span">Description<textarea name="description" rows="3" maxlength="2000"><?= e($product['description']) ?></textarea></label>
        <div class="full-span button-row"><button class="button" type="submit">Save Changes</button><a class="button button-outline" href="index.php?q=<?= e(rawurlencode($q)) ?>">Cancel</a></div>
    </form></section>
</main></body></html>
