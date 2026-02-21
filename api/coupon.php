<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json');
$input  = json_decode(file_get_contents('php://input'), true) ?? [];
$action = $input['action'] ?? ($_GET['action'] ?? 'validate');

if ($action === 'validate') {
    $code  = strtoupper(trim($input['code'] ?? ''));
    $total = (float)($input['order_total'] ?? 0);

    if (!$code) { echo json_encode(['success'=>false,'message'=>'Enter a coupon code.']); exit; }

    $coupon = db_fetch_one(
        "SELECT * FROM coupons WHERE code=? AND is_active=1 AND (expiry_date IS NULL OR expiry_date >= CURDATE()) AND (max_uses IS NULL OR used_count < max_uses)",
        [$code]
    );
    if (!$coupon) { echo json_encode(['success'=>false,'message'=>'Invalid or expired coupon.']); exit; }
    if ($total < $coupon['min_order']) {
        echo json_encode(['success'=>false,'message'=>'Minimum order of ₹'.number_format($coupon['min_order'],2).' required.']); exit;
    }

    $discount = $coupon['type'] === 'percentage'
        ? round(($coupon['value'] / 100) * $total, 2)
        : min((float)$coupon['value'], $total);

    echo json_encode([
        'success'   => true,
        'message'   => 'Coupon applied! You save ₹'.number_format($discount,2).'.',
        'coupon_id' => $coupon['id'],
        'type'      => $coupon['type'],
        'value'     => $coupon['value'],
        'discount'  => $discount,
    ]);
    exit;
}

echo json_encode(['success'=>false,'message'=>'Invalid action.']);
