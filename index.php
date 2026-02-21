<?php
$page_title = 'Welcome';
$page_desc  = 'Luxury handcrafted ceramic pots & décor by Clayora – timeless artistry for modern living';
require_once 'config/constants.php';
require_once 'config/db.php';

$featured     = db_fetch_all("SELECT p.*, c.name AS cat_name FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE p.featured=1 AND p.status='active' ORDER BY p.created_at DESC LIMIT 6");
$testimonials = db_fetch_all("SELECT * FROM testimonials WHERE is_active=1 LIMIT 5");
$faqs         = db_fetch_all("SELECT * FROM faqs WHERE is_active=1 ORDER BY sort_order LIMIT 6");
require_once 'includes/header.php';
?>

<!-- ══════════════════════════════════════════
     HERO SECTION
══════════════════════════════════════════ -->
<section class="hero hero-centered" id="hero">
  <div class="container">
    <div class="hero-text-centered fade-up">

      <!-- Brand name: in hero, not navbar -->
      <a href="index.php" class="hero-brand-title">Clay<span>ora</span></a>

      <span class="eyebrow">Handcrafted with love</span>
      <h1 class="hero-title">
        Where Clay Meets<br><em>Timeless Elegance</em>
      </h1>
      <p class="hero-desc">
        Discover our collection of exquisitely handcrafted ceramic pots and décor — each piece a unique work of art that brings warmth, beauty, and serenity to your everyday spaces.
      </p>
      <div class="hero-stats hero-stats-centered">
        <div class="hero-stat">
          <div class="num">500+</div>
          <div class="label">Pieces Crafted</div>
        </div>
        <div class="hero-stat">
          <div class="num">4.9★</div>
          <div class="label">Customer Rating</div>
        </div>
        <div class="hero-stat">
          <div class="num">100%</div>
          <div class="label">Handmade</div>
        </div>
      </div>
    </div>
  </div>
</section>



<!-- ══════════════════════════════════════════
     FEATURED PRODUCTS
══════════════════════════════════════════ -->
<section class="section-pad" id="featured">
  <div class="container">
    <div class="section-header fade-up">
      <span class="section-label">Our Collection</span>
      <h2 class="section-title">Featured Pieces</h2>
      <p class="section-sub">Each item is individually hand-thrown by our artisans, celebrating the beauty of imperfection and handcrafted excellence.</p>
    </div>

    <div class="products-grid">
      <?php foreach ($featured as $i => $p):
        $delay = "delay-" . min($i+1, 4);
        $price = $p['sale_price'] ? format_price($p['sale_price']) : format_price($p['price']);
      ?>
      <div class="product-card fade-up <?= $delay ?>">
        <div class="product-card-img">
          <img src="<?= SITE_URL ?>/<?= h($p['cover_image'] ?? 'assets/img/placeholder.jpg') ?>" alt="<?= h($p['title']) ?>" loading="lazy">
          <?php if ($p['sale_price']): ?>
            <span class="product-badge badge-sale">Sale</span>
          <?php endif; ?>
          <div class="product-card-actions">
            <button class="card-action-btn" data-wishlist title="Wishlist"><i class="far fa-heart"></i></button>
            <a href="product-detail.php?slug=<?= urlencode($p['slug']) ?>" class="card-action-btn" title="Quick View"><i class="fas fa-eye"></i></a>
          </div>
        </div>
        <div class="product-card-body">
          <div class="product-category"><?= h($p['cat_name'] ?? 'Ceramic') ?></div>
          <h3 class="product-title"><?= h($p['title']) ?></h3>
          <p class="product-desc"><?= h($p['description']) ?></p>
          <div class="product-footer">
            <div class="product-price">
              <span class="price-current"><?= $price ?></span>
              <?php if ($p['sale_price']): ?>
                <span class="price-original"><?= format_price($p['price']) ?></span>
              <?php endif; ?>
            </div>
            <button class="add-cart-btn" data-add-cart="<?= $p['id'] ?>" title="Add to Cart">
              <i class="fas fa-plus"></i>
            </button>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center mt-3">
      <a href="products.php" class="view-all-link">View All Products <i class="fas fa-arrow-right"></i></a>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════
     BRAND VALUES BANNER
══════════════════════════════════════════ -->
<section style="background:var(--bg-subtle);padding:60px 0;">
  <div class="container">
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:2rem;text-align:center;" class="values-grid">
      <?php $values = [
        ['fas fa-hands-holding','Handmade','Each piece individually crafted by skilled artisans.'],
        ['fas fa-leaf','Eco Materials','Natural clay and lead-free, food-safe glazes.'],
        ['fas fa-box-open','Gift Ready','Beautiful packaging for every occasion.'],
        ['fas fa-undo','Easy Returns','7-day hassle-free return policy.'],
      ]; foreach($values as $i => [$icon, $title, $desc]): ?>
      <div class="fade-up delay-<?= $i+1 ?>" style="padding:1.5rem 1rem;">
        <div style="width:56px;height:56px;border-radius:14px;background:rgba(192,138,106,0.12);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;color:var(--color-accent);font-size:1.3rem;">
          <i class="<?= $icon ?>"></i>
        </div>
        <h4 style="font-size:1rem;margin-bottom:0.4rem;"><?= $title ?></h4>
        <p style="font-size:0.83rem;"><?= $desc ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<style>
@media(max-width:768px){.values-grid{grid-template-columns:repeat(2,1fr)!important}}
@media(max-width:480px){.values-grid{grid-template-columns:1fr!important}}
</style>

<!-- ══════════════════════════════════════════
     TESTIMONIALS
══════════════════════════════════════════ -->
<section class="section-pad testimonials-section">
  <div class="container">
    <div class="section-header fade-up">
      <span class="section-label">Customer Love</span>
      <h2 class="section-title">What Our Customers Say</h2>
    </div>
    <div class="testimonials-grid">
      <?php foreach (array_slice($testimonials, 0, 3) as $i => $t): ?>
      <div class="testimonial-card fade-up delay-<?= $i+1 ?>">
        <div class="testimonial-quote">"</div>
        <p class="testimonial-text"><?= h($t['message']) ?></p>
        <div class="testimonial-author">
          <div class="author-avatar"><?= strtoupper(substr($t['name'],0,1)) ?></div>
          <div>
            <div class="stars"><?= str_repeat('★',(int)$t['rating']) ?><?= str_repeat('☆',5-(int)$t['rating']) ?></div>
            <div class="author-name"><?= h($t['name']) ?></div>
            <div class="author-loc"><?= h($t['location']) ?></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════
     FAQ
══════════════════════════════════════════ -->
<section class="section-pad" style="background:var(--bg-primary);">
  <div class="container">
    <div class="section-header fade-up">
      <span class="section-label">Got Questions?</span>
      <h2 class="section-title">Frequently Asked Questions</h2>
    </div>
    <div class="faq-list fade-up">
      <?php foreach ($faqs as $faq): ?>
      <div class="faq-item">
        <button class="faq-question">
          <?= h($faq['question']) ?>
          <span class="faq-icon"><i class="fas fa-plus"></i></span>
        </button>
        <div class="faq-answer">
          <p><?= h($faq['answer']) ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-3 fade-up">
      <a href="faq.php" class="view-all-link">See all FAQs <i class="fas fa-arrow-right"></i></a>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════
     CTA BANNER
══════════════════════════════════════════ -->
<section style="background:linear-gradient(135deg,var(--color-accent) 0%,#a86b4a 100%);padding:80px 0;text-align:center;">
  <div class="container fade-up">
    <h2 style="font-family:var(--font-serif);color:#fff;font-size:clamp(1.8rem,4vw,2.6rem);margin-bottom:0.8rem;">Ready to Elevate Your Space?</h2>
    <p style="color:rgba(255,255,255,0.85);font-size:1rem;margin-bottom:2rem;max-width:480px;margin-left:auto;margin-right:auto;">Browse our full collection of handcrafted ceramics and find your perfect piece.</p>
    <a href="products.php" class="btn btn-lg" style="background:#fff;color:var(--color-accent);font-weight:600;">Shop the Collection</a>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
