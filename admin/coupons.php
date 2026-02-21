<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_admin();
$page_heading = 'Coupons';

$action = $_POST['action'] ?? '';
if ($action === 'delete') { db_query("DELETE FROM coupons WHERE id=?", [(int)$_POST['id']]); header('Location: coupons.php'); exit; }
if ($action === 'save') {
    $id = (int)($_POST['id'] ?? 0);
    $d  = [trim($_POST['code']), $_POST['type'], (float)$_POST['value'],
           $_POST['min_order'] ?: null, $_POST['uses_limit'] ?: null,
           $_POST['expires_at'] ?: null, isset($_POST['is_active'])?1:0];
    if ($id) db_query("UPDATE coupons SET code=?,type=?,value=?,min_order=?,uses_limit=?,expires_at=?,is_active=? WHERE id=?", [...$d,$id]);
    else     db_query("INSERT INTO coupons (code,type,value,min_order,uses_limit,expires_at,is_active) VALUES (?,?,?,?,?,?,?)", $d);
    header('Location: coupons.php'); exit;
}
$coupons = db_fetch_all("SELECT * FROM coupons ORDER BY created_at DESC");
$edit_c  = isset($_GET['edit']) ? db_fetch_one("SELECT * FROM coupons WHERE id=?", [(int)$_GET['edit']]) : null;
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Coupons – Clayora Admin</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="../css/admin.css">
</head><body>
<?php include 'partials/sidebar.php'; ?>
<main class="admin-main">
  <?php include 'partials/topbar.php'; ?>
  <div class="admin-content">
    <!-- Form -->
    <div class="admin-card" style="margin-bottom:1.5rem;">
      <div class="admin-card-header">
        <h5><?= $edit_c ? 'Edit Coupon' : 'Add Coupon' ?></h5>
        <?php if ($edit_c): ?><a href="coupons.php" class="admin-btn admin-btn-outline admin-btn-sm">Cancel</a><?php endif; ?>
      </div>
      <div class="admin-card-body">
        <form method="post">
          <input type="hidden" name="action" value="save">
          <?php if ($edit_c): ?><input type="hidden" name="id" value="<?= $edit_c['id'] ?>"><?php endif; ?>
          <div class="form-grid-2">
            <div class="admin-form-group"><label class="admin-label">Coupon Code *</label><input type="text" name="code" class="admin-input" value="<?= h($edit_c['code']??'') ?>" placeholder="SUMMER20" required></div>
            <div class="admin-form-group"><label class="admin-label">Discount Type</label><select name="type" class="admin-select"><option value="percentage" <?= ($edit_c['type']??'')==='percentage'?'selected':'' ?>>Percentage (%)</option><option value="fixed" <?= ($edit_c['type']??'')==='fixed'?'selected':'' ?>>Fixed Amount (₹)</option></select></div>
            <div class="admin-form-group"><label class="admin-label">Discount Value *</label><input type="number" name="value" class="admin-input" step="0.01" value="<?= h($edit_c['value']??'') ?>" required></div>
            <div class="admin-form-group"><label class="admin-label">Min. Order (₹)</label><input type="number" name="min_order" class="admin-input" step="0.01" value="<?= h($edit_c['min_order']??'') ?>"></div>
            <div class="admin-form-group"><label class="admin-label">Max Uses</label><input type="number" name="uses_limit" class="admin-input" value="<?= h($edit_c['uses_limit']??'') ?>"></div>
            <div class="admin-form-group"><label class="admin-label">Expiry Date</label><input type="date" name="expires_at" class="admin-input" value="<?= h($edit_c['expires_at']??'') ?>"></div>
          </div>
          <label style="display:flex;align-items:center;gap:.4rem;cursor:pointer;margin-bottom:1rem;"><input type="checkbox" name="is_active" <?= ($edit_c['is_active']??1)?'checked':'' ?>> Active</label>
          <button type="submit" class="admin-btn admin-btn-primary"><i class="fas fa-save"></i> Save Coupon</button>
        </form>
      </div>
    </div>

    <!-- Table -->
    <div class="admin-card">
      <div class="admin-card-header"><h5>All Coupons</h5></div>
      <div style="overflow-x:auto;">
        <table class="admin-table">
          <thead><tr><th>Code</th><th>Type</th><th>Value</th><th>Min Order</th><th>Uses</th><th>Expires</th><th>Status</th><th></th></tr></thead>
          <tbody>
            <?php foreach ($coupons as $c): ?>
            <tr>
              <td><strong><?= h($c['code']) ?></strong></td>
              <td><?= ucfirst($c['type']) ?></td>
              <td><?= $c['type']==='percentage' ? $c['value'].'%' : '₹'.number_format($c['value'],2) ?></td>
              <td><?= $c['min_order'] ? '₹'.number_format($c['min_order'],2) : '—' ?></td>
              <td><?= $c['uses_count'] ?><?= $c['uses_limit'] ? ' / '.$c['uses_limit'] : '' ?></td>
              <td style="font-size:.8rem;"><?= $c['expires_at'] ? date('d M Y', strtotime($c['expires_at'])) : 'Never' ?></td>
              <td><span class="badge <?= $c['is_active']?'badge-success':'badge-muted' ?>"><?= $c['is_active']?'Active':'Inactive' ?></span></td>
              <td>
                <a href="?edit=<?= $c['id'] ?>" class="admin-btn admin-btn-outline admin-btn-sm"><i class="fas fa-edit"></i></a>
                <form method="post" style="display:inline"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $c['id'] ?>"><button type="submit" class="admin-btn admin-btn-danger admin-btn-sm" data-confirm="Delete coupon?"><i class="fas fa-trash"></i></button></form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>
<script src="../js/admin.js"></script></body></html>
