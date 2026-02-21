<!-- Admin Sidebar Partial -->
<aside class="admin-sidebar" id="adminSidebar">
  <div class="admin-sidebar-logo">Clay<span>ora</span><span class="admin-tag">Admin Panel</span></div>

  <nav class="admin-nav">
    <div class="admin-nav-section">Main</div>
    <a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF'])==='dashboard.php'?'active':'' ?>"><i class="fas fa-chart-line"></i> Dashboard</a>
    <a href="products.php"  class="<?= basename($_SERVER['PHP_SELF'])==='products.php'?'active':'' ?>"><i class="fas fa-box-open"></i> Products</a>
    <a href="orders.php"    class="<?= basename($_SERVER['PHP_SELF'])==='orders.php'?'active':'' ?>"><i class="fas fa-shopping-bag"></i> Orders</a>

    <div class="admin-nav-section">Users & Discounts</div>
    <a href="users.php"    class="<?= basename($_SERVER['PHP_SELF'])==='users.php'?'active':'' ?>"><i class="fas fa-users"></i> Users</a>
    <a href="coupons.php"  class="<?= basename($_SERVER['PHP_SELF'])==='coupons.php'?'active':'' ?>"><i class="fas fa-tag"></i> Coupons</a>

    <div class="admin-nav-section">Analytics & Support</div>
    <a href="reports.php"  class="<?= basename($_SERVER['PHP_SELF'])==='reports.php'?'active':'' ?>"><i class="fas fa-chart-bar"></i> Reports</a>
    <a href="tickets.php"  class="<?= basename($_SERVER['PHP_SELF'])==='tickets.php'?'active':'' ?>"><i class="fas fa-headset"></i> Support Tickets</a>

    <div class="admin-nav-section">Configuration</div>
    <a href="settings.php" class="<?= basename($_SERVER['PHP_SELF'])==='settings.php'?'active':'' ?>"><i class="fas fa-cog"></i> Settings</a>
    <a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> View Website</a>
  </nav>

  <div class="admin-sidebar-footer">
    <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>
</aside>
