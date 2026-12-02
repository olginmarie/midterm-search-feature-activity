<?php
require_once __DIR__ . '/core/auth.php';
requireLogin();
require_once __DIR__ . '/core/dbConfig.php';
require_once __DIR__ . '/core/models.php';
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$product = $id ? findProduct($pdo, $id) : null;
if (!$product) {
    header('Location: index.php?error=error_missing');
    exit;
}
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Delete Product | Euxcos Lipstick Shop</title><link rel="stylesheet" href="styles.css"></head><body>
<?php require __DIR__ . '/core/header.php'; ?>
<main class="container narrow">
    <section class="page-heading"><p class="eyebrow">CONFIRM ACTION</p><h1>Delete this lipstick?</h1><p class="subtitle">This hides the product and its active orders from the active lists while preserving them in the audit history.</p></section>
    <section class="card"><h2><?= e($product['product_name']) ?> — <?= e($product['shade']) ?></h2><p class="muted"><?= e($product['finish']) ?> · ₱<?= e(number_format((float) $product['price'], 2)) ?></p>
        <form action="core/handleForms.php" method="post" class="button-row">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="action" value="product_delete"><input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
            <button class="button button-danger" type="submit">Delete Product and Orders</button><a class="button button-outline" href="index.php">Cancel</a>
        </form>
    </section>
</main></body></html>
