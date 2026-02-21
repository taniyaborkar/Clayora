<?php
$page_title = 'Login';
require_once 'config/constants.php';
require_once 'config/db.php';
if (is_logged_in()) { header('Location: index.php'); exit; }
$redirect = $_GET['redirect'] ?? '';
require_once 'includes/header.php';
?>

<div class="auth-wrap">
  <div class="auth-card fade-up">
    <div class="auth-logo">Clay<span>ora</span></div>
    <h2 class="auth-title">Welcome back</h2>
    <p class="auth-sub">Sign in to your account to continue.</p>

    <?php $flash = get_flash('msg'); if ($flash): ?>
      <div class="alert alert-<?= h(get_flash('msg_type') ?: 'info') ?>"><?= h($flash) ?></div>
    <?php endif; ?>

    <form method="post" action="api/auth.php">
      <input type="hidden" name="action" value="login">
      <input type="hidden" name="redirect" value="<?= h($redirect) ?>">
      <div class="form-group">
        <label class="form-label">Email Address</label>
        <input type="email" name="email" class="form-control" placeholder="you@example.com" required autocomplete="email">
      </div>
      <div class="form-group">
        <label class="form-label" style="display:flex;justify-content:space-between;">
          Password
          <a href="forgot-password.php" class="auth-link" style="font-size:.8rem;font-weight:400;">Forgot password?</a>
        </label>
        <div style="position:relative;">
          <input type="password" name="password" class="form-control" placeholder="••••••••" required id="pwdField" autocomplete="current-password" style="padding-right:2.5rem;">
          <button type="button" onclick="togglePwd('pwdField','eyeIcon')" style="position:absolute;right:.75rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-light);">
            <i class="fas fa-eye" id="eyeIcon"></i>
          </button>
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-full" style="margin-top:.5rem;">
        <i class="fas fa-sign-in-alt"></i> Sign In
      </button>
    </form>

    <div class="auth-divider">or</div>
    <p style="text-align:center;font-size:.88rem;color:var(--text-mid);">
      Don't have an account? <a href="signup.php" class="auth-link">Create one</a>
    </p>
    <p style="text-align:center;font-size:.8rem;color:var(--text-light);margin-top:.5rem;">
      <a href="admin/login.php" class="auth-link">Admin Login →</a>
    </p>
  </div>
</div>

<script>
function togglePwd(fieldId, iconId) {
  const f = document.getElementById(fieldId);
  const i = document.getElementById(iconId);
  f.type = f.type === 'password' ? 'text' : 'password';
  i.className = f.type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
}
</script>

<?php require_once 'includes/footer.php'; ?>
