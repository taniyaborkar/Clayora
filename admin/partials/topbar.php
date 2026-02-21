<!-- Admin Topbar Partial -->
<header class="admin-topbar">
  <div style="display:flex;align-items:center;gap:.8rem;">
    <button class="admin-sidebar-toggle" style="background:none;border:none;cursor:pointer;font-size:1.1rem;color:var(--admin-text-mid);display:none;" id="sidebarToggle">
      <i class="fas fa-bars"></i>
    </button>
    <span class="admin-topbar-title"><?= h($page_heading ?? ucfirst(str_replace('.php','',basename($_SERVER['PHP_SELF'])))) ?></span>
  </div>
  <div class="admin-topbar-right">
    <button class="theme-toggle" style="background:none;border:none;cursor:pointer;font-size:1rem;color:var(--admin-text-mid);width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;" title="Toggle theme">
      <i class="fas fa-moon"></i>
    </button>
    <div class="admin-user-badge">
      <div class="admin-avatar"><?= strtoupper(substr($_SESSION['name']??'A',0,1)) ?></div>
      <span><?= h($_SESSION['name'] ?? 'Admin') ?></span>
    </div>
  </div>
</header>
<style>@media(max-width:768px){#sidebarToggle{display:flex!important;}}</style>
