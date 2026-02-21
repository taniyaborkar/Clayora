<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_admin();

// Stats
$total_orders   = db_fetch_one("SELECT COUNT(*) AS c FROM orders")['c'];
$revenue        = db_fetch_one("SELECT COALESCE(SUM(total),0) AS s FROM orders WHERE payment_status='paid'")['s'];
$total_users    = db_fetch_one("SELECT COUNT(*) AS c FROM users WHERE role='customer'")['c'];
$total_products = db_fetch_one("SELECT COUNT(*) AS c FROM products WHERE status='active'")['c'];

$recent_orders = db_fetch_all("SELECT o.*, u.name AS customer_name FROM orders o LEFT JOIN users u ON u.id=o.user_id ORDER BY o.created_at DESC LIMIT 8");
$top_products  = db_fetch_all("SELECT title, sales_count, price FROM products ORDER BY sales_count DESC LIMIT 5");

// Monthly revenue (last 6 months)
$monthly = db_fetch_all("SELECT DATE_FORMAT(created_at,'%b') AS mo, DATE_FORMAT(created_at,'%Y-%m') AS ym, COALESCE(SUM(total),0) AS rev FROM orders WHERE payment_status='paid' AND created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH) GROUP BY ym ORDER BY ym");
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard – Clayora Admin</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="../css/admin.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
</head>
<body>

<!-- Sidebar -->
<?php include 'partials/sidebar.php'; ?>

<!-- Main -->
<main class="admin-main">
  <?php include 'partials/topbar.php'; ?>

  <div class="admin-content">

    <!-- Stat Cards -->
    <div class="stats-grid">
      <div class="stat-card accent-terracotta"><div class="stat-icon bg-terracotta"><i class="fas fa-shopping-bag"></i></div><div><div class="stat-num"><?= number_format($total_orders) ?></div><div class="stat-label">Total Orders</div></div></div>
      <div class="stat-card accent-rose"><div class="stat-icon bg-rose"><i class="fas fa-rupee-sign"></i></div><div><div class="stat-num">₹<?= number_format($revenue,0) ?></div><div class="stat-label">Total Revenue</div></div></div>
      <div class="stat-card accent-olive"><div class="stat-icon bg-olive"><i class="fas fa-users"></i></div><div><div class="stat-num"><?= number_format($total_users) ?></div><div class="stat-label">Customers</div></div></div>
      <div class="stat-card accent-taupe"><div class="stat-icon bg-taupe"><i class="fas fa-box-open"></i></div><div><div class="stat-num"><?= number_format($total_products) ?></div><div class="stat-label">Active Products</div></div></div>
    </div>

    <div style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem;margin-bottom:1.5rem;">
      <!-- Revenue Chart -->
      <div class="admin-card">
        <div class="admin-card-header">
          <h5>Revenue (Last 6 Months)</h5>
        </div>
        <div class="admin-card-body">
          <div class="chart-wrap"><canvas id="revenueChart"></canvas></div>
        </div>
      </div>

      <!-- Top Products -->
      <div class="admin-card">
        <div class="admin-card-header">
          <h5>Top Selling Products</h5>
          <a href="products.php" class="admin-btn admin-btn-outline admin-btn-sm">View All</a>
        </div>
        <div class="admin-card-body" style="padding:0;">
          <?php foreach ($top_products as $i => $tp): ?>
          <div style="display:flex;align-items:center;gap:.8rem;padding:.85rem 1.2rem;border-bottom:1px solid var(--admin-border);">
            <span style="width:24px;height:24px;border-radius:50%;background:rgba(192,138,106,0.15);display:flex;align-items:center;justify-content:center;font-size:.72rem;font-weight:700;color:var(--admin-accent);"><?= $i+1 ?></span>
            <div style="flex:1;">
              <div style="font-size:.85rem;font-weight:500;color:var(--admin-text)"><?= h($tp['title']) ?></div>
              <div style="font-size:.72rem;color:var(--admin-text-mid)"><?= number_format($tp['sales_count']) ?> sales</div>
            </div>
            <span style="font-weight:600;font-size:.88rem">₹<?= number_format($tp['price']) ?></span>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- Recent Orders -->
    <div class="admin-card">
      <div class="admin-card-header">
        <h5>Recent Orders</h5>
        <a href="orders.php" class="admin-btn admin-btn-outline admin-btn-sm">View All</a>
      </div>
      <div style="overflow-x:auto;">
        <table class="admin-table">
          <thead><tr>
            <th>Order #</th><th>Customer</th><th>Amount</th><th>Payment</th><th>Status</th><th>Date</th><th></th>
          </tr></thead>
          <tbody>
            <?php foreach ($recent_orders as $ord): ?>
            <tr>
              <td style="font-weight:600"><?= h($ord['order_number']) ?></td>
              <td><?= h($ord['customer_name'] ?? $ord['billing_name']) ?></td>
              <td style="font-weight:600">₹<?= number_format($ord['total'],2) ?></td>
              <td><?php
                $pc = ['paid'=>'badge-success','pending'=>'badge-warning','failed'=>'badge-danger','refunded'=>'badge-info'][$ord['payment_status']] ?? 'badge-muted';
                ?><span class="badge <?= $pc ?>"><?= ucfirst($ord['payment_status']) ?></span></td>
              <td><?php
                $sc = ['completed'=>'badge-success','pending'=>'badge-warning','processing'=>'badge-info','cancelled'=>'badge-danger'][$ord['order_status']] ?? 'badge-muted';
                ?><span class="badge <?= $sc ?>"><?= ucfirst($ord['order_status']) ?></span></td>
              <td style="color:var(--admin-text-mid);font-size:.8rem"><?= date('d M y', strtotime($ord['created_at'])) ?></td>
              <td><a href="orders.php?view=<?= $ord['id'] ?>" class="admin-btn admin-btn-outline admin-btn-sm">View</a></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div><!-- /admin-content -->
</main>

<script src="../js/admin.js"></script>
<script>
const labels = <?= json_encode(array_column($monthly,'mo')) ?>;
const data   = <?= json_encode(array_map(fn($r)=>(float)$r['rev'], $monthly)) ?>;
const isDark = document.documentElement.getAttribute('data-theme')==='dark';
const gridColor = isDark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.06)';
const textColor = isDark ? '#C5BFB7' : '#5F5A55';
new Chart(document.getElementById('revenueChart'), {
  type:'bar',
  data:{ labels, datasets:[{ label:'Revenue (₹)', data, backgroundColor:'rgba(192,138,106,0.5)', borderColor:'#C08A6A', borderWidth:2, borderRadius:6 }]},
  options:{ responsive:true, maintainAspectRatio:false, plugins:{legend:{display:false}}, scales:{ x:{grid:{color:gridColor},ticks:{color:textColor}}, y:{grid:{color:gridColor},ticks:{color:textColor, callback:v=>'₹'+v}} }}
});
</script>
</body></html>
