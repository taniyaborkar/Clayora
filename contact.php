<?php
$page_title = 'Contact Us';
require_once 'config/constants.php';
require_once 'config/db.php';
require_once 'includes/header.php';
?>

<div class="contact-wrap">
  <div class="container">
    <div class="section-header fade-up" style="text-align:left;margin-bottom:2.5rem;">
      <span class="section-label">Get in Touch</span>
      <h1 style="font-size:clamp(2rem,4vw,2.8rem);">We'd Love to Hear<br>from You</h1>
      <p style="max-width:460px;margin:0;">Whether you have a question about a product, an order, or just want to say hello — our team is here to help.</p>
    </div>

    <div class="contact-grid fade-up">
      <!-- Info -->
      <div class="contact-info-card">
        <h4 style="margin-bottom:1.5rem;">Contact Information</h4>
        <?php $info = [
          ['fas fa-envelope','Email Us','hello@clayora.com'],
          ['fas fa-phone','Call Us','+91 98765 43210'],
          ['fas fa-map-marker-alt','Studio Address','12, Artisan Lane, Bandra West, Mumbai – 400050'],
          ['fas fa-clock','Studio Hours','Mon–Sat: 10 AM – 6 PM IST'],
        ]; foreach ($info as [$icon,$label,$val]): ?>
        <div class="contact-info-item">
          <div class="contact-icon"><i class="<?= $icon ?>"></i></div>
          <div>
            <div style="font-size:.78rem;font-weight:600;text-transform:uppercase;letter-spacing:.08em;color:var(--text-light);margin-bottom:.2rem;"><?= $label ?></div>
            <div style="font-size:.9rem;color:var(--text-dark);"><?= h($val) ?></div>
          </div>
        </div>
        <?php endforeach; ?>
        <div style="margin-top:1.5rem;padding-top:1.2rem;border-top:1px solid var(--border-color);">
          <div style="font-size:.78rem;font-weight:600;text-transform:uppercase;letter-spacing:.08em;color:var(--text-light);margin-bottom:.8rem;">Follow Us</div>
          <div style="display:flex;gap:.6rem;">
            <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
            <a href="#" class="social-link"><i class="fab fa-pinterest"></i></a>
            <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
          </div>
        </div>
      </div>

      <!-- Form -->
      <div class="contact-form-card">
        <h4 style="margin-bottom:1.5rem;">Send a Message</h4>
        <?php $flash = get_flash('msg'); if ($flash): ?>
        <div class="alert alert-<?= h(get_flash('msg_type') ?: 'success') ?>"><?= h($flash) ?></div>
        <?php endif; ?>
        <form method="post" action="api/contact.php">
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
            <div class="form-group"><label class="form-label">Your Name *</label><input type="text" name="name" class="form-control" placeholder="Full name" required <?= is_logged_in() ? 'value="'.h($_SESSION['name']).'"' : '' ?>></div>
            <div class="form-group"><label class="form-label">Email Address *</label><input type="email" name="email" class="form-control" placeholder="you@email.com" required <?= is_logged_in() ? 'value="'.h($_SESSION['email']).'"' : '' ?>></div>
          </div>
          <div class="form-group">
            <label class="form-label">Subject</label>
            <select name="subject" class="form-control">
              <option>General Enquiry</option>
              <option>Order / Tracking</option>
              <option>Return / Refund</option>
              <option>Product Question</option>
              <option>Wholesale Enquiry</option>
              <option>Other</option>
            </select>
          </div>
          <div class="form-group"><label class="form-label">Message *</label><textarea name="message" class="form-control" rows="5" placeholder="Tell us how we can help..." required></textarea></div>
          <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Send Message</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
