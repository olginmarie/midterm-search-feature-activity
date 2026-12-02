<?php
require_once __DIR__ . '/core/auth.php';
requireLogin();
require_once __DIR__ . '/core/dbConfig.php';
require_once __DIR__ . '/core/models.php';
$products = deletedProducts($pdo);
$orders = deletedOrders($pdo);
function auditTimestamp(?string $value): string
{
    return $value ? date('M j, Y g:i A', strtotime($value)) : 'Unknown';
}
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Deleted Records | Euxcos Lipstick Shop</title><link rel="stylesheet" href="styles.css"></head><body>
<?php require __DIR__ . '/core/header.php'; ?>
<main class="container">
    <section class="page-heading"><p class="eyebrow">AUDIT HISTORY</p><h1>Deleted Records</h1><p class="subtitle">Soft-deleted inventory and orders are kept for record keeping.</p></section>
    <section class="card"><div class="section-heading"><h2>Deleted Products <span class="count-pill"><?= count($products) ?></span></h2></div>
        <?php if (!$products): ?><p class="empty-state">No deleted products.</p><?php else: ?>
        <div class="table-wrap"><table><thead><tr><th>Product</th><th>Shade</th><th>Finish</th><th>Originally Added By</th><th>Deleted By</th><th>Deleted At</th></tr></thead><tbody>
        <?php foreach ($products as $product): ?><tr><td><?= e($product['product_name']) ?></td><td><?= e($product['shade']) ?></td><td><?= e($product['finish']) ?></td><td><?= e($product['added_by_name']) ?></td><td><?= e($product['deleted_by_name']) ?></td><td><?= e(auditTimestamp($product['deleted_at'])) ?></td></tr><?php endforeach; ?>
        </tbody></table></div><?php endif; ?>
    </section>
    <section class="card"><div class="section-heading"><h2>Deleted Orders <span class="count-pill"><?= count($orders) ?></span></h2></div>
        <?php if (!$orders): ?><p class="empty-state">No deleted orders.</p><?php else: ?>
        <div class="table-wrap"><table><thead><tr><th>Customer</th><th>Product</th><th>Quantity</th><th>Order Date</th><th>Originally Added By</th><th>Deleted By</th><th>Deleted At</th></tr></thead><tbody>
        <?php foreach ($orders as $order): ?><tr><td><?= e($order['customer_name']) ?><small class="table-description"><?= e($order['customer_email']) ?></small></td><td><?= e($order['product_name'] ?? 'Unknown') ?> — <?= e($order['shade'] ?? 'Unknown') ?></td><td><?= (int) $order['quantity'] ?></td><td><?= e($order['order_date']) ?></td><td><?= e($order['added_by_name']) ?></td><td><?= e($order['deleted_by_name']) ?></td><td><?= e(auditTimestamp($order['deleted_at'])) ?></td></tr><?php endforeach; ?>
        </tbody></table></div><?php endif; ?>
    </section>
</main></body></html>
