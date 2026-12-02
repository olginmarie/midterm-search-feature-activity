<?php
require_once __DIR__ . '/core/auth.php';
requireLogin();
require_once __DIR__ . '/core/dbConfig.php';
require_once __DIR__ . '/core/models.php';
$q = searchQueryValue($_GET['q'] ?? null);
$products = activeProducts($pdo);
$orders = $q !== '' ? searchOrders($pdo, $q) : activeOrders($pdo);
$messages = [
    'order_added' => 'Order added successfully.',
    'order_updated' => 'Order updated successfully.',
    'order_deleted' => 'Order moved to deleted records.',
    'error_invalid' => 'Please check the order details and select an active product.',
    'error_duplicate' => 'The order could not be saved because of a conflicting value.',
    'error_missing' => 'The requested order could not be found.',
    'error_general' => 'The request could not be completed. Please try again.',
    'error_csrf' => 'The form expired. Please try again.',
];
$notice = $messages[requestCode(array_keys($messages))] ?? '';
function orderTimestamp(?string $value): string
{
    return $value ? date('M j, Y g:i:s A', strtotime($value)) : 'Unknown';
}
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Orders | Euxcos Lipstick Shop</title><link rel="stylesheet" href="styles.css"></head><body>
<?php require __DIR__ . '/core/header.php'; ?>
<main class="container">
    <section class="page-heading"><p class="eyebrow">CUSTOMER ORDERS</p><h1>Order desk</h1><p class="subtitle">Record orders and connect each purchase to a lipstick product.</p></section>
    <?php if ($notice !== ''): ?><div class="notice"><?= e($notice) ?></div><?php endif; ?>
    <section class="card">
        <div class="section-heading"><div><p class="eyebrow">NEW PURCHASE</p><h2>Add an Order</h2></div></div>
        <?php if (!$products): ?><p class="empty-state">Add a product before creating an order.</p><?php else: ?>
        <form action="core/handleForms.php" method="post" class="form-grid">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="action" value="order_create">
            <label>Lipstick product<select name="product_id" required><option value="">Select a product</option><?php foreach ($products as $product): ?><option value="<?= (int) $product['id'] ?>"><?= e($product['product_name'] . ' — ' . $product['shade']) ?> (₱<?= e(number_format((float) $product['price'], 2)) ?>)</option><?php endforeach; ?></select></label>
            <label>Customer name<input name="customer_name" maxlength="120" required></label>
            <label>Customer email<input type="email" name="customer_email" maxlength="100" required></label>
            <label>Quantity<input type="number" name="quantity" min="1" max="1000000" value="1" required></label>
            <label>Order date<input type="date" name="order_date" value="<?= e(date('Y-m-d')) ?>" required></label>
            <label>Status<select name="status" required><option>Pending</option><option>Paid</option><option>Fulfilled</option><option>Cancelled</option></select></label>
            <div class="full-span"><button class="button" type="submit">Add Order</button></div>
        </form><?php endif; ?>
    </section>
    <section class="card">
        <div class="section-heading"><div><p class="eyebrow">ORDER HISTORY</p><h2>All Active Orders</h2></div><span class="count-pill"><?= count($orders) ?> <?= $q !== '' ? 'matching ' : '' ?>orders</span></div>
        <form action="orders.php" method="get" class="search-form">
            <label for="order-search">Search orders</label>
            <input id="order-search" name="q" type="text" maxlength="100" value="<?= e($q) ?>" placeholder="Customer, email, status, product, shade, or ID">
            <button class="button" type="submit">Search</button>
            <?php if ($q !== ''): ?><a class="button button-outline" href="orders.php">Clear</a><?php endif; ?>
        </form>
        <?php if (!$orders): ?><p class="empty-state"><?= $q !== '' ? 'No matching records.' : 'No active orders yet.' ?></p><?php else: ?>
        <div class="table-wrap"><table><thead><tr><th>Customer</th><th>Product</th><th>Shade</th><th>Qty</th><th>Order Date</th><th>Status</th><th>Added By</th><th>Date Added</th><th>Last Updated By</th><th>Last Updated</th><th>Actions</th></tr></thead><tbody>
        <?php foreach ($orders as $order): ?><tr>
            <td><strong><?= e($order['customer_name']) ?></strong><small class="table-description"><?= e($order['customer_email']) ?></small></td>
            <td><?= e($order['product_name']) ?></td><td><?= e($order['shade']) ?></td><td><?= (int) $order['quantity'] ?></td><td><?= e($order['order_date']) ?></td>
            <td><span class="status-pill"><?= e($order['status']) ?></span></td><td><?= e($order['added_by_name']) ?></td><td><?= e(orderTimestamp($order['date_added'])) ?></td>
            <td><?= e($order['last_updated_by_name']) ?> (ID #<?= isset($order['last_updated_by']) ? (int) $order['last_updated_by'] : 'unknown' ?>)</td><td><?= e(orderTimestamp($order['last_updated'])) ?></td>
            <td class="actions"><a href="editorder.php?id=<?= (int) $order['id'] ?>&amp;q=<?= e(rawurlencode($q)) ?>">Edit</a><a class="danger-link" href="deleteorder.php?id=<?= (int) $order['id'] ?>">Delete</a></td>
        </tr><?php endforeach; ?>
        </tbody></table></div><?php endif; ?>
    </section>
</main></body></html>
