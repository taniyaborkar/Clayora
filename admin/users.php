<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_admin();
$page_heading = 'Users';

if ($_POST['action'] ?? '' === 'toggle_block') {
    $u = db_fetch_one("SELECT is_blocked FROM users WHERE id=?", [(int)$_POST['id']]);
    db_query("UPDATE users SET is_blocked=? WHERE id=?", [($u['is_blocked']?0:1), (int)$_POST['id']]);
    header('Location: users.php'); exit;
}

$users = db_fetch_all("SELECT *, (SELECT COUNT(*) FROM orders WHERE user_id=users.id) AS order_count FROM users WHERE role='customer' ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Users – Clayora Admin</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="../css/admin.css">
</head><body>
<?php include 'partials/sidebar.php'; ?>
<main class="admin-main">
  <?php include 'partials/topbar.php'; ?>
  <div class="admin-content">
    <div class="admin-card">
      <div class="admin-card-header"><h5>Customers (<?= count($users) ?>)</h5></div>
      <div style="overflow-x:auto;">
        <table class="admin-table">
          <thead><tr><th>Name</th><th>Email</th><th>Orders</th><th>Joined</th><th>Status</th><th></th></tr></thead>
          <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
              <td><div style="display:flex;align-items:center;gap:.6rem;"><div style="width:32px;height:32px;border-radius:50%;background:rgba(192,138,106,0.2);display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--admin-accent);font-size:.8rem;"><?= strtoupper(substr($u['name'],0,1)) ?></div><?= h($u['name']) ?></div></td>
              <td style="font-size:.85rem;"><?= h($u['email']) ?></td>
              <td><?= $u['order_count'] ?></td>
              <td style="font-size:.8rem;color:var(--admin-text-mid)"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
              <td><span class="badge <?= $u['is_blocked']?'badge-danger':'badge-success' ?>"><?= $u['is_blocked']?'Blocked':'Active' ?></span></td>
              <td>
                <form method="post" style="display:inline">
                  <input type="hidden" name="action" value="toggle_block">
                  <input type="hidden" name="id" value="<?= $u['id'] ?>">
                  <button type="submit" class="admin-btn admin-btn-<?= $u['is_blocked']?'primary':'danger' ?> admin-btn-sm">
                    <?= $u['is_blocked']?'Unblock':'Block' ?>
                  </button>
                </form>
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
