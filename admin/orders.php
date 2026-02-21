<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_admin();
$page_heading = 'Orders';

// Update order status
if ($_POST['action'] ?? '' === 'update_status') {
    db_query("UPDATE orders SET order_status=?, payment_status=? WHERE id=?",
        [trim($_POST['order_status']), trim($_POST['payment_status']), (int)$_POST['id']]);
    set_flash('msg','Order updated.'); set_flash('msg_type','success');
    header('Location: orders.php'); exit;
}

$filter_status = $_GET['status'] ?? '';
$where  = $filter_status ? "WHERE o.order_status='$filter_status'" : '';
$orders = db_fetch_all("SELECT o.*, u.name AS customer_name FROM orders o LEFT JOIN users u ON u.id=o.user_id $where ORDER BY o.created_at DESC");
$view_order = isset($_GET['view']) ? db_fetch_one("SELECT o.*, u.name AS customer_name FROM orders o LEFT JOIN users u ON u.id=o.user_id WHERE o.id=?", [(int)$_GET['view']]) : null;
$view_items = $view_order ? db_fetch_all("SELECT * FROM order_items WHERE order_id=?", [$view_order['id']]) : [];
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Orders – Clayora Admin</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="../css/admin.css">
</head><body>
<?php include 'partials/sidebar.php'; ?>
<main class="admin-main">
  <?php include 'partials/topbar.php'; ?>
  <div class="admin-content">
    <?php $flash=get_flash('msg'); if($flash): ?><div class="alert alert-<?= h(get_flash('msg_type')?:'success') ?>" style="margin-bottom:1rem;"><?= h($flash) ?></div><?php endif; ?>

    <?php if ($view_order): ?>
    <!-- Order Detail View -->
    <a href="orders.php" class="admin-btn admin-btn-outline admin-btn-sm" style="margin-bottom:1rem;"><i class="fas fa-arrow-left"></i> Back</a>
    <div class="admin-card">
      <div class="admin-card-header">
        <h5>Order: <?= h($view_order['order_number']) ?></h5>
        <span class="badge badge-<?= $view_order['payment_status']==='paid'?'success':'warning' ?>"><?= ucfirst($view_order['payment_status']) ?></span>
      </div>
      <div class="admin-card-body">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:2rem;">
          <div>
            <p style="font-size:.78rem;text-transform:uppercase;letter-spacing:.1em;color:var(--admin-text-mid);margin-bottom:.5rem">Customer</p>
            <p style="font-weight:500;"><?= h($view_order['customer_name'] ?? $view_order['billing_name']) ?></p>
            <p style="font-size:.85rem;"><?= h($view_order['billing_email']) ?></p>
            <p style="font-size:.85rem;"><?= h($view_order['billing_phone']) ?></p>
          </div>
          <div>
            <p style="font-size:.78rem;text-transform:uppercase;letter-spacing:.1em;color:var(--admin-text-mid);margin-bottom:.5rem">Financial</p>
            <p>Subtotal: ₹<?= number_format($view_order['subtotal'],2) ?></p>
            <p>Discount: –₹<?= number_format($view_order['discount_amount'],2) ?></p>
            <p>Tax: ₹<?= number_format($view_order['tax_amount'],2) ?></p>
            <p style="font-weight:700;font-size:1rem">Total: ₹<?= number_format($view_order['total'],2) ?></p>
          </div>
        </div>
        <hr style="margin:1.5rem 0;border-color:var(--admin-border);">
        <h6 style="margin-bottom:1rem;font-weight:600;">Order Items</h6>
        <?php foreach ($view_items as $item): ?>
        <div style="display:flex;justify-content:space-between;align-items:center;padding:.7rem 0;border-bottom:1px solid var(--admin-border);font-size:.88rem;">
          <span><?= h($item['title']) ?> × <?= $item['quantity'] ?></span>
          <span style="font-weight:600">₹<?= number_format($item['price']*$item['quantity'],2) ?></span>
        </div>
        <?php endforeach; ?>
        <hr style="margin:1.5rem 0;border-color:var(--admin-border);">
        <form method="post" style="display:flex;gap:1rem;flex-wrap:wrap;align-items:flex-end;">
          <input type="hidden" name="action" value="update_status">
          <input type="hidden" name="id" value="<?= $view_order['id'] ?>">
          <div class="admin-form-group"><label class="admin-label">Order Status</label><select name="order_status" class="admin-select">
            <?php foreach(['pending','processing','completed','cancelled','refunded'] as $s): ?><option value="<?= $s ?>" <?= $view_order['order_status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option><?php endforeach; ?>
          </select></div>
          <div class="admin-form-group"><label class="admin-label">Payment Status</label><select name="payment_status" class="admin-select">
            <?php foreach(['pending','paid','failed','refunded'] as $s): ?><option value="<?= $s ?>" <?= $view_order['payment_status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option><?php endforeach; ?>
          </select></div>
          <button type="submit" class="admin-btn admin-btn-primary"><i class="fas fa-save"></i> Update</button>
        </form>
      </div>
    </div>

    <?php else: ?>
    <!-- Orders Table -->
    <div class="admin-card">
      <div class="admin-card-header">
        <h5>All Orders (<?= count($orders) ?>)</h5>
        <div style="display:flex;gap:.5rem;">
          <?php foreach ([''=>'All','pending'=>'Pending','completed'=>'Completed','cancelled'=>'Cancelled'] as $k=>$v): ?>
          <a href="?status=<?= $k ?>" class="admin-btn admin-btn-<?= $filter_status===$k?'primary':'outline' ?> admin-btn-sm"><?= $v ?></a>
          <?php endforeach; ?>
        </div>
      </div>
      <div style="overflow-x:auto;">
        <table class="admin-table">
          <thead><tr><th>Order #</th><th>Customer</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th><th></th></tr></thead>
          <tbody>
            <?php foreach ($orders as $ord): ?>
            <tr>
              <td style="font-weight:600"><?= h($ord['order_number']) ?></td>
              <td><?= h($ord['customer_name'] ?? $ord['billing_name']) ?></td>
              <td style="font-weight:600">₹<?= number_format($ord['total'],2) ?></td>
              <td><span class="badge badge-<?= $ord['payment_status']==='paid'?'success':($ord['payment_status']==='failed'?'danger':'warning') ?>"><?= ucfirst($ord['payment_status']) ?></span></td>
              <td><span class="badge badge-<?= ['completed'=>'success','cancelled'=>'danger','processing'=>'info','pending'=>'warning','refunded'=>'muted'][$ord['order_status']]??'muted' ?>"><?= ucfirst($ord['order_status']) ?></span></td>
              <td style="font-size:.8rem;color:var(--admin-text-mid)"><?= date('d M y', strtotime($ord['created_at'])) ?></td>
              <td><a href="?view=<?= $ord['id'] ?>" class="admin-btn admin-btn-outline admin-btn-sm"><i class="fas fa-eye"></i> View</a></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
    <?php endif; ?>

  </div>
</main>
<script src="../js/admin.js"></script></body></html>
