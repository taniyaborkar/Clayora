<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json');

$input  = json_decode(file_get_contents('php://input'), true) ?? [];
$action = $input['action'] ?? ($_GET['action'] ?? '');

// Initialize cart in session
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

function cart_response(bool $success, string $msg = '', array $extra = []): void {
    $count = array_sum(array_column($_SESSION['cart'], 'quantity'));
    echo json_encode(array_merge(['success' => $success, 'message' => $msg, 'cart_count' => $count], $extra));
    exit;
}

switch ($action) {

    case 'count':
        cart_response(true, '', ['count' => array_sum(array_column($_SESSION['cart'], 'quantity'))]);
        break;

    case 'add':
        $pid = (int)($input['product_id'] ?? 0);
        $qty = max(1, (int)($input['quantity'] ?? 1));
        if (!$pid) cart_response(false, 'Invalid product.');

        $product = db_fetch_one("SELECT id, title, price, sale_price, cover_image, status, category_id FROM products WHERE id=? AND status='active'", [$pid]);
        if (!$product) cart_response(false, 'Product not found.');

        $price = $product['sale_price'] ?? $product['price'];

        if (isset($_SESSION['cart'][$pid])) {
            $_SESSION['cart'][$pid]['quantity'] += $qty;
        } else {
            $_SESSION['cart'][$pid] = [
                'product_id'  => $pid,
                'title'       => $product['title'],
                'price'       => (float)$price,
                'image'       => $product['cover_image'],
                'quantity'    => $qty,
            ];
        }
        cart_response(true, 'Added to cart!');
        break;

    case 'update':
        $pid = (int)($input['product_id'] ?? 0);
        $qty = max(1, (int)($input['quantity'] ?? 1));
        if (isset($_SESSION['cart'][$pid])) {
            $_SESSION['cart'][$pid]['quantity'] = $qty;
        }
        $total = array_reduce($_SESSION['cart'], fn($carry, $item) => $carry + $item['price'] * $item['quantity'], 0);
        cart_response(true, 'Cart updated.', ['subtotal' => $total]);
        break;

    case 'remove':
        $pid = (int)($input['product_id'] ?? 0);
        unset($_SESSION['cart'][$pid]);
        cart_response(true, 'Item removed.');
        break;

    case 'clear':
        $_SESSION['cart'] = [];
        cart_response(true, 'Cart cleared.');
        break;

    case 'get':
        echo json_encode(['success' => true, 'cart' => array_values($_SESSION['cart'])]);
        exit;

    default:
        cart_response(false, 'Unknown action.');
}
