<?php
$page_title = 'Forgot Password';
require_once 'config/constants.php';
require_once 'config/db.php';
require_once 'includes/header.php';
?>
<div class="auth-wrap">
  <div class="auth-card fade-up">
    <div class="auth-logo">Clay<span>ora</span></div>
    <h2 class="auth-title">Forgot your password?</h2>
    <p class="auth-sub">Enter your email address and we'll send you a reset link.</p>
    <?php $flash = get_flash('msg'); if ($flash): ?><div class="alert alert-info"><?= h($flash) ?></div><?php endif; ?>
    <form method="post" action="api/auth.php">
      <input type="hidden" name="action" value="forgot_password">
      <div class="form-group">
        <label class="form-label">Email Address</label>
        <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
      </div>
      <button type="submit" class="btn btn-primary btn-full"><i class="fas fa-paper-plane"></i> Send Reset Link</button>
    </form>
    <p style="text-align:center;margin-top:1.2rem;font-size:.88rem;"><a href="login.php" class="auth-link">← Back to Login</a></p>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>
