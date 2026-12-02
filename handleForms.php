<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed.');
}

$action = $_POST['action'] ?? '';
if (!in_array($action, ['register', 'login'], true)) {
    requireLogin('../login.php');
}
if (!verifyCsrfToken()) {
    $page = $action === 'register' ? 'register.php' : 'index.php';
    header('Location: ../' . $page . '?error=error_csrf');
    exit;
}

require_once __DIR__ . '/dbConfig.php';
require_once __DIR__ . '/models.php';

function formRedirect(string $page, string $code): never
{
    $separator = str_contains($page, '?') ? '&' : '?';
    $parameter = str_starts_with($code, 'error_') ? 'error=' : 'success=';
    header('Location: ../' . $page . $separator . $parameter . rawurlencode($code));
    exit;
}

function formRedirectWithSearch(string $page, mixed $q, string $code): never
{
    formRedirect($page . '?q=' . rawurlencode(searchQueryValue($q)), $code);
}

function field(string $key): string
{
    return trim((string) ($_POST[$key] ?? ''));
}

function validDate(string $value): bool
{
    $date = DateTime::createFromFormat('!Y-m-d', $value);
    return $date !== false && $date->format('Y-m-d') === $value;
}

function productFormData(): array|false
{
    $price = filter_var(field('price'), FILTER_VALIDATE_FLOAT);
    $stock = filter_var(field('stock'), FILTER_VALIDATE_INT);
    $data = [
        'product_name' => field('product_name'),
        'shade' => field('shade'),
        'finish' => field('finish'),
        'price' => $price,
        'stock' => $stock,
        'description' => field('description'),
        'added_by' => currentUserId(),
        'last_updated_by' => currentUserId(),
    ];
    if ($data['product_name'] === '' || strlen($data['product_name']) > 120
        || $data['shade'] === '' || strlen($data['shade']) > 80
        || !in_array($data['finish'], ['Matte', 'Satin', 'Gloss', 'Cream'], true)
        || $price === false || $price < 0 || $price > 999999.99
        || $stock === false || $stock < 0 || $stock > 1000000
        || strlen($data['description']) > 2000) {
        return false;
    }
    return $data;
}

function orderFormData(): array|false
{
    $productId = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $quantity = filter_var(field('quantity'), FILTER_VALIDATE_INT);
    $data = [
        'product_id' => $productId,
        'customer_name' => field('customer_name'),
        'customer_email' => strtolower(field('customer_email')),
        'quantity' => $quantity,
        'order_date' => field('order_date'),
        'status' => field('status'),
        'added_by' => currentUserId(),
        'last_updated_by' => currentUserId(),
    ];
    if (!$productId || $data['customer_name'] === '' || strlen($data['customer_name']) > 120
        || strlen($data['customer_email']) > 100 || !filter_var($data['customer_email'], FILTER_VALIDATE_EMAIL)
        || $quantity === false || $quantity < 1 || $quantity > 1000000
        || !validDate($data['order_date'])
        || !in_array($data['status'], ['Pending', 'Paid', 'Fulfilled', 'Cancelled'], true)) {
        return false;
    }
    return $data;
}

try {
    switch ($action) {
        case 'register':
            $data = [
                'username' => field('username'),
                'first_name' => field('first_name'),
                'last_name' => field('last_name'),
                'email' => strtolower(field('email')),
                'password' => (string) ($_POST['password'] ?? ''),
                'address' => field('address'),
                'age' => field('age'),
                'phone' => field('phone'),
            ];
            if (strlen($data['username']) < 3 || strlen($data['username']) > 50
                || $data['first_name'] === '' || strlen($data['first_name']) > 100
                || $data['last_name'] === '' || strlen($data['last_name']) > 100
                || strlen($data['email']) > 100 || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)
                || strlen($data['password']) < 8 || strlen($data['address']) > 255
                || !ctype_digit($data['age']) || (int) $data['age'] < 1 || (int) $data['age'] > 120
                || strlen($data['phone']) > 30) {
                formRedirect('register.php', 'error_invalid');
            }
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            $data['age'] = (int) $data['age'];
            $data['address'] = $data['address'] ?: null;
            $data['phone'] = $data['phone'] ?: null;
            createUser($pdo, $data);
            formRedirect('login.php', 'registered');

        case 'login':
            $login = field('login');
            $user = $login !== '' ? findUserForLogin($pdo, $login) : null;
            if (!$user || !password_verify((string) ($_POST['password'] ?? ''), $user['password'])) {
                formRedirect('login.php', 'error_credentials');
            }
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['username'] = $user['username'];
            formRedirect('index.php', 'welcome');

        case 'product_create':
            $data = productFormData();
            if ($data === false) {
                formRedirect('index.php', 'error_invalid');
            }
            insertProduct($pdo, $data);
            formRedirect('index.php', 'product_added');

        case 'product_update':
            $id = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $data = productFormData();
            if (!$id || $data === false) {
                formRedirectWithSearch('index.php', $_POST['q'] ?? null, 'error_invalid');
            }
            $data['id'] = $id;
            $data['user_id'] = currentUserId();
            formRedirectWithSearch('index.php', $_POST['q'] ?? null, updateProduct($pdo, $data) ? 'product_updated' : 'error_missing');

        case 'order_create':
            $data = orderFormData();
            if ($data === false || !findProduct($pdo, (int) $data['product_id'])) {
                formRedirect('orders.php', 'error_invalid');
            }
            insertOrder($pdo, $data);
            formRedirect('orders.php', 'order_added');

        case 'order_update':
            $id = filter_var($_POST['order_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $data = orderFormData();
            if (!$id || $data === false || !findProduct($pdo, (int) $data['product_id'])) {
                formRedirectWithSearch('orders.php', $_POST['q'] ?? null, 'error_invalid');
            }
            $data['id'] = $id;
            $data['user_id'] = currentUserId();
            formRedirectWithSearch('orders.php', $_POST['q'] ?? null, updateOrder($pdo, $data) ? 'order_updated' : 'error_missing');

        case 'product_delete':
            $id = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if (!$id) {
                formRedirect('index.php', 'error_invalid');
            }
            softDeleteProduct($pdo, $id, currentUserId());
            formRedirect('index.php', 'product_deleted');

        case 'order_delete':
            $id = filter_var($_POST['order_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if (!$id || !softDeleteOrder($pdo, $id, currentUserId())) {
                formRedirect('orders.php', 'error_missing');
            }
            formRedirect('orders.php', 'order_deleted');

        case 'logout':
            $_SESSION = [];
            if (ini_get('session.use_cookies')) {
                $params = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
            }
            session_destroy();
            header('Location: ../login.php');
            exit;

        default:
            formRedirect('index.php', 'error_invalid');
    }
} catch (PDOException $exception) {
    if ($exception->getCode() === '23000') {
        if ($action === 'product_update') {
            formRedirectWithSearch('index.php', $_POST['q'] ?? null, 'error_duplicate');
        }
        if ($action === 'order_update') {
            formRedirectWithSearch('orders.php', $_POST['q'] ?? null, 'error_duplicate');
        }
        formRedirect($action === 'register' ? 'register.php' : ($action === 'order_create' ? 'orders.php' : 'index.php'), 'error_duplicate');
    }
    error_log($exception->getMessage());
    if ($action === 'product_update') {
        formRedirectWithSearch('index.php', $_POST['q'] ?? null, 'error_general');
    }
    if ($action === 'order_update') {
        formRedirectWithSearch('orders.php', $_POST['q'] ?? null, 'error_general');
    }
    formRedirect('index.php', 'error_general');
} catch (Throwable $exception) {
    error_log($exception->getMessage());
    if ($action === 'product_update') {
        formRedirectWithSearch('index.php', $_POST['q'] ?? null, 'error_general');
    }
    if ($action === 'order_update') {
        formRedirectWithSearch('orders.php', $_POST['q'] ?? null, 'error_general');
    }
    formRedirect('index.php', 'error_general');
}
