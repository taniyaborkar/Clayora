<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_admin();
$page_heading = 'Support Tickets';

if ($_POST['action'] ?? '' === 'reply') {
    db_query("UPDATE tickets SET admin_reply=?, status='closed', updated_at=NOW() WHERE id=?", [trim($_POST['reply']), (int)$_POST['id']]);
    header('Location: tickets.php'); exit;
}
$status_f = $_GET['status'] ?? '';
$where    = $status_f ? "WHERE status='$status_f'" : '';
$tickets  = db_fetch_all("SELECT * FROM tickets $where ORDER BY created_at DESC");
$view_t   = isset($_GET['view']) ? db_fetch_one("SELECT * FROM tickets WHERE id=?", [(int)$_GET['view']]) : null;
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Tickets – Clayora Admin</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="../css/admin.css">
</head><body>
<?php include 'partials/sidebar.php'; ?>
<main class="admin-main">
  <?php include 'partials/topbar.php'; ?>
  <div class="admin-content">

    <?php if ($view_t): ?>
    <!-- Ticket Detail -->
    <a href="tickets.php" class="admin-btn admin-btn-outline admin-btn-sm" style="margin-bottom:1rem;"><i class="fas fa-arrow-left"></i> Back</a>
    <div class="admin-card">
      <div class="admin-card-header">
        <h5><?= h($view_t['subject']) ?></h5>
        <span class="badge badge-<?= $view_t['status']==='open'?'warning':'success' ?>"><?= ucfirst($view_t['status']) ?></span>
      </div>
      <div class="admin-card-body">
        <div style="margin-bottom:.5rem;font-size:.82rem;color:var(--admin-text-mid);">From: <strong><?= h($view_t['name']) ?></strong> &lt;<?= h($view_t['email']) ?>&gt; · <?= date('d M Y, h:i A', strtotime($view_t['created_at'])) ?></div>
        <div style="background:var(--admin-bg);padding:1rem;border-radius:8px;margin-bottom:1.5rem;"><?= nl2br(h($view_t['message'])) ?></div>
        <?php if ($view_t['admin_reply']): ?>
        <div style="background:rgba(192,138,106,0.08);padding:1rem;border-radius:8px;border-left:3px solid var(--admin-accent);margin-bottom:1.5rem;">
          <div style="font-size:.75rem;font-weight:600;color:var(--admin-accent);margin-bottom:.4rem;">Admin Reply</div>
          <?= nl2br(h($view_t['admin_reply'])) ?>
        </div>
        <?php else: ?>
        <form method="post">
          <input type="hidden" name="action" value="reply">
          <input type="hidden" name="id" value="<?= $view_t['id'] ?>">
          <div class="admin-form-group"><label class="admin-label">Your Reply</label><textarea name="reply" class="admin-textarea" rows="5" required placeholder="Type your reply..."></textarea></div>
          <button type="submit" class="admin-btn admin-btn-primary"><i class="fas fa-reply"></i> Send Reply & Close</button>
        </form>
        <?php endif; ?>
      </div>
    </div>

    <?php else: ?>
    <!-- Tickets List -->
    <div style="display:flex;gap:.5rem;margin-bottom:1rem;">
      <?php foreach([''=>'All','open'=>'Open','closed'=>'Closed'] as $k=>$v): ?>
      <a href="?status=<?= $k ?>" class="admin-btn admin-btn-<?= $status_f===$k?'primary':'outline' ?> admin-btn-sm"><?= $v ?></a>
      <?php endforeach; ?>
    </div>
    <div class="admin-card">
      <div class="admin-card-header"><h5>Support Tickets (<?= count($tickets) ?>)</h5></div>
      <div style="overflow-x:auto;">
        <table class="admin-table">
          <thead><tr><th>Name</th><th>Email</th><th>Subject</th><th>Status</th><th>Date</th><th></th></tr></thead>
          <tbody>
            <?php foreach ($tickets as $t): ?>
            <tr>
              <td><?= h($t['name']) ?></td>
              <td style="font-size:.82rem;"><?= h($t['email']) ?></td>
              <td><?= h($t['subject']) ?></td>
              <td><span class="badge badge-<?= $t['status']==='open'?'warning':'success' ?>"><?= ucfirst($t['status']) ?></span></td>
              <td style="font-size:.8rem;color:var(--admin-text-mid)"><?= date('d M y', strtotime($t['created_at'])) ?></td>
              <td><a href="?view=<?= $t['id'] ?>" class="admin-btn admin-btn-outline admin-btn-sm"><i class="fas fa-eye"></i> View</a></td>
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
