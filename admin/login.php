<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
if (is_admin()) { header('Location: dashboard.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass  = $_POST['password'] ?? '';
    $user  = db_fetch_one("SELECT * FROM users WHERE email=? AND role IN ('super_admin','editor')", [$email]);
    if ($user && password_verify($pass, $user['password']) && !$user['is_blocked']) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name']    = $user['name'];
        $_SESSION['email']   = $user['email'];
        $_SESSION['role']    = $user['role'];
        header('Location: dashboard.php'); exit;
    }
    $error = 'Invalid credentials or insufficient permissions.';
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Login – Clayora</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
  <style>
    body{background:linear-gradient(135deg,#1E1B18 0%,#2A2622 100%);min-height:100vh;display:flex;align-items:center;justify-content:center;}
    .admin-login-card{background:var(--bg-card);border-radius:20px;padding:2.5rem;width:100%;max-width:400px;box-shadow:0 30px 80px rgba(0,0,0,.4);}
    .admin-login-logo{text-align:center;font-family:'Playfair Display',serif;font-size:2rem;font-weight:700;margin-bottom:.2rem;}
    .admin-login-logo span{color:var(--color-accent);}
    .admin-tag{text-align:center;font-size:.7rem;letter-spacing:.2em;text-transform:uppercase;color:var(--text-light);margin-bottom:2rem;}
  </style>
</head>
<body>
<div class="admin-login-card">
  <div class="admin-login-logo">Clay<span>ora</span></div>
  <div class="admin-tag">Admin Panel</div>
  <?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>
  <form method="post">
    <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-control" placeholder="admin@clayora.com" required autofocus></div>
    <div class="form-group"><label class="form-label">Password</label><input type="password" name="password" class="form-control" placeholder="••••••••" required></div>
    <button type="submit" class="btn btn-primary btn-full"><i class="fas fa-sign-in-alt"></i> Sign In to Dashboard</button>
  </form>
  <p style="text-align:center;margin-top:1.2rem;font-size:.82rem;"><a href="../index.php" style="color:var(--text-light);">← Back to website</a></p>
</div>
<script>
const t=localStorage.getItem('clayora-theme')||'light';
document.documentElement.setAttribute('data-theme',t);
</script>
</body>
</html>
