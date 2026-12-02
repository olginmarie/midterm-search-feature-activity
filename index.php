<?php
require_once __DIR__ . '/core/auth.php';
requireLogin();
require_once __DIR__ . '/core/dbConfig.php';
require_once __DIR__ . '/core/models.php';
$q = searchQueryValue($_GET['q'] ?? null);
$products = $q !== '' ? searchProducts($pdo, $q) : activeProducts($pdo);
$messages = [
    'welcome' => 'You are signed in.',
    'product_added' => 'Product added successfully.',
    'product_updated' => 'Product updated successfully.',
    'product_deleted' => 'Product and its active orders moved to deleted records.',
    'order_added' => 'Order added successfully.',
    'error_invalid' => 'Please check the information you entered.',
    'error_duplicate' => 'That product name and shade or account is already in use.',
    'error_missing' => 'The requested record could not be found.',
    'error_general' => 'The request could not be completed. Please try again.',
    'error_csrf' => 'The form expired. Please try again.',
];
$notice = $messages[requestCode(array_keys($messages))] ?? '';
function productTimestamp(?string $value): string
{
    return $value ? date('M j, Y g:i:s A', strtotime($value)) : 'Unknown';
}
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Products | Euxcos Lipstick Shop</title><link rel="stylesheet" href="styles.css"></head><body>
<?php require __DIR__ . '/core/header.php'; ?>
<main class="container">
    <section class="page-heading"><p class="eyebrow">EUXCOS LIPSTICK SHOP</p><h1>Product collection</h1><p class="subtitle">Manage lipstick shades, stock, and customer orders.</p></section>
    <?php if ($notice !== ''): ?><div class="notice"><?= e($notice) ?></div><?php endif; ?>
    <section class="card">
        <div class="section-heading"><div><p class="eyebrow">INVENTORY</p><h2>Add a Lipstick</h2></div></div>
        <form action="core/handleForms.php" method="post" class="form-grid">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="action" value="product_create">
            <label>Product name<input name="product_name" maxlength="120" required placeholder="Velvet Matte Lipstick"></label>
            <label>Shade<input name="shade" maxlength="80" required placeholder="Rosewood"></label>
            <label>Finish<select name="finish" required><option>Matte</option><option>Satin</option><option>Gloss</option><option>Cream</option></select></label>
            <label>Price (₱)<input type="number" name="price" min="0" max="999999.99" step="0.01" required></label>
            <label>Stock quantity<input type="number" name="stock" min="0" max="1000000" step="1" required></label>
            <label class="full-span">Description<textarea name="description" rows="2" maxlength="2000"></textarea></label>
            <div class="full-span"><button class="button" type="submit">Add Product</button></div>
        </form>
    </section>
    <section class="card">
        <div class="section-heading"><div><p class="eyebrow">SHOP INVENTORY</p><h2>All Products</h2></div><span class="count-pill"><?= count($products) ?> <?= $q !== '' ? 'matching ' : '' ?>products</span></div>
        <form action="index.php" method="get" class="search-form">
            <label for="product-search">Search products</label>
            <input id="product-search" name="q" type="text" maxlength="100" value="<?= e($q) ?>" placeholder="Name, shade, finish, description, or ID">
            <button class="button" type="submit">Search</button>
            <?php if ($q !== ''): ?><a class="button button-outline" href="index.php">Clear</a><?php endif; ?>
        </form>
        <?php if (!$products): ?><p class="empty-state"><?= $q !== '' ? 'No matching records.' : 'No active lipstick products yet. Add one above.' ?></p><?php else: ?>
        <div class="table-wrap"><table><thead><tr><th>Product</th><th>Shade</th><th>Finish</th><th>Price</th><th>Stock</th><th>Orders</th><th>Added By</th><th>Date Added</th><th>Last Updated By</th><th>Last Updated</th><th>Actions</th></tr></thead><tbody>
        <?php foreach ($products as $product): ?><tr>
            <td><strong><?= e($product['product_name']) ?></strong><?php if ($product['description']): ?><small class="table-description"><?= e($product['description']) ?></small><?php endif; ?></td>
            <td><?= e($product['shade']) ?></td><td><?= e($product['finish']) ?></td><td>₱<?= e(number_format((float) $product['price'], 2)) ?></td><td><?= (int) $product['stock'] ?></td><td><?= (int) $product['order_count'] ?></td>
            <td><?= e($product['added_by_name']) ?></td><td><?= e(productTimestamp($product['date_added'])) ?></td>
            <td><?= e($product['last_updated_by_name']) ?> (ID #<?= isset($product['last_updated_by']) ? (int) $product['last_updated_by'] : 'unknown' ?>)</td><td><?= e(productTimestamp($product['last_updated'])) ?></td>
            <td class="actions"><a href="editproduct.php?id=<?= (int) $product['id'] ?>&amp;q=<?= e(rawurlencode($q)) ?>">Edit</a><a class="danger-link" href="deleteproduct.php?id=<?= (int) $product['id'] ?>">Delete</a></td>
        </tr><?php endforeach; ?>
        </tbody></table></div><?php endif; ?>
    </section>
</main></body></html>
