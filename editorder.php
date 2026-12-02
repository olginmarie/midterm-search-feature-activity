<?php
require_once __DIR__ . '/core/auth.php';
requireLogin();
require_once __DIR__ . '/core/dbConfig.php';
require_once __DIR__ . '/core/models.php';
$q = searchQueryValue($_GET['q'] ?? null);
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$order = $id ? findOrder($pdo, $id) : null;
if (!$order) {
    header('Location: orders.php?q=' . rawurlencode($q) . '&error=error_missing');
    exit;
}
$products = activeProducts($pdo);
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Edit Order | Euxcos Lipstick Shop</title><link rel="stylesheet" href="styles.css"></head><body>
<?php require __DIR__ . '/core/header.php'; ?>
<main class="container narrow">
    <section class="page-heading"><p class="eyebrow">ORDER DETAILS</p><h1>Edit order</h1><p class="subtitle">Update the order for <?= e($order['customer_name']) ?>.</p></section>
    <section class="card"><form action="core/handleForms.php" method="post" class="stack-form">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="action" value="order_update"><input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>"><input type="hidden" name="q" value="<?= e($q) ?>">
        <label>Lipstick product<select name="product_id" required><?php foreach ($products as $product): ?><option value="<?= (int) $product['id'] ?>" <?= (int) $order['product_id'] === (int) $product['id'] ? 'selected' : '' ?>><?= e($product['product_name'] . ' — ' . $product['shade']) ?></option><?php endforeach; ?></select></label>
        <label>Customer name<input name="customer_name" maxlength="120" required value="<?= e($order['customer_name']) ?>"></label>
        <label>Customer email<input type="email" name="customer_email" maxlength="100" required value="<?= e($order['customer_email']) ?>"></label>
        <label>Quantity<input type="number" name="quantity" min="1" max="1000000" required value="<?= (int) $order['quantity'] ?>"></label>
        <label>Order date<input type="date" name="order_date" required value="<?= e($order['order_date']) ?>"></label>
        <label>Status<select name="status"><?php foreach (['Pending', 'Paid', 'Fulfilled', 'Cancelled'] as $status): ?><option <?= $order['status'] === $status ? 'selected' : '' ?>><?= e($status) ?></option><?php endforeach; ?></select></label>
        <div class="button-row"><button class="button" type="submit">Save Changes</button><a class="button button-outline" href="orders.php?q=<?= e(rawurlencode($q)) ?>">Cancel</a></div>
    </form></section>
</main></body></html>
