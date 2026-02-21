<?php
$page_title = 'Product Detail';
require_once 'config/constants.php';
require_once 'config/db.php';

$slug = trim($_GET['slug'] ?? '');
if (!$slug) { header('Location: products.php'); exit; }

$product = db_fetch_one(
    "SELECT p.*, c.name AS cat_name, c.slug AS cat_slug FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE p.slug=? AND p.status='active'",
    [$slug]
);
if (!$product) { header('Location: products.php'); exit; }

// Increment views
db_query("UPDATE products SET views=views+1 WHERE id=?", [$product['id']]);

$images   = db_fetch_all("SELECT * FROM product_images WHERE product_id=? ORDER BY sort_order", [$product['id']]);
$related  = db_fetch_all(
    "SELECT p.*, c.name AS cat_name FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE p.category_id=? AND p.id!=? AND p.status='active' LIMIT 4",
    [$product['category_id'], $product['id']]
);

$price     = $product['sale_price'] ? (float)$product['sale_price'] : (float)$product['price'];
$save_pct  = $product['sale_price'] ? round((1 - $product['sale_price']/$product['price'])*100) : 0;
$page_title = $product['title'];
$page_desc  = substr(strip_tags($product['description']), 0, 160);
require_once 'includes/header.php';
?>

<div class="detail-wrap">
  <div class="container">

    <!-- Breadcrumb -->
    <nav class="detail-breadcrumb mb-2">
      <a href="index.php">Home</a> &rsaquo;
      <a href="products.php">Shop</a> &rsaquo;
      <?php if ($product['cat_name']): ?>
        <a href="products.php?cat=<?= h($product['cat_slug']) ?>"><?= h($product['cat_name']) ?></a> &rsaquo;
      <?php endif; ?>
      <span style="color:var(--text-dark)"><?= h($product['title']) ?></span>
    </nav>

    <div class="detail-grid">

      <!-- Gallery -->
      <div class="detail-gallery fade-in">
        <img class="detail-main-img" src="<?= SITE_URL ?>/<?= h($product['cover_image'] ?? 'assets/img/placeholder.jpg') ?>" alt="<?= h($product['title']) ?>" id="mainImg">
        <?php if ($images): ?>
        <div class="detail-thumbs">
          <img class="detail-thumb active" src="<?= SITE_URL ?>/<?= h($product['cover_image']) ?>" alt="main view">
          <?php foreach ($images as $img): ?>
          <img class="detail-thumb" src="<?= SITE_URL ?>/<?= h($img['image_path']) ?>" alt="product view">
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>

      <!-- Info -->
      <div class="detail-info fade-up">
        <div class="detail-category"><?= h($product['cat_name'] ?? 'Ceramic') ?></div>
        <h1 class="detail-title"><?= h($product['title']) ?></h1>
        <div class="detail-stars">
          <span style="color:#d4a853">★★★★★</span>
          <span style="font-size:.82rem;color:var(--text-light)">(4.9 · 42 reviews)</span>
        </div>

        <div class="detail-price-wrap">
          <span class="detail-price"><?= format_price($price) ?></span>
          <?php if ($product['sale_price']): ?>
            <span class="detail-price-orig"><?= format_price($product['price']) ?></span>
            <span class="detail-save">Save <?= $save_pct ?>%</span>
          <?php endif; ?>
        </div>

        <hr class="detail-divider">
        <p class="detail-desc"><?= nl2br(h($product['description'])) ?></p>

        <!-- Quantity -->
        <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.2rem;">
          <div class="qty-control" style="border:1.5px solid var(--border-color);border-radius:var(--radius-sm);padding:.4rem .8rem;">
            <button class="qty-btn" data-action="minus">−</button>
            <span class="qty-num" id="detailQty">1</span>
            <button class="qty-btn" data-action="plus">+</button>
          </div>
          <?php if ($product['stock'] > 0): ?>
            <span style="font-size:.8rem;color:#27ae60"><i class="fas fa-check-circle"></i> In Stock</span>
          <?php else: ?>
            <span style="font-size:.8rem;color:#e74c3c"><i class="fas fa-times-circle"></i> Out of Stock</span>
          <?php endif; ?>
        </div>

        <!-- Actions -->
        <div class="detail-actions">
          <button class="btn btn-primary btn-lg" data-add-cart="<?= $product['id'] ?>" id="addToCartBtn">
            <i class="fas fa-shopping-bag"></i> Add to Cart
          </button>
          <a href="checkout.php" class="btn btn-secondary btn-lg">
            <i class="fas fa-bolt"></i> Buy Now
          </a>
          <button class="btn btn-secondary" data-wishlist style="padding:.75rem;"><i class="far fa-heart"></i></button>
        </div>

        <hr class="detail-divider">
        <div class="detail-meta">
          <span><strong>SKU:</strong> <?= h($product['sku'] ?? 'CLY-' . str_pad($product['id'],4,'0',STR_PAD_LEFT)) ?></span>
          <span><strong>Category:</strong> <?= h($product['cat_name'] ?? '—') ?></span>
          <span><strong>Shipping:</strong> 5–7 business days</span>
          <span><strong>Material:</strong> Stoneware / Terracotta clay</span>
        </div>

        <!-- Trust badges -->
        <div style="display:flex;gap:1.2rem;flex-wrap:wrap;margin-top:1.5rem;padding-top:1.2rem;border-top:1px solid var(--border-color);">
          <?php $badges = [['fas fa-shield-alt','Secure Payment'],['fas fa-truck','Free Shipping ₹1000+'],['fas fa-undo','Easy Returns']]; foreach ($badges as [$icon,$label]): ?>
          <div style="display:flex;align-items:center;gap:.4rem;font-size:.78rem;color:var(--text-mid);">
            <i class="<?= $icon ?>" style="color:var(--color-accent);"></i> <?= $label ?>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- Related Products -->
    <?php if ($related): ?>
    <div style="margin-top:5rem;">
      <div class="section-header fade-up">
        <span class="section-label">You Might Also Like</span>
        <h2 class="section-title" style="font-size:1.8rem;">Related Products</h2>
      </div>
      <div class="products-grid" style="grid-template-columns:repeat(4,1fr)">
        <?php foreach ($related as $r):
          $rp = $r['sale_price'] ? format_price($r['sale_price']) : format_price($r['price']); ?>
        <div class="product-card fade-up">
          <div class="product-card-img">
            <a href="product-detail.php?slug=<?= urlencode($r['slug']) ?>">
              <img src="<?= SITE_URL ?>/<?= h($r['cover_image'] ?? 'assets/img/placeholder.jpg') ?>" alt="<?= h($r['title']) ?>" loading="lazy">
            </a>
            <?php if ($r['sale_price']): ?><span class="product-badge badge-sale">Sale</span><?php endif; ?>
          </div>
          <div class="product-card-body">
            <div class="product-category"><?= h($r['cat_name']) ?></div>
            <a href="product-detail.php?slug=<?= urlencode($r['slug']) ?>">
              <h3 class="product-title"><?= h($r['title']) ?></h3>
            </a>
            <div class="product-footer">
              <div class="product-price">
                <span class="price-current"><?= $rp ?></span>
                <?php if ($r['sale_price']): ?><span class="price-original"><?= format_price($r['price']) ?></span><?php endif; ?>
              </div>
              <button class="add-cart-btn" data-add-cart="<?= $r['id'] ?>"><i class="fas fa-plus"></i></button>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

  </div>
</div>

<script>
// Adjust qty for add-to-cart on this page
document.getElementById('addToCartBtn')?.addEventListener('click', function() {
  const qty = parseInt(document.getElementById('detailQty')?.textContent || 1);
  fetch('api/cart.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ action: 'add', product_id: <?= $product['id'] ?>, quantity: qty })
  }).then(r => r.json()).then(data => {
    if (data.success) { updateCartBadge(data.cart_count); showToast('Added to cart!', 'success'); }
    else showToast(data.message || 'Error', 'error');
  });
});
</script>

<?php require_once 'includes/footer.php'; ?>
