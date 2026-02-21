<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
$footer_text = get_setting('footer_text', '© 2025 Clayora. All rights reserved.');
$faqs = db_fetch_all("SELECT * FROM faqs WHERE is_active=1 ORDER BY sort_order LIMIT 4");
?>
<!-- ── Footer ── -->
<footer class="footer">
  <div class="container">
    <div class="footer-grid">

      <!-- Brand -->
      <div class="footer-brand fade-up">
        <span class="brand-name">Clay<span style="color:var(--color-accent)">ora</span></span>
        <p>Redefining modern luxury through timeless ceramic artistry. Handcrafted pots and décor that embody elegance, warmth, and refined aesthetics.</p>
        <div class="social-links">
          <a href="#" class="social-link" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          <a href="#" class="social-link" aria-label="Pinterest"><i class="fab fa-pinterest"></i></a>
          <a href="#" class="social-link" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="social-link" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
        </div>
      </div>

      <!-- Shop -->
      <div class="footer-col fade-up delay-1">
        <h5>Shop</h5>
        <ul class="footer-links">
          <li><a href="<?= SITE_URL ?>/products.php">All Products</a></li>
          <li><a href="<?= SITE_URL ?>/products.php?cat=pots-planters">Pots &amp; Planters</a></li>
          <li><a href="<?= SITE_URL ?>/products.php?cat=vases-decor">Vases &amp; Décor</a></li>
          <li><a href="<?= SITE_URL ?>/products.php?cat=tableware">Tableware</a></li>
          <li><a href="<?= SITE_URL ?>/products.php?cat=gift-sets">Gift Sets</a></li>
        </ul>
      </div>

      <!-- Help -->
      <div class="footer-col fade-up delay-2">
        <h5>Help</h5>
        <ul class="footer-links">
          <li><a href="<?= SITE_URL ?>/faq.php">FAQ</a></li>
          <li><a href="<?= SITE_URL ?>/contact.php">Contact Us</a></li>
          <li><a href="<?= SITE_URL ?>/orders.php">Track Order</a></li>
          <li><a href="#">Returns &amp; Refunds</a></li>
          <li><a href="#">Privacy Policy</a></li>
        </ul>
      </div>

      <!-- Newsletter -->
      <div class="footer-col fade-up delay-3">
        <h5>Stay Inspired</h5>
        <p style="font-size:.85rem;margin-bottom:.8rem;">Get new arrivals, stories from the studio, and exclusive offers.</p>
        <form class="newsletter-form" id="newsletterForm" onsubmit="handleNewsletter(event)">
          <input type="email" class="newsletter-input" placeholder="Your email" required>
          <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-paper-plane"></i></button>
        </form>
        <script>
          function handleNewsletter(e) {
            e.preventDefault();
            showToast('Thank you for subscribing! 🌿', 'success');
            e.target.reset();
          }
        </script>
      </div>

    </div>
  </div>

  <div class="footer-bottom">
    <div class="container" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.5rem;width:100%">
      <p><?= h($footer_text) ?></p>
      <div style="display:flex;gap:1.5rem;">
        <a href="#">Terms</a>
        <a href="#">Privacy</a>
        <a href="#">Cookies</a>
      </div>
    </div>
  </div>
</footer>

<!-- Toast container (for JS toasts) -->
<div class="toast-container" id="toastContainer"></div>

<script src="<?= SITE_URL ?>/js/main.js" defer></script>
<?php if (isset($extra_js)) echo $extra_js; ?>
</body>
</html>
