<?php
$page_title = 'Reset Password';
require_once 'config/constants.php';
require_once 'config/db.php';

$token = trim($_GET['token'] ?? '');
$valid = false;
if ($token) {
    $user = db_fetch_one("SELECT * FROM users WHERE reset_token=? AND reset_token_expiry > NOW()", [$token]);
    $valid = (bool)$user;
}
require_once 'includes/header.php';
?>
<div class="auth-wrap">
  <div class="auth-card fade-up">
    <div class="auth-logo">Clay<span>ora</span></div>
    <?php if (!$valid): ?>
      <div class="alert alert-danger">This reset link is invalid or has expired. <a href="forgot-password.php" class="auth-link">Request a new one</a>.</div>
    <?php else: ?>
      <h2 class="auth-title">Set New Password</h2>
      <p class="auth-sub">Choose a strong password for your account.</p>
      <?php $flash = get_flash('msg'); if ($flash): ?><div class="alert alert-info"><?= h($flash) ?></div><?php endif; ?>
      <form method="post" action="api/auth.php">
        <input type="hidden" name="action" value="reset_password">
        <input type="hidden" name="token" value="<?= h($token) ?>">
        <div class="form-group"><label class="form-label">New Password</label><input type="password" name="password" class="form-control" placeholder="Min. 6 characters" required></div>
        <div class="form-group"><label class="form-label">Confirm Password</label><input type="password" name="confirm_password" class="form-control" placeholder="Re-enter password" required></div>
        <button type="submit" class="btn btn-primary btn-full"><i class="fas fa-key"></i> Update Password</button>
      </form>
    <?php endif; ?>
    <p style="text-align:center;margin-top:1.2rem;font-size:.88rem;"><a href="login.php" class="auth-link">← Back to Login</a></p>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>
