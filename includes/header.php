<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';

$site_name     = get_setting('site_name', 'Clayora');
$cart_count    = get_cart_count();
$current_page  = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h($page_title ?? $site_name) ?> – <?= h($site_name) ?></title>
  <meta name="description" content="<?= h($page_desc ?? 'Luxury handcrafted ceramic pots and décor by Clayora') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Cormorant+Garamond:wght@300;400;600&family=Poppins:wght@300;400;500;600&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css">
  <?php if (isset($extra_css)) echo $extra_css; ?>
</head>
<body>

<!-- ── Top Navbar ── -->
<nav class="navbar" id="mainNav">
  <div class="container navbar-inner">

    <!-- Nav links -->
    <ul class="nav-links">
      <li><a href="<?= SITE_URL ?>/index.php"    class="<?= $current_page==='index.php'    ? 'active':'' ?>">Home</a></li>
      <li><a href="<?= SITE_URL ?>/products.php" class="<?= $current_page==='products.php' ? 'active':'' ?>">Shop</a></li>
      <li><a href="<?= SITE_URL ?>/about.php"    class="<?= $current_page==='about.php'    ? 'active':'' ?>">About</a></li>
      <li><a href="<?= SITE_URL ?>/contact.php"  class="<?= $current_page==='contact.php'  ? 'active':'' ?>">Contact</a></li>
    </ul>

    <!-- Action icons -->
    <div class="nav-actions">
      <button class="nav-icon-btn theme-toggle" title="Toggle dark mode" aria-label="Toggle theme">
        <i class="fas fa-moon"></i>
      </button>
      <a href="<?= SITE_URL ?>/cart.php" class="nav-icon-btn" title="Cart">
        <i class="fas fa-shopping-bag"></i>
        <span class="cart-badge" style="display:<?= $cart_count > 0 ? 'flex' : 'none' ?>"><?= $cart_count ?></span>
      </a>
      <?php if (is_logged_in()): ?>
        <a href="<?= SITE_URL ?>/profile.php" class="nav-icon-btn" title="Profile">
          <i class="fas fa-user-circle"></i>
        </a>
      <?php else: ?>
        <a href="<?= SITE_URL ?>/login.php"  class="btn btn-secondary btn-sm">Login</a>
        <a href="<?= SITE_URL ?>/signup.php" class="btn btn-primary   btn-sm">Sign Up</a>
      <?php endif; ?>
      <button class="hamburger" aria-label="Open menu">
        <span></span><span></span><span></span>
      </button>
    </div>

  </div>
</nav>



<!-- Mobile Overlay -->
<div class="mobile-nav-overlay"></div>

<!-- Mobile Nav Drawer -->
<nav class="mobile-nav" role="navigation">
  <button class="mobile-nav-close" aria-label="Close">&times;</button>
  <ul>
    <li><a href="<?= SITE_URL ?>/index.php"><i class="fas fa-home fa-fw"></i> Home</a></li>
    <li><a href="<?= SITE_URL ?>/products.php"><i class="fas fa-store fa-fw"></i> Shop</a></li>
    <li><a href="<?= SITE_URL ?>/cart.php"><i class="fas fa-shopping-bag fa-fw"></i> Cart</a></li>
    <?php if (is_logged_in()): ?>
      <li><a href="<?= SITE_URL ?>/orders.php"><i class="fas fa-box fa-fw"></i> My Orders</a></li>
      <li><a href="<?= SITE_URL ?>/profile.php"><i class="fas fa-user fa-fw"></i> Profile</a></li>
      <li><a href="<?= SITE_URL ?>/logout.php"><i class="fas fa-sign-out-alt fa-fw"></i> Logout</a></li>
    <?php else: ?>
      <li><a href="<?= SITE_URL ?>/login.php"><i class="fas fa-sign-in-alt fa-fw"></i> Login</a></li>
      <li><a href="<?= SITE_URL ?>/signup.php"><i class="fas fa-user-plus fa-fw"></i> Sign Up</a></li>
    <?php endif; ?>
    <li><a href="<?= SITE_URL ?>/contact.php"><i class="fas fa-envelope fa-fw"></i> Contact</a></li>
  </ul>
  <div style="margin-top:auto;padding-top:2rem;">
    <button class="btn btn-outline btn-full theme-toggle"><i class="fas fa-moon"></i> &nbsp;Toggle Theme</button>
  </div>
</nav>

<!-- ── Bottom Navigation Bar (Mobile) ── -->
<nav class="bottom-nav" aria-label="Mobile navigation">
  <div class="bottom-nav-inner">
    <a href="<?= SITE_URL ?>/index.php"    class="bottom-nav-item <?= $current_page === 'index.php' ? 'active' : '' ?>"><i class="fas fa-home"></i><span>Home</span></a>
    <a href="<?= SITE_URL ?>/products.php" class="bottom-nav-item <?= $current_page === 'products.php' ? 'active' : '' ?>"><i class="fas fa-store"></i><span>Shop</span></a>
    <a href="<?= SITE_URL ?>/cart.php"     class="bottom-nav-item <?= $current_page === 'cart.php' ? 'active' : '' ?>" style="position:relative">
      <i class="fas fa-shopping-bag"></i>
      <span class="cart-badge" style="display:<?= $cart_count > 0 ? 'flex' : 'none' ?>;top:-4px;right:10px;"><?= $cart_count ?></span>
      <span>Cart</span>
    </a>
    <a href="<?= SITE_URL . (is_logged_in() ? '/profile.php' : '/login.php') ?>" class="bottom-nav-item <?= in_array($current_page, ['profile.php','login.php']) ? 'active' : '' ?>">
      <i class="fas fa-user"></i><span><?= is_logged_in() ? 'Profile' : 'Login' ?></span>
    </a>
  </div>
</nav>

<!-- ── Flash messages ── -->
<?php $flash = get_flash('msg'); if ($flash): ?>
<div style="position:fixed;top:80px;left:50%;transform:translateX(-50%);z-index:800;max-width:400px;width:90%;">
  <div class="alert alert-<?= h(get_flash('msg_type') ?: 'info') ?>"><?= h($flash) ?></div>
</div>
<?php endif; ?>
