<?php
$page_title = 'My Profile';
require_once 'config/constants.php';
require_once 'config/db.php';
require_login();
$user   = db_fetch_one("SELECT * FROM users WHERE id=?", [$_SESSION['user_id']]);
$orders = db_fetch_all("SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC LIMIT 5", [$_SESSION['user_id']]);
$tab    = $_GET['tab'] ?? 'profile';
require_once 'includes/header.php';
?>

<div class="profile-wrap">
  <div class="container">
    <h1 class="fade-up" style="font-size:clamp(1.6rem,3vw,2.2rem);margin-bottom:2rem;">My Account</h1>
    <div class="profile-grid fade-up">

      <!-- Sidebar -->
      <aside class="profile-sidebar">
        <div class="profile-avatar"><?= strtoupper(substr($user['name'],0,1)) ?></div>
        <div style="font-family:var(--font-serif);font-size:1.05rem;font-weight:700;"><?= h($user['name']) ?></div>
        <div style="font-size:.8rem;color:var(--text-light);"><?= h($user['email']) ?></div>
        <ul class="profile-nav">
          <li><a href="?tab=profile" class="<?= $tab==='profile'?'active':'' ?>"><i class="fas fa-user fa-fw"></i> Profile</a></li>
          <li><a href="?tab=orders" class="<?= $tab==='orders'?'active':'' ?>"><i class="fas fa-box fa-fw"></i> Orders</a></li>
          <li><a href="?tab=security" class="<?= $tab==='security'?'active':'' ?>"><i class="fas fa-lock fa-fw"></i> Security</a></li>
          <li><a href="logout.php" style="color:#e74c3c;"><i class="fas fa-sign-out-alt fa-fw"></i> Logout</a></li>
        </ul>
      </aside>

      <!-- Main -->
      <div>
        <?php $flash = get_flash('msg'); if ($flash): ?>
        <div class="alert alert-<?= h(get_flash('msg_type') ?: 'success') ?>"><?= h($flash) ?></div>
        <?php endif; ?>

        <?php if ($tab === 'profile'): ?>
        <!-- Profile Tab -->
        <div class="profile-main-card">
          <h4 style="margin-bottom:1.5rem;padding-bottom:1rem;border-bottom:1px solid var(--border-color);">Profile Information</h4>
          <form method="post" action="api/auth.php">
            <input type="hidden" name="action" value="update_profile">
            <div class="form-group">
              <label class="form-label">Full Name</label>
              <input type="text" name="name" class="form-control" value="<?= h($user['name']) ?>" required>
            </div>
            <div class="form-group">
              <label class="form-label">Email Address</label>
              <input type="email" name="email" class="form-control" value="<?= h($user['email']) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
          </form>
        </div>

        <?php elseif ($tab === 'orders'): ?>
        <!-- Orders Tab -->
        <div class="profile-main-card">
          <h4 style="margin-bottom:1.5rem;padding-bottom:1rem;border-bottom:1px solid var(--border-color);">Purchase History</h4>
          <?php if (empty($orders)): ?>
          <div class="empty-state"><div class="empty-icon"><i class="fas fa-box-open"></i></div><h3 class="empty-title">No orders yet</h3><a href="products.php" class="btn btn-primary mt-3">Start Shopping</a></div>
          <?php else: ?>
          <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;font-size:.88rem;">
              <thead><tr style="border-bottom:2px solid var(--border-color);">
                <th style="padding:.7rem;text-align:left;font-size:.75rem;text-transform:uppercase;letter-spacing:.08em;color:var(--text-light)">Order</th>
                <th style="padding:.7rem;text-align:left;font-size:.75rem;text-transform:uppercase;letter-spacing:.08em;color:var(--text-light)">Date</th>
                <th style="padding:.7rem;text-align:left;font-size:.75rem;text-transform:uppercase;letter-spacing:.08em;color:var(--text-light)">Total</th>
                <th style="padding:.7rem;text-align:left;font-size:.75rem;text-transform:uppercase;letter-spacing:.08em;color:var(--text-light)">Status</th>
              </tr></thead>
              <tbody>
                <?php foreach ($orders as $ord): ?>
                <tr style="border-bottom:1px solid var(--border-color);">
                  <td style="padding:.7rem;"><a href="orders.php?order=<?= $ord['id'] ?>" style="color:var(--color-accent)"><?= h($ord['order_number']) ?></a></td>
                  <td style="padding:.7rem;color:var(--text-mid)"><?= date('d M Y', strtotime($ord['created_at'])) ?></td>
                  <td style="padding:.7rem;font-weight:600"><?= format_price($ord['total']) ?></td>
                  <td style="padding:.7rem;"><span class="status-<?= $ord['order_status'] ?>" style="font-size:.72rem;padding:.2rem .6rem;border-radius:20px;font-weight:600"><?= ucfirst($ord['order_status']) ?></span></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <a href="orders.php" class="btn btn-secondary btn-sm mt-3">View All Orders</a>
          <?php endif; ?>
        </div>

        <?php elseif ($tab === 'security'): ?>
        <!-- Security Tab -->
        <div class="profile-main-card">
          <h4 style="margin-bottom:1.5rem;padding-bottom:1rem;border-bottom:1px solid var(--border-color);">Change Password</h4>
          <form method="post" action="api/auth.php">
            <input type="hidden" name="action" value="change_password">
            <div class="form-group"><label class="form-label">Current Password</label><input type="password" name="current_password" class="form-control" required></div>
            <div class="form-group"><label class="form-label">New Password</label><input type="password" name="new_password" class="form-control" required></div>
            <div class="form-group"><label class="form-label">Confirm New Password</label><input type="password" name="confirm_password" class="form-control" required></div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-lock"></i> Update Password</button>
          </form>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
