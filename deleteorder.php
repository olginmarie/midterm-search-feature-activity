<?php
require_once __DIR__ . '/core/auth.php';
requireLogin();
require_once __DIR__ . '/core/dbConfig.php';
require_once __DIR__ . '/core/models.php';
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$order = $id ? findOrder($pdo, $id) : null;
if (!$order) {
    header('Location: orders.php?error=error_missing');
    exit;
}
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Delete Order | Euxcos Lipstick Shop</title><link rel="stylesheet" href="styles.css"></head><body>
<?php require __DIR__ . '/core/header.php'; ?>
<main class="container narrow">
    <section class="page-heading"><p class="eyebrow">CONFIRM ACTION</p><h1>Delete this order?</h1><p class="subtitle">The order will be hidden from the active list and kept in the audit history.</p></section>
    <section class="card"><h2><?= e($order['customer_name']) ?></h2><p class="muted">Order #<?= (int) $order['id'] ?> · <?= (int) $order['quantity'] ?> items</p>
        <form action="core/handleForms.php" method="post" class="button-row">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="action" value="order_delete"><input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
            <button class="button button-danger" type="submit">Delete Order</button><a class="button button-outline" href="orders.php">Cancel</a>
    </section>
</main></body></html> 
