<?php
$page_title = 'Create Account';
require_once 'config/constants.php';
require_once 'config/db.php';
if (is_logged_in()) { header('Location: index.php'); exit; }
require_once 'includes/header.php';
?>

<div class="auth-wrap">
  <div class="auth-card fade-up">
    <div class="auth-logo">Clay<span>ora</span></div>
    <h2 class="auth-title">Create your account</h2>
    <p class="auth-sub">Join Clayora and start your journey into handcrafted luxury.</p>

    <?php $flash = get_flash('msg'); if ($flash): ?>
      <div class="alert alert-<?= h(get_flash('msg_type') ?: 'info') ?>"><?= h($flash) ?></div>
    <?php endif; ?>

    <form method="post" action="api/auth.php">
      <input type="hidden" name="action" value="signup">
      <div class="form-group">
        <label class="form-label">Full Name</label>
        <input type="text" name="name" class="form-control" placeholder="Your full name" required autocomplete="name">
      </div>
      <div class="form-group">
        <label class="form-label">Email Address</label>
        <input type="email" name="email" class="form-control" placeholder="you@example.com" required autocomplete="email">
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <div style="position:relative;">
          <input type="password" name="password" id="pwd" class="form-control" placeholder="Min. 6 characters" required style="padding-right:2.5rem;">
          <button type="button" onclick="togglePwd('pwd','ei1')" style="position:absolute;right:.75rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-light);"><i class="fas fa-eye" id="ei1"></i></button>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="confirm_password" class="form-control" placeholder="Re-enter password" required>
      </div>
      <button type="submit" class="btn btn-primary btn-full"><i class="fas fa-user-plus"></i> Create Account</button>
    </form>

    <div class="auth-divider">or</div>
    <p style="text-align:center;font-size:.88rem;color:var(--text-mid);">Already have an account? <a href="login.php" class="auth-link">Sign in</a></p>
  </div>
</div>
<script>
function togglePwd(f,i){const el=document.getElementById(f),ic=document.getElementById(i);el.type=el.type==='password'?'text':'password';ic.className=el.type==='password'?'fas fa-eye':'fas fa-eye-slash';}
</script>
<?php require_once 'includes/footer.php'; ?>
