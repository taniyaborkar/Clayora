<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_admin();
$page_heading = 'Settings';

if ($_POST['action'] ?? '' === 'save_settings') {
    foreach ($_POST as $key => $val) {
        if ($key === 'action') continue;
        $existing = db_fetch_one("SELECT id FROM settings WHERE key_name=?", [$key]);
        if ($existing) db_query("UPDATE settings SET val=? WHERE key_name=?", [trim($val), $key]);
        else           db_query("INSERT INTO settings (key_name, val) VALUES (?,?)", [$key, trim($val)]);
    }
    set_flash('msg','Settings saved.'); set_flash('msg_type','success');
    header('Location: settings.php'); exit;
}

$settings = [];
$rows = db_fetch_all("SELECT key_name, val FROM settings");
foreach ($rows as $r) $settings[$r['key_name']] = $r['val'];
$get = fn($k,$d='') => $settings[$k] ?? $d;
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Settings – Clayora Admin</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="../css/admin.css">
</head><body>
<?php include 'partials/sidebar.php'; ?>
<main class="admin-main">
  <?php include 'partials/topbar.php'; ?>
  <div class="admin-content">
    <?php $flash=get_flash('msg'); if($flash): ?><div class="alert alert-<?= h(get_flash('msg_type')?:'success') ?>" style="margin-bottom:1rem;"><?= h($flash) ?></div><?php endif; ?>

    <form method="post">
      <input type="hidden" name="action" value="save_settings">

      <!-- General -->
      <div class="admin-card" style="margin-bottom:1.5rem;">
        <div class="admin-card-header"><h5><i class="fas fa-globe fa-sm" style="color:var(--admin-accent);margin-right:.5rem;"></i>General Settings</h5></div>
        <div class="admin-card-body">
          <div class="form-grid-2">
            <div class="admin-form-group"><label class="admin-label">Site Name</label><input type="text" name="site_name" class="admin-input" value="<?= h($get('site_name','Clayora')) ?>"></div>
            <div class="admin-form-group"><label class="admin-label">Site URL</label><input type="url" name="site_url" class="admin-input" value="<?= h($get('site_url','http://localhost/Clayora')) ?>"></div>
            <div class="admin-form-group"><label class="admin-label">Contact Email</label><input type="email" name="contact_email" class="admin-input" value="<?= h($get('contact_email','hello@clayora.com')) ?>"></div>
            <div class="admin-form-group"><label class="admin-label">Contact Phone</label><input type="text" name="contact_phone" class="admin-input" value="<?= h($get('contact_phone','+91 98765 43210')) ?>"></div>
          </div>
          <div class="admin-form-group"><label class="admin-label">Site Address</label><textarea name="site_address" class="admin-textarea" rows="2"><?= h($get('site_address')) ?></textarea></div>
        </div>
      </div>

      <!-- Payments -->
      <div class="admin-card" style="margin-bottom:1.5rem;">
        <div class="admin-card-header"><h5><i class="fas fa-credit-card fa-sm" style="color:var(--admin-accent);margin-right:.5rem;"></i>Payment Gateway</h5></div>
        <div class="admin-card-body">
          <div class="admin-form-group"><label class="admin-label">Active Gateway</label>
            <select name="payment_gateway" class="admin-select">
              <?php foreach(['razorpay'=>'Razorpay','stripe'=>'Stripe','paypal'=>'PayPal','cod'=>'Cash on Delivery'] as $k=>$v): ?>
              <option value="<?= $k ?>" <?= $get('payment_gateway')===$k?'selected':'' ?>><?= $v ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-grid-2">
            <div class="admin-form-group"><label class="admin-label">Razorpay Key ID</label><input type="text" name="razorpay_key_id" class="admin-input" value="<?= h($get('razorpay_key_id')) ?>" placeholder="rzp_live_XXXXXXXXXX"></div>
            <div class="admin-form-group"><label class="admin-label">Razorpay Key Secret</label><input type="password" name="razorpay_key_secret" class="admin-input" value="<?= h($get('razorpay_key_secret')) ?>" placeholder="••••••••"></div>
            <div class="admin-form-group"><label class="admin-label">Stripe Publishable Key</label><input type="text" name="stripe_pub_key" class="admin-input" value="<?= h($get('stripe_pub_key')) ?>" placeholder="pk_live_XXXXXXXXXX"></div>
            <div class="admin-form-group"><label class="admin-label">Stripe Secret Key</label><input type="password" name="stripe_secret_key" class="admin-input" value="<?= h($get('stripe_secret_key')) ?>" placeholder="sk_live_XXXXXXXXXX"></div>
            <div class="admin-form-group"><label class="admin-label">PayPal Client ID</label><input type="text" name="paypal_client_id" class="admin-input" value="<?= h($get('paypal_client_id')) ?>"></div>
          </div>
        </div>
      </div>

      <!-- Tax & Shipping -->
      <div class="admin-card" style="margin-bottom:1.5rem;">
        <div class="admin-card-header"><h5><i class="fas fa-percent fa-sm" style="color:var(--admin-accent);margin-right:.5rem;"></i>Tax & Shipping</h5></div>
        <div class="admin-card-body">
          <div class="form-grid-2">
            <div class="admin-form-group"><label class="admin-label">GST Percentage (%)</label><input type="number" name="gst_percent" class="admin-input" step="0.01" value="<?= h($get('gst_percent','18')) ?>"></div>
            <div class="admin-form-group"><label class="admin-label">Free Shipping Threshold (₹)</label><input type="number" name="free_shipping_amount" class="admin-input" value="<?= h($get('free_shipping_amount','1000')) ?>"></div>
            <div class="admin-form-group"><label class="admin-label">Flat Shipping Rate (₹)</label><input type="number" name="flat_shipping_rate" class="admin-input" value="<?= h($get('flat_shipping_rate','80')) ?>"></div>
          </div>
        </div>
      </div>

      <!-- Email / SMTP -->
      <div class="admin-card" style="margin-bottom:1.5rem;">
        <div class="admin-card-header"><h5><i class="fas fa-envelope fa-sm" style="color:var(--admin-accent);margin-right:.5rem;"></i>Email (SMTP)</h5></div>
        <div class="admin-card-body">
          <div class="form-grid-2">
            <div class="admin-form-group"><label class="admin-label">SMTP Host</label><input type="text" name="smtp_host" class="admin-input" value="<?= h($get('smtp_host','smtp.gmail.com')) ?>"></div>
            <div class="admin-form-group"><label class="admin-label">SMTP Port</label><input type="number" name="smtp_port" class="admin-input" value="<?= h($get('smtp_port','587')) ?>"></div>
            <div class="admin-form-group"><label class="admin-label">SMTP Username</label><input type="text" name="smtp_user" class="admin-input" value="<?= h($get('smtp_user')) ?>"></div>
            <div class="admin-form-group"><label class="admin-label">SMTP Password</label><input type="password" name="smtp_pass" class="admin-input" placeholder="••••••••"></div>
          </div>
        </div>
      </div>

      <button type="submit" class="admin-btn admin-btn-primary"><i class="fas fa-save"></i> Save All Settings</button>
    </form>
  </div>
</main>
<script src="../js/admin.js"></script></body></html>
