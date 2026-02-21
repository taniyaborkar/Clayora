<?php
$page_title = 'Your Cart';
require_once 'config/constants.php';
require_once 'config/db.php';
$cart_items = get_cart_items();
$subtotal   = get_cart_total();
require_once 'includes/header.php';
?>

<div class="cart-wrap">
  <div class="container">
    <h1 class="fade-up" style="font-size:clamp(1.6rem,3vw,2.2rem);margin-bottom:.4rem;">Shopping Cart</h1>
    <p class="fade-up" style="font-size:.88rem;color:var(--text-light);margin-bottom:2rem;"><?= count($cart_items) ?> item<?= count($cart_items)!==1?'s':'' ?> in your cart</p>

    <?php if (empty($cart_items)): ?>
    <div class="empty-state fade-up" style="padding:6rem 1rem;">
      <div class="empty-icon"><i class="fas fa-shopping-bag"></i></div>
      <h3 class="empty-title">Your cart is empty</h3>
      <p>Looks like you haven't added any pieces yet.</p>
      <a href="products.php" class="btn btn-primary mt-3"><i class="fas fa-store"></i> Browse Products</a>
    </div>
    <?php else: ?>
    <div class="cart-grid fade-up">
      <!-- Cart Items -->
      <div>
        <div class="cart-items-list">
          <?php foreach ($cart_items as $pid => $item): ?>
          <div class="cart-item" data-product="<?= (int)$pid ?>">
            <img class="cart-item-img" src="<?= SITE_URL ?>/<?= h($item['image'] ?? 'assets/img/placeholder.jpg') ?>" alt="<?= h($item['title']) ?>">
            <div class="cart-item-info">
              <div class="cart-item-title"><?= h($item['title']) ?></div>
              <div class="cart-item-cat" style="color:var(--color-accent);font-size:.75rem;">Handcrafted Ceramic</div>
              <div class="qty-control" style="margin-top:.5rem;">
                <button class="qty-btn" data-action="minus">−</button>
                <span class="qty-num"><?= (int)$item['quantity'] ?></span>
                <button class="qty-btn" data-action="plus">+</button>
              </div>
            </div>
            <div class="cart-item-price"><?= format_price($item['price'] * $item['quantity']) ?></div>
            <button class="cart-remove" title="Remove"><i class="fas fa-times"></i></button>
          </div>
          <?php endforeach; ?>
        </div>
        <a href="products.php" class="btn btn-secondary mt-2"><i class="fas fa-arrow-left"></i> Continue Shopping</a>
      </div>

      <!-- Order Summary -->
      <div class="order-summary-card">
        <h4>Order Summary</h4>
        <div class="summary-row"><span>Subtotal</span><span id="summarySubtotal"><?= format_price($subtotal) ?></span></div>
        <div class="summary-row"><span>Shipping</span><span style="color:#27ae60"><?= $subtotal >= 1000 ? 'Free' : format_price(80) ?></span></div>
        <div class="summary-row total">
          <span>Total</span>
          <span id="summaryTotal"><?= format_price($subtotal + ($subtotal >= 1000 ? 0 : 80)) ?></span>
        </div>
        <a href="checkout.php" class="btn btn-primary btn-full mt-3">
          <i class="fas fa-lock"></i> Proceed to Checkout
        </a>
        <div style="display:flex;align-items:center;justify-content:center;gap:.4rem;margin-top:.8rem;font-size:.75rem;color:var(--text-light);">
          <i class="fas fa-shield-alt"></i> Secure 256-bit SSL Checkout
        </div>
        <!-- Accepted payments -->
        <div style="display:flex;gap:.6rem;justify-content:center;margin-top:1rem;opacity:.6;font-size:.7rem;align-items:center;">
          <i class="fab fa-cc-visa fa-lg"></i>
          <i class="fab fa-cc-mastercard fa-lg"></i>
          <i class="fab fa-cc-paypal fa-lg"></i>
          <span>UPI</span>
        </div>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
