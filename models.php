<?php
declare(strict_types=1);

function findUserForLogin(PDO $pdo, string $login): ?array
{
    $stmt = $pdo->prepare('SELECT id, username, password FROM users WHERE username = :username OR email = :email LIMIT 1');
    $stmt->execute(['username' => $login, 'email' => $login]);
    return $stmt->fetch() ?: null;
}

function createUser(PDO $pdo, array $data): void
{
    $stmt = $pdo->prepare('INSERT INTO users (username, first_name, last_name, email, password, address, age, phone)
        VALUES (:username, :first_name, :last_name, :email, :password, :address, :age, :phone)');
    $stmt->execute($data);
}

function activeProducts(PDO $pdo): array
{
    $sql = "SELECT p.id, p.product_name, p.shade, p.finish, p.price, p.stock, p.description,
                   p.date_added, p.last_updated, p.last_updated_by,
                   COALESCE(a.username, 'Unknown') AS added_by_name,
                   COALESCE(u.username, 'Unknown') AS last_updated_by_name,
                   (SELECT COUNT(*) FROM orders o WHERE o.product_id = p.id AND o.deleted_at IS NULL) AS order_count
            FROM products p
            LEFT JOIN users a ON a.id = p.added_by
            LEFT JOIN users u ON u.id = p.last_updated_by
            WHERE p.deleted_at IS NULL
            ORDER BY p.product_name, p.shade";
    return $pdo->query($sql)->fetchAll();
}

function searchProducts(PDO $pdo, string $q): array
{
    $escapedQuery = strtr($q, ['!' => '!!', '%' => '!%', '_' => '!_']);
    $idCondition = ctype_digit($q) ? 'p.id = :id OR ' : '';
    $sql = "SELECT p.id, p.product_name, p.shade, p.finish, p.price, p.stock, p.description,
                   p.date_added, p.last_updated, p.last_updated_by,
                   COALESCE(a.username, 'Unknown') AS added_by_name,
                   COALESCE(u.username, 'Unknown') AS last_updated_by_name,
                   (SELECT COUNT(*) FROM orders o WHERE o.product_id = p.id AND o.deleted_at IS NULL) AS order_count
            FROM products p
            LEFT JOIN users a ON a.id = p.added_by
            LEFT JOIN users u ON u.id = p.last_updated_by
            WHERE p.deleted_at IS NULL AND ({$idCondition}
                p.product_name LIKE :product_name ESCAPE '!'
                OR p.shade LIKE :shade ESCAPE '!'
                OR p.finish LIKE :finish ESCAPE '!'
                OR p.description LIKE :description ESCAPE '!')
            ORDER BY p.product_name, p.shade";
    $params = [
        'product_name' => '%' . $escapedQuery . '%',
        'shade' => '%' . $escapedQuery . '%',
        'finish' => '%' . $escapedQuery . '%',
        'description' => '%' . $escapedQuery . '%',
    ];
    if (ctype_digit($q)) {
        $params['id'] = $q;
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function findProduct(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT id, product_name, shade, finish, price, stock, description
                           FROM products WHERE id = ? AND deleted_at IS NULL');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

function insertProduct(PDO $pdo, array $data): void
{
    $stmt = $pdo->prepare('INSERT INTO products
        (product_name, shade, finish, price, stock, description, added_by, last_updated_by)
        VALUES (:product_name, :shade, :finish, :price, :stock, :description, :added_by, :last_updated_by)');
    $stmt->execute($data);
}

function updateProduct(PDO $pdo, array $data): bool
{
    $stmt = $pdo->prepare('UPDATE products
        SET product_name = :product_name, shade = :shade, finish = :finish, price = :price,
            stock = :stock, description = :description, last_updated = CURRENT_TIMESTAMP,
            last_updated_by = :user_id
        WHERE id = :id AND deleted_at IS NULL');
    $stmt->execute([
        'product_name' => $data['product_name'],
        'shade' => $data['shade'],
        'finish' => $data['finish'],
        'price' => $data['price'],
        'stock' => $data['stock'],
        'description' => $data['description'],
        'user_id' => $data['user_id'],
        'id' => $data['id'],
    ]);
    if ($stmt->rowCount() > 0) {
        return true;
    }
    $check = $pdo->prepare('SELECT 1 FROM products WHERE id = ? AND deleted_at IS NULL');
    $check->execute([$data['id']]);
    return (bool) $check->fetchColumn();
}

function activeOrders(PDO $pdo): array
{
    $sql = "SELECT o.id, o.product_id, o.customer_name, o.customer_email, o.quantity, o.order_date,
                   o.status, o.date_added, o.last_updated, o.last_updated_by, p.product_name, p.shade, p.price,
                   COALESCE(a.username, 'Unknown') AS added_by_name,
                   COALESCE(u.username, 'Unknown') AS last_updated_by_name
            FROM orders o
            INNER JOIN products p ON p.id = o.product_id
            LEFT JOIN users a ON a.id = o.added_by
            LEFT JOIN users u ON u.id = o.last_updated_by
            WHERE o.deleted_at IS NULL AND p.deleted_at IS NULL
            ORDER BY o.order_date DESC, o.id DESC";
    return $pdo->query($sql)->fetchAll();
}

function searchOrders(PDO $pdo, string $q): array
{
    $escapedQuery = strtr($q, ['!' => '!!', '%' => '!%', '_' => '!_']);
    $idCondition = ctype_digit($q) ? 'o.id = :id OR ' : '';
    $sql = "SELECT o.id, o.product_id, o.customer_name, o.customer_email, o.quantity, o.order_date,
                   o.status, o.date_added, o.last_updated, o.last_updated_by, p.product_name, p.shade, p.price,
                   COALESCE(a.username, 'Unknown') AS added_by_name,
                   COALESCE(u.username, 'Unknown') AS last_updated_by_name
            FROM orders o
            INNER JOIN products p ON p.id = o.product_id
            LEFT JOIN users a ON a.id = o.added_by
            LEFT JOIN users u ON u.id = o.last_updated_by
            WHERE o.deleted_at IS NULL AND p.deleted_at IS NULL AND ({$idCondition}
                o.customer_name LIKE :customer_name ESCAPE '!'
                OR o.customer_email LIKE :customer_email ESCAPE '!'
                OR o.status LIKE :status ESCAPE '!'
                OR p.product_name LIKE :product_name ESCAPE '!'
                OR p.shade LIKE :shade ESCAPE '!')
            ORDER BY o.order_date DESC, o.id DESC";
    $params = [
        'customer_name' => '%' . $escapedQuery . '%',
        'customer_email' => '%' . $escapedQuery . '%',
        'status' => '%' . $escapedQuery . '%',
        'product_name' => '%' . $escapedQuery . '%',
        'shade' => '%' . $escapedQuery . '%',
    ];
    if (ctype_digit($q)) {
        $params['id'] = $q;
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function findOrder(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT id, product_id, customer_name, customer_email, quantity, order_date, status
                           FROM orders WHERE id = ? AND deleted_at IS NULL');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

function insertOrder(PDO $pdo, array $data): void
{
    $stmt = $pdo->prepare('INSERT INTO orders
        (product_id, customer_name, customer_email, quantity, order_date, status, added_by, last_updated_by)
        VALUES (:product_id, :customer_name, :customer_email, :quantity, :order_date, :status, :added_by, :last_updated_by)');
    $stmt->execute($data);
}

function updateOrder(PDO $pdo, array $data): bool
{
    $stmt = $pdo->prepare('UPDATE orders
        SET product_id = :product_id, customer_name = :customer_name, customer_email = :customer_email,
            quantity = :quantity, order_date = :order_date, status = :status,
            last_updated = CURRENT_TIMESTAMP, last_updated_by = :user_id
        WHERE id = :id AND deleted_at IS NULL');
    $stmt->execute([
        'product_id' => $data['product_id'],
        'customer_name' => $data['customer_name'],
        'customer_email' => $data['customer_email'],
        'quantity' => $data['quantity'],
        'order_date' => $data['order_date'],
        'status' => $data['status'],
        'user_id' => $data['user_id'],
        'id' => $data['id'],
    ]);
    if ($stmt->rowCount() > 0) {
        return true;
    }
    $check = $pdo->prepare('SELECT 1 FROM orders WHERE id = ? AND deleted_at IS NULL');
    $check->execute([$data['id']]);
    return (bool) $check->fetchColumn();
}

function softDeleteProduct(PDO $pdo, int $id, int $userId): void
{
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('UPDATE orders SET deleted_by = ?, deleted_at = CURRENT_TIMESTAMP
                               WHERE product_id = ? AND deleted_at IS NULL');
        $stmt->execute([$userId, $id]);
        $stmt = $pdo->prepare('UPDATE products SET deleted_by = ?, deleted_at = CURRENT_TIMESTAMP
                               WHERE id = ? AND deleted_at IS NULL');
        $stmt->execute([$userId, $id]);
        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException('Product not found.');
        }
        $pdo->commit();
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $exception;
    }
}

function softDeleteOrder(PDO $pdo, int $id, int $userId): bool
{
    $stmt = $pdo->prepare('UPDATE orders SET deleted_by = ?, deleted_at = CURRENT_TIMESTAMP
                           WHERE id = ? AND deleted_at IS NULL');
    $stmt->execute([$userId, $id]);
    return $stmt->rowCount() === 1;
}

function deletedProducts(PDO $pdo): array
{
    $sql = "SELECT p.product_name, p.shade, p.finish, p.deleted_at,
                   COALESCE(a.username, 'Unknown') AS added_by_name,
                   COALESCE(d.username, 'Unknown') AS deleted_by_name
            FROM products p
            LEFT JOIN users a ON a.id = p.added_by
            LEFT JOIN users d ON d.id = p.deleted_by
            WHERE p.deleted_at IS NOT NULL ORDER BY p.deleted_at DESC";
    return $pdo->query($sql)->fetchAll();
}

function deletedOrders(PDO $pdo): array
{
    $sql = "SELECT o.customer_name, o.customer_email, o.quantity, o.order_date, o.deleted_at,
                   p.product_name, p.shade,
                   COALESCE(a.username, 'Unknown') AS added_by_name,
                   COALESCE(d.username, 'Unknown') AS deleted_by_name
            FROM orders o
            LEFT JOIN products p ON p.id = o.product_id
            LEFT JOIN users a ON a.id = o.added_by
            LEFT JOIN users d ON d.id = o.deleted_by
            WHERE o.deleted_at IS NOT NULL ORDER BY o.deleted_at DESC";
    return $pdo->query($sql)->fetchAll();
}
