<?php
$page_title = 'Collections – Clayora';
$page_desc  = 'Browse Clayora\'s full collection of handcrafted ceramic pots, vases, tableware and gifts.';
require_once 'config/constants.php';
require_once 'config/db.php';

// Filters
$search   = trim($_GET['search'] ?? '');
$cat_slug = trim($_GET['cat'] ?? '');
$sort     = $_GET['sort'] ?? 'latest';
$min_p    = (float)($_GET['min_price'] ?? 0);
$max_p    = (float)($_GET['max_price'] ?? 99999);

$categories = db_fetch_all("SELECT * FROM categories ORDER BY name");
$cat_id = null;
if ($cat_slug) {
    $cat = db_fetch_one("SELECT id FROM categories WHERE slug=?", [$cat_slug]);
    $cat_id = $cat['id'] ?? null;
}

$where  = "p.status='active'";
$params = [];
if ($search)      { $where .= " AND (p.title LIKE ? OR p.description LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; }
if ($cat_id)      { $where .= " AND p.category_id=?"; $params[] = $cat_id; }
if ($min_p>0)     { $where .= " AND COALESCE(p.sale_price,p.price)>=?"; $params[] = $min_p; }
if ($max_p<99999) { $where .= " AND COALESCE(p.sale_price,p.price)<=?"; $params[] = $max_p; }

$order_sql = match($sort) {
    'price_asc'  => 'COALESCE(p.sale_price,p.price) ASC',
    'price_desc' => 'COALESCE(p.sale_price,p.price) DESC',
    'popular'    => 'p.sales_count DESC',
    default      => 'p.created_at DESC',
};

$products = db_fetch_all(
    "SELECT p.*, c.name AS cat_name FROM products p
     LEFT JOIN categories c ON p.category_id=c.id
     WHERE $where ORDER BY $order_sql",
    $params
);

// Attach secondary image for hover effect
foreach ($products as &$p) {
    $imgs = db_fetch_all("SELECT image_path FROM product_images WHERE product_id=? ORDER BY sort_order LIMIT 2", [$p['id']]);
    $p['hover_image'] = $imgs[1]['image_path'] ?? ($imgs[0]['image_path'] ?? null);
}
unset($p);

require_once 'includes/header.php';
?>

<!-- ══════════════════════════════════════════
     STICKY SHOP BAR (search right, hamburger left)
══════════════════════════════════════════ -->
<div class="shop-bar">
  <div class="container shop-bar-inner">

    <!-- Left: hamburger + result count -->
    <div class="shop-bar-left">
      <button class="shop-ham" id="openDrawer" aria-label="Open filters" title="Filters">
        <span></span><span></span><span></span>
      </button>
      <span class="shop-count"><?= count($products) ?> piece<?= count($products)!==1?'s':'' ?></span>
    </div>

    <!-- Right: search form -->
    <form method="get" class="shop-search-form" role="search">
      <input type="hidden" name="cat"  value="<?= h($cat_slug) ?>">
      <input type="hidden" name="sort" value="<?= h($sort) ?>">
      <div class="shop-search-pill">
        <i class="fas fa-search"></i>
        <input type="text" name="search" placeholder="Search pieces…" value="<?= h($search) ?>" aria-label="Search">
      </div>
      <button type="submit" class="shop-search-btn">Search</button>
      <?php if ($search || $cat_slug): ?>
        <a href="products.php" class="shop-clear-btn">Clear</a>
      <?php endif; ?>
    </form>

  </div>
</div>

<!-- ══════════════════════════════════════════
     FILTER DRAWER (slide from left)
══════════════════════════════════════════ -->
<div class="fd-overlay" id="fdOverlay"></div>
<aside class="fd-drawer" id="fdDrawer">
  <div class="fd-head">
    <span class="fd-head-title">Refine</span>
    <button class="fd-close" id="closeDrawer" aria-label="Close">
      <i class="fas fa-times"></i>
    </button>
  </div>
  <form method="get" id="filterForm">
    <?php if ($search): ?><input type="hidden" name="search" value="<?= h($search) ?>"><?php endif; ?>

    <div class="fd-section">
      <div class="fd-section-label">Categories</div>
      <label class="fd-row <?= !$cat_slug ? 'fd-row--active' : '' ?>">
        <input type="radio" name="cat" value="" <?= !$cat_slug?'checked':'' ?> onchange="filterForm.submit()">
        <span>All Categories</span><i class="fas fa-chevron-right"></i>
      </label>
      <?php foreach ($categories as $cat): ?>
      <label class="fd-row <?= $cat_slug===$cat['slug'] ? 'fd-row--active' : '' ?>">
        <input type="radio" name="cat" value="<?= h($cat['slug']) ?>" <?= $cat_slug===$cat['slug']?'checked':'' ?> onchange="filterForm.submit()">
        <span><?= h($cat['name']) ?></span><i class="fas fa-chevron-right"></i>
      </label>
      <?php endforeach; ?>
    </div>

    <div class="fd-section">
      <div class="fd-section-label">Sort By</div>
      <?php $sorts = ['latest'=>'Newest','popular'=>'Most Popular','price_asc'=>'Price: Low → High','price_desc'=>'Price: High → Low'];
      foreach ($sorts as $val => $label): ?>
      <label class="fd-row <?= $sort===$val ? 'fd-row--active' : '' ?>">
        <input type="radio" name="sort" value="<?= $val ?>" <?= $sort===$val?'checked':'' ?> onchange="filterForm.submit()">
        <span><?= $label ?></span><i class="fas fa-chevron-right"></i>
      </label>
      <?php endforeach; ?>
    </div>

    <div class="fd-section">
      <div class="fd-section-label">Price Range</div>
      <input type="range" class="fd-range-input" name="max_price" min="0" max="5000" step="100"
             value="<?= min($max_p,5000) ?>"
             oninput="this.nextElementSibling.textContent='Up to ₹'+this.value">
      <p class="fd-range-val">Up to ₹<?= min($max_p,5000)==99999?5000:min($max_p,5000) ?></p>
      <button type="submit" class="btn btn-primary btn-sm btn-full mt-2">Apply</button>
    </div>
  </form>
</aside>

<!-- ══════════════════════════════════════════
     MAIN CONTENT
══════════════════════════════════════════ -->
<div class="shop-wrap">
  <div class="container">

    <!-- Page Title -->
    <div class="shop-heading fade-up">
      <h1 class="shop-title">Collections</h1>
      <p class="shop-subtitle">
        <?php if ($cat_slug):
          $active_cat = array_values(array_filter($categories, fn($c)=>$c['slug']===$cat_slug));
          echo h($active_cat[0]['name'] ?? ucfirst($cat_slug));
        elseif ($search): ?>
          Results for "<?= h($search) ?>"
        <?php else: ?>
          Handcrafted ceramics, made with intention
        <?php endif; ?>
      </p>
    </div>

    <!-- Products: horizontal-scroll rows of 4 -->
    <?php if (empty($products)): ?>
    <div class="empty-state">
      <div class="empty-icon"><i class="fas fa-search"></i></div>
      <h3 class="empty-title">No pieces found</h3>
      <p>Try adjusting your filters or search terms.</p>
      <a href="products.php" class="btn btn-primary mt-3">Browse All</a>
    </div>
    <?php else:
      // Split into rows of 4
      $rows = array_chunk($products, 4);
      foreach ($rows as $rowIdx => $row): ?>
    <div class="carousel-row-wrap">
      <div class="carousel-row" id="row-<?= $rowIdx ?>">
        <?php foreach ($row as $i => $p):
          $price = $p['sale_price'] ? format_price($p['sale_price']) : format_price($p['price']);
          $cover = SITE_URL . '/' . h($p['cover_image'] ?? 'assets/img/placeholder.jpg');
          $hover = $p['hover_image'] ? SITE_URL . '/' . h($p['hover_image']) : null;
        ?>
        <article class="sc fade-up" style="animation-delay:<?= $i * 0.08 ?>s">
          <!-- Image area -->
          <div class="sc-img"
               <?php if ($hover): ?>
               data-cover="<?= $cover ?>"
               data-hover="<?= $hover ?>"
               <?php endif; ?>>
            <a href="product-detail.php?slug=<?= urlencode($p['slug']) ?>">
              <img src="<?= $cover ?>" alt="<?= h($p['title']) ?>" loading="lazy" class="sc-main-img">
            </a>
            <?php if ($p['sale_price']): ?>
              <span class="sc-badge">Sale</span>
            <?php endif; ?>
            <div class="sc-actions">
              <button class="card-action-btn" data-wishlist title="Wishlist"><i class="far fa-heart"></i></button>
              <a href="product-detail.php?slug=<?= urlencode($p['slug']) ?>" class="card-action-btn" title="Quick view"><i class="fas fa-eye"></i></a>
            </div>
          </div>
          <!-- Body -->
          <div class="sc-body">
            <div class="sc-cat"><?= h($p['cat_name'] ?? 'Ceramic') ?></div>
            <a href="product-detail.php?slug=<?= urlencode($p['slug']) ?>">
              <h3 class="sc-title"><?= h($p['title']) ?></h3>
            </a>
            <p class="sc-desc"><?= h($p['description']) ?></p>
            <div class="sc-footer">
              <div class="sc-price">
                <span class="price-current"><?= $price ?></span>
                <?php if ($p['sale_price']): ?>
                  <span class="price-original"><?= format_price($p['price']) ?></span>
                <?php endif; ?>
              </div>
              <button class="add-cart-btn" data-add-cart="<?= $p['id'] ?>" title="Add to cart">
                <i class="fas fa-plus"></i>
              </button>
            </div>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
      <!-- Carousel arrows (only if > 3 cards) -->
      <?php if (count($row) >= 3): ?>
      <button class="carousel-arrow carousel-prev" onclick="scrollRow('row-<?= $rowIdx ?>',-1)" aria-label="Previous">
        <i class="fas fa-chevron-left"></i>
      </button>
      <button class="carousel-arrow carousel-next" onclick="scrollRow('row-<?= $rowIdx ?>',1)" aria-label="Next">
        <i class="fas fa-chevron-right"></i>
      </button>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>

  </div>
</div>

<script>
// ── Filter drawer ────────────────────────────────
const fdOverlay = document.getElementById('fdOverlay');
const fdDrawer  = document.getElementById('fdDrawer');
function openFD()  { fdDrawer.classList.add('open'); fdOverlay.classList.add('open'); document.body.style.overflow='hidden'; }
function closeFD() { fdDrawer.classList.remove('open'); fdOverlay.classList.remove('open'); document.body.style.overflow=''; }
document.getElementById('openDrawer').addEventListener('click', openFD);
document.getElementById('closeDrawer').addEventListener('click', closeFD);
fdOverlay.addEventListener('click', closeFD);

// ── Carousel scroll ──────────────────────────────
function scrollRow(id, dir) {
  const row = document.getElementById(id);
  if (!row) return;
  const card = row.querySelector('.sc');
  const amt  = card ? card.offsetWidth + 20 : 300;
  row.scrollBy({ left: dir * amt * 2, behavior: 'smooth' });
}

// ── Multi-image hover ────────────────────────────
document.querySelectorAll('.sc-img[data-hover]').forEach(wrap => {
  const img   = wrap.querySelector('.sc-main-img');
  const cover = wrap.dataset.cover;
  const hover = wrap.dataset.hover;
  wrap.addEventListener('mouseenter', () => { img.src = hover; });
  wrap.addEventListener('mouseleave', () => { img.src = cover; });
});
</script>

<?php require_once 'includes/footer.php'; ?>
