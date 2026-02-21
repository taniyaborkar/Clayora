<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';

if (empty($_SESSION['cart'])) {
    set_flash('msg','Your cart is empty.'); set_flash('msg_type','warning');
    header('Location: '.SITE_URL.'/cart.php'); exit;
}
require_login(SITE_URL.'/login.php');

$input  = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$action = $input['action'] ?? 'create_order';

header('Content-Type: application/json');

if ($action === 'create_order') {
    global $pdo;

    $billing_name  = trim($input['billing_name'] ?? '');
    $billing_email = trim($input['billing_email'] ?? '');
    $billing_phone = trim($input['billing_phone'] ?? '');
    $billing_addr  = trim($input['billing_address'] ?? '');
    $coupon_id     = (int)($input['coupon_id'] ?? 0) ?: null;
    $discount      = (float)($input['discount_amount'] ?? 0);
    $payment_gw    = $input['payment_gateway'] ?? get_setting('payment_gateway','razorpay');
    $notes         = trim($input['notes'] ?? '');

    if (!$billing_name || !$billing_email) {
        echo json_encode(['success'=>false,'message'=>'Billing details are required.']); exit;
    }

    $subtotal = get_cart_total();
    $gst      = (float)get_setting('gst_percent','0');
    $tax_amt  = round(($subtotal - $discount) * $gst / 100, 2);
    $total    = max(0, $subtotal - $discount + $tax_amt);
    $order_no = generate_order_number();

    try {
        $pdo->beginTransaction();
        db_query("INSERT INTO orders (order_number,user_id,coupon_id,subtotal,discount_amount,tax_amount,total,payment_gateway,billing_name,billing_email,billing_phone,billing_address,notes) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)",
            [$order_no,$_SESSION['user_id'],$coupon_id,$subtotal,$discount,$tax_amt,$total,$payment_gw,$billing_name,$billing_email,$billing_phone,$billing_addr,$notes]);
        $order_id = $pdo->lastInsertId();

        foreach ($_SESSION['cart'] as $item) {
            $token = generate_token(20);
            $expiry = date('Y-m-d H:i:s', strtotime('+30 days'));
            db_query("INSERT INTO order_items (order_id,product_id,title,price,quantity,download_token,download_expiry) VALUES (?,?,?,?,?,?,?)",
                [$order_id,$item['product_id'],$item['title'],$item['price'],$item['quantity'],$token,$expiry]);
            // Update sales count
            db_query("UPDATE products SET sales_count=sales_count+? WHERE id=?", [$item['quantity'],$item['product_id']]);
        }

        // Mark coupon used
        if ($coupon_id) db_query("UPDATE coupons SET used_count=used_count+1 WHERE id=?", [$coupon_id]);

        $pdo->commit();
        // Clear cart
        $_SESSION['cart'] = [];

        echo json_encode(['success'=>true,'order_id'=>$order_id,'order_number'=>$order_no,'total'=>$total,'message'=>'Order created successfully!']);
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['success'=>false,'message'=>'Order failed: '.$e->getMessage()]);
    }
    exit;
}

if ($action === 'confirm_payment') {
    $order_id    = (int)($input['order_id'] ?? 0);
    $payment_id  = trim($input['payment_id'] ?? '');
    $order = db_fetch_one("SELECT * FROM orders WHERE id=? AND user_id=?", [$order_id, $_SESSION['user_id']]);
    if (!$order) { echo json_encode(['success'=>false,'message'=>'Order not found.']); exit; }
    db_query("UPDATE orders SET payment_id=?,payment_status='paid',order_status='completed' WHERE id=?", [$payment_id,$order_id]);
    echo json_encode(['success'=>true,'message'=>'Payment confirmed!','redirect'=> SITE_URL.'/orders.php?order='.$order_id]);
    exit;
}

echo json_encode(['success'=>false,'message'=>'Unknown action.']);
