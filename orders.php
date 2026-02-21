<?php
$page_title = 'My Orders';
require_once 'config/constants.php';
require_once 'config/db.php';
require_login();

$placed = isset($_GET['placed']);
$orders = db_fetch_all(
    "SELECT o.*, COUNT(oi.id) AS item_count FROM orders o LEFT JOIN order_items oi ON oi.order_id=o.id WHERE o.user_id=? GROUP BY o.id ORDER BY o.created_at DESC",
    [$_SESSION['user_id']]
);
require_once 'includes/header.php';
?>

<div class="orders-wrap">
  <div class="container">
    <?php if ($placed): ?>
    <div class="alert alert-success fade-up" style="max-width:560px;margin-bottom:1.5rem;">
      <i class="fas fa-check-circle"></i> Your order has been placed successfully! You'll receive a confirmation email shortly.
    </div>
    <?php endif; ?>

    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:2rem;" class="fade-up">
      <div>
        <h1 style="font-size:clamp(1.6rem,3vw,2.2rem);">My Orders</h1>
        <p style="font-size:.88rem;color:var(--text-light);"><?= count($orders) ?> order<?= count($orders)!==1?'s':'' ?></p>
      </div>
      <a href="products.php" class="btn btn-secondary btn-sm"><i class="fas fa-store"></i> Continue Shopping</a>
    </div>

    <?php if (empty($orders)): ?>
    <div class="empty-state fade-up">
      <div class="empty-icon"><i class="fas fa-box-open"></i></div>
      <h3 class="empty-title">No orders yet</h3>
      <p>You haven't placed any orders. Start shopping!</p>
      <a href="products.php" class="btn btn-primary mt-3">Browse Products</a>
    </div>
    <?php else: ?>
      <?php foreach ($orders as $order):
        $items = db_fetch_all("SELECT oi.*, p.cover_image FROM order_items oi LEFT JOIN products p ON p.id=oi.product_id WHERE oi.order_id=?", [$order['id']]);
        $status_class = 'status-' . str_replace('_','-',$order['order_status']);
      ?>
      <div class="order-card fade-up">
        <div class="order-card-header">
          <div>
            <div class="order-num"><?= h($order['order_number']) ?></div>
            <div class="order-date"><?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></div>
          </div>
          <div style="display:flex;align-items:center;gap:.8rem;flex-wrap:wrap;">
            <span class="order-status <?= $status_class ?>"><?= ucfirst(str_replace('_',' ',$order['order_status'])) ?></span>
            <span style="font-family:var(--font-serif);font-weight:700;font-size:1rem;"><?= format_price($order['total']) ?></span>
          </div>
        </div>
        <div class="order-card-body">
          <?php foreach ($items as $item): ?>
          <div class="order-item-row">
            <img class="order-item-img" src="<?= SITE_URL ?>/<?= h($item['cover_image'] ?? 'assets/img/placeholder.jpg') ?>" alt="<?= h($item['title']) ?>">
            <div>
              <div class="order-item-name"><?= h($item['title']) ?></div>
              <div style="font-size:.75rem;color:var(--text-light);">Qty: <?= (int)$item['quantity'] ?></div>
            </div>
            <span class="order-item-price"><?= format_price($item['price'] * $item['quantity']) ?></span>
            <?php if ($order['payment_status'] === 'paid' && $item['download_token']): ?>
            <a href="download.php?token=<?= urlencode($item['download_token']) ?>" class="download-btn">
              <i class="fas fa-download"></i> Download
            </a>
            <?php endif; ?>
          </div>
          <?php endforeach; ?>
        </div>
        <?php if ($order['payment_status'] === 'paid'): ?>
        <div style="padding:.8rem 1.5rem;border-top:1px solid var(--border-color);display:flex;gap:.8rem;">
          <a href="invoice.php?order=<?= $order['id'] ?>" class="btn btn-secondary btn-sm"><i class="fas fa-file-invoice"></i> Invoice</a>
        </div>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
