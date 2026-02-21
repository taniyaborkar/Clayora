<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_admin();
$page_heading = 'Reports & Analytics';

$period   = $_GET['period'] ?? '30';
$interval = (int)$period;
$revenue  = db_fetch_one("SELECT COALESCE(SUM(total),0) AS s FROM orders WHERE payment_status='paid' AND created_at>=DATE_SUB(NOW(),INTERVAL $interval DAY)")['s'];
$orders_n = db_fetch_one("SELECT COUNT(*) AS c FROM orders WHERE created_at>=DATE_SUB(NOW(),INTERVAL $interval DAY)")['c'];
$new_users = db_fetch_one("SELECT COUNT(*) AS c FROM users WHERE role='customer' AND created_at>=DATE_SUB(NOW(),INTERVAL $interval DAY)")['c'];
$monthly  = db_fetch_all("SELECT DATE(created_at) AS d, SUM(total) AS rev FROM orders WHERE payment_status='paid' AND created_at>=DATE_SUB(NOW(),INTERVAL $interval DAY) GROUP BY d ORDER BY d");
$top_prods = db_fetch_all("SELECT p.title, SUM(oi.quantity) AS qty, SUM(oi.price*oi.quantity) AS rev FROM order_items oi LEFT JOIN products p ON p.id=oi.product_id GROUP BY oi.product_id ORDER BY qty DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Reports – Clayora Admin</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="../css/admin.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
</head><body>
<?php include 'partials/sidebar.php'; ?>
<main class="admin-main">
  <?php include 'partials/topbar.php'; ?>
  <div class="admin-content">

    <!-- Period selector -->
    <div style="display:flex;gap:.5rem;margin-bottom:1.5rem;">
      <?php foreach (['7'=>'7 Days','30'=>'30 Days','90'=>'90 Days','365'=>'1 Year'] as $v=>$l): ?>
      <a href="?period=<?= $v ?>" class="admin-btn admin-btn-<?= $period===$v?'primary':'outline' ?> admin-btn-sm"><?= $l ?></a>
      <?php endforeach; ?>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
      <div class="stat-card accent-terracotta"><div class="stat-icon bg-terracotta"><i class="fas fa-rupee-sign"></i></div><div><div class="stat-num">₹<?= number_format($revenue,0) ?></div><div class="stat-label">Revenue</div></div></div>
      <div class="stat-card accent-rose"><div class="stat-icon bg-rose"><i class="fas fa-shopping-bag"></i></div><div><div class="stat-num"><?= number_format($orders_n) ?></div><div class="stat-label">Orders</div></div></div>
      <div class="stat-card accent-olive"><div class="stat-icon bg-olive"><i class="fas fa-user-plus"></i></div><div><div class="stat-num"><?= number_format($new_users) ?></div><div class="stat-label">New Customers</div></div></div>
      <div class="stat-card accent-taupe"><div class="stat-icon bg-taupe"><i class="fas fa-money-bill"></i></div><div><div class="stat-num">₹<?= $orders_n ? number_format($revenue/$orders_n,0) : 0 ?></div><div class="stat-label">Avg. Order Value</div></div></div>
    </div>

    <!-- Revenue Chart -->
    <div class="admin-card" style="margin-bottom:1.5rem;">
      <div class="admin-card-header"><h5>Daily Revenue (last <?= $interval ?> days)</h5></div>
      <div class="admin-card-body"><div class="chart-wrap"><canvas id="reportChart"></canvas></div></div>
    </div>

    <!-- Top Products -->
    <div class="admin-card">
      <div class="admin-card-header"><h5>Top Products by Units Sold</h5></div>
      <div style="overflow-x:auto;">
        <table class="admin-table">
          <thead><tr><th>#</th><th>Product</th><th>Units Sold</th><th>Revenue</th></tr></thead>
          <tbody>
            <?php foreach ($top_prods as $i => $p): ?>
            <tr>
              <td><?= $i+1 ?></td>
              <td><?= h($p['title']) ?></td>
              <td><?= number_format($p['qty']) ?></td>
              <td style="font-weight:600">₹<?= number_format($p['rev'],2) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</main>
<script src="../js/admin.js"></script>
<script>
const labels = <?= json_encode(array_column($monthly,'d')) ?>;
const data   = <?= json_encode(array_map(fn($r)=>(float)$r['rev'], $monthly)) ?>;
const isDark = document.documentElement.getAttribute('data-theme')==='dark';
const gc = isDark?'rgba(255,255,255,0.06)':'rgba(0,0,0,0.06)';
const tc = isDark?'#C5BFB7':'#5F5A55';
new Chart(document.getElementById('reportChart'), {
  type:'line',
  data:{labels, datasets:[{ label:'Revenue (₹)', data, backgroundColor:'rgba(192,138,106,0.15)', borderColor:'#C08A6A', borderWidth:2, tension:.4, fill:true, pointRadius:3 }]},
  options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{x:{grid:{color:gc},ticks:{color:tc}},y:{grid:{color:gc},ticks:{color:tc,callback:v=>'₹'+v}}}}
});
</script>
</body></html>
