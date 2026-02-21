<?php
$page_title = 'Frequently Asked Questions';
require_once 'config/constants.php';
require_once 'config/db.php';
$faqs = db_fetch_all("SELECT * FROM faqs WHERE is_active=1 ORDER BY sort_order");
require_once 'includes/header.php';
?>

<div style="padding:120px 0 80px;min-height:100vh;">
  <div class="container">
    <div class="section-header fade-up">
      <span class="section-label">Help Center</span>
      <h1 style="font-size:clamp(2rem,4vw,2.8rem);">Frequently Asked Questions</h1>
      <p style="max-width:560px;margin:0 auto 3rem;">Find answers to the most common questions about Clayora products, orders, shipping and more.</p>
    </div>

    <div class="faq-list fade-up">
      <?php foreach ($faqs as $faq): ?>
      <div class="faq-item">
        <button class="faq-question">
          <?= h($faq['question']) ?>
          <span class="faq-icon"><i class="fas fa-plus"></i></span>
        </button>
        <div class="faq-answer"><p><?= h($faq['answer']) ?></p></div>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center mt-3 fade-up" style="margin-top:3rem;padding:2.5rem;background:var(--bg-card);border-radius:var(--radius-md);box-shadow:var(--shadow-sm);">
      <h3 style="margin-bottom:.6rem;">Still have questions?</h3>
      <p style="margin-bottom:1.5rem;">Our support team is happy to help you with any question.</p>
      <a href="contact.php" class="btn btn-primary"><i class="fas fa-envelope"></i> Contact Us</a>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
