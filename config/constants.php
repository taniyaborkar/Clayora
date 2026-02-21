<?php
define('SITE_URL', 'http://localhost/Clayora');
define('UPLOAD_PATH', __DIR__ . '/../uploads/');
define('UPLOAD_URL', SITE_URL . '/uploads/');
define('ASSETS_URL', SITE_URL . '/assets');
define('ADMIN_EMAIL', 'admin@clayora.com');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Escape HTML output
 */
function h(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

/**
 * Format currency
 */
function format_price(float $amount, string $symbol = '₹'): string {
    return $symbol . number_format($amount, 2);
}

/**
 * Generate a random token
 */
function generate_token(int $length = 32): string {
    return bin2hex(random_bytes($length));
}

/**
 * Slugify a string
 */
function slugify(string $text): string {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9\-]/', '-', $text);
    $text = preg_replace('/-+/', '-', $text);
    return trim($text, '-');
}

/**
 * Check if user is logged in
 */
function is_logged_in(): bool {
    return isset($_SESSION['user_id']);
}

/**
 * Check if logged-in user is admin
 */
function is_admin(): bool {
    return isset($_SESSION['role']) && in_array($_SESSION['role'], ['super_admin', 'editor']);
}

/**
 * Require login – redirect if not
 */
function require_login(string $redirect = '/login.php'): void {
    if (!is_logged_in()) {
        header('Location: ' . SITE_URL . $redirect);
        exit;
    }
}

/**
 * Require admin – redirect if not
 */
function require_admin(): void {
    if (!is_admin()) {
        header('Location: ' . SITE_URL . '/admin/login.php');
        exit;
    }
}

/**
 * Flash messages
 */
function set_flash(string $key, string $msg): void {
    $_SESSION['flash'][$key] = $msg;
}

function get_flash(string $key): string {
    if (isset($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
    return '';
}

/**
 * Get current cart count
 */
function get_cart_count(): int {
    if (!isset($_SESSION['cart'])) return 0;
    return array_sum(array_column($_SESSION['cart'], 'quantity'));
}

/**
 * Get cart items from session
 */
function get_cart_items(): array {
    return $_SESSION['cart'] ?? [];
}

/**
 * Calculate cart total
 */
function get_cart_total(): float {
    $total = 0;
    foreach (get_cart_items() as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

/**
 * Generate unique order number
 */
function generate_order_number(): string {
    return 'CLY-' . strtoupper(substr(uniqid(), -6)) . '-' . date('ymd');
}

/**
 * Time ago helper
 */
function time_ago(string $datetime): string {
    $now  = new DateTime();
    $then = new DateTime($datetime);
    $diff = $now->diff($then);
    if ($diff->y > 0) return $diff->y . 'y ago';
    if ($diff->m > 0) return $diff->m . 'mo ago';
    if ($diff->d > 0) return $diff->d . 'd ago';
    if ($diff->h > 0) return $diff->h . 'h ago';
    if ($diff->i > 0) return $diff->i . 'min ago';
    return 'just now';
}
