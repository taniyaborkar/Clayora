<?php
$page_title = 'Checkout';
require_once 'config/constants.php';
require_once 'config/db.php';
require_login();

$cart_items = get_cart_items();
if (empty($cart_items)) { header('Location: cart.php'); exit; }

$subtotal     = get_cart_total();
$gst_pct      = (float)get_setting('gst_percent','18');
$shipping     = $subtotal >= 1000 ? 0 : 80;
$payment_gw   = get_setting('payment_gateway','razorpay');
$user         = db_fetch_one("SELECT * FROM users WHERE id=?", [$_SESSION['user_id']]);
require_once 'includes/header.php';
?>

<div class="checkout-wrap">
  <div class="container">
    <h1 class="fade-up" style="font-size:clamp(1.6rem,3vw,2.2rem);margin-bottom:2rem;">Checkout</h1>

    <div class="checkout-grid">
      <!-- Left: Forms -->
      <div>
        <!-- Billing Details -->
        <div class="checkout-section fade-up">
          <h4><i class="fas fa-user fa-sm" style="color:var(--color-accent);margin-right:.5rem;"></i>Billing Details</h4>
          <div class="form-grid-2" style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
            <div class="form-group"><label class="form-label">Full Name *</label><input type="text" class="form-control" id="billingName" placeholder="Your name" value="<?= h($user['name']) ?>" required></div>
            <div class="form-group"><label class="form-label">Email *</label><input type="email" class="form-control" id="billingEmail" placeholder="you@email.com" value="<?= h($user['email']) ?>" required></div>
            <div class="form-group"><label class="form-label">Phone</label><input type="tel" class="form-control" id="billingPhone" placeholder="+91 XXXXX XXXXX"></div>
            <div class="form-group"><label class="form-label">City</label><input type="text" class="form-control" id="billingCity" placeholder="Mumbai"></div>
          </div>
          <div class="form-group"><label class="form-label">Address</label><input type="text" class="form-control" id="billingAddress" placeholder="Street, Area, Pincode"></div>
          <div class="form-group"><label class="form-label">Order Notes (optional)</label><textarea class="form-control" id="orderNotes" rows="2" placeholder="Any special instructions..."></textarea></div>
        </div>

        <!-- Payment Method -->
        <div class="checkout-section fade-up delay-1">
          <h4><i class="fas fa-credit-card fa-sm" style="color:var(--color-accent);margin-right:.5rem;"></i>Payment Method</h4>
          <div class="payment-options">
            <label class="payment-option selected" id="optRazorpay">
              <input type="radio" name="payment" value="razorpay" checked>
              <span class="payment-logo">💳</span>
              <div>
                <div class="payment-label">Razorpay</div>
                <div style="font-size:.75rem;color:var(--text-light);">Credit / Debit Card, UPI, Net Banking, Wallets</div>
              </div>
            </label>
            <label class="payment-option" id="optStripe">
              <input type="radio" name="payment" value="stripe">
              <span class="payment-logo">🏦</span>
              <div>
                <div class="payment-label">Stripe</div>
                <div style="font-size:.75rem;color:var(--text-light);">International cards accepted</div>
              </div>
            </label>
            <label class="payment-option" id="optPaypal">
              <input type="radio" name="payment" value="paypal">
              <span class="payment-logo">🅿</span>
              <div>
                <div class="payment-label">PayPal</div>
                <div style="font-size:.75rem;color:var(--text-light);">Pay via your PayPal account</div>
              </div>
            </label>
            <label class="payment-option" id="optCOD">
              <input type="radio" name="payment" value="cod">
              <span class="payment-logo">💵</span>
              <div>
                <div class="payment-label">Cash on Delivery</div>
                <div style="font-size:.75rem;color:var(--text-light);">Pay when your order arrives</div>
              </div>
            </label>
          </div>
        </div>
      </div>

      <!-- Right: Order Summary -->
      <div>
        <div class="order-summary-card fade-up delay-2">
          <h4>Your Order</h4>
          <?php foreach ($cart_items as $item): ?>
          <div style="display:flex;gap:.8rem;align-items:center;padding:.7rem 0;border-bottom:1px solid var(--border-color);">
            <img src="<?= SITE_URL ?>/<?= h($item['image'] ?? 'assets/img/placeholder.jpg') ?>" style="width:50px;height:50px;border-radius:8px;object-fit:cover;" alt="">
            <div style="flex:1;">
              <div style="font-size:.85rem;font-weight:500;color:var(--text-dark)"><?= h($item['title']) ?></div>
              <div style="font-size:.75rem;color:var(--text-light)">Qty: <?= (int)$item['quantity'] ?></div>
            </div>
            <span style="font-weight:600;font-size:.9rem"><?= format_price($item['price'] * $item['quantity']) ?></span>
          </div>
          <?php endforeach; ?>

          <!-- Coupon -->
          <div class="coupon-row" style="margin:1rem 0;">
            <input type="text" class="form-control" id="couponInput" placeholder="Coupon code">
            <button class="btn btn-outline btn-sm" onclick="applyCoupon()">Apply</button>
          </div>
          <div id="couponMsg" style="font-size:.8rem;margin-bottom:.5rem;"></div>
          <input type="hidden" id="couponId" value="">
          <input type="hidden" id="discountAmt" value="0">

          <div class="summary-row"><span>Subtotal</span><span><?= format_price($subtotal) ?></span></div>
          <div id="discountRow" class="summary-row" style="display:none;color:#27ae60"><span>Discount</span><span id="discountDisplay">-₹0</span></div>
          <div class="summary-row"><span>Shipping</span><span><?= $shipping === 0 ? '<span style="color:#27ae60">Free</span>' : format_price($shipping) ?></span></div>
          <div class="summary-row"><span>GST (<?= $gst_pct ?>%)</span><span id="taxDisplay"><?= format_price(round(($subtotal + $shipping) * $gst_pct / 100, 2)) ?></span></div>
          <div class="summary-row total"><span>Total</span><span id="grandTotal"><?= format_price(round(($subtotal + $shipping) * (1 + $gst_pct/100), 2)) ?></span></div>

          <button class="btn btn-primary btn-full mt-3" id="placeOrderBtn" onclick="placeOrder()">
            <i class="fas fa-lock"></i> Place Order
          </button>
          <p style="font-size:.72rem;text-align:center;color:var(--text-light);margin-top:.6rem;">
            <i class="fas fa-shield-alt"></i> Secured by SSL · 256-bit Encryption
          </p>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
// Payment option visual toggle
document.querySelectorAll('.payment-option').forEach(opt => {
  opt.addEventListener('click', () => {
    document.querySelectorAll('.payment-option').forEach(o => o.classList.remove('selected'));
    opt.classList.add('selected');
  });
});

const SUBTOTAL   = <?= $subtotal ?>;
const SHIPPING   = <?= $shipping ?>;
const GST_PCT    = <?= $gst_pct ?>;

function applyCoupon() {
  const code = document.getElementById('couponInput').value.trim();
  if (!code) return showToast('Enter a coupon code.', 'warning');
  fetch('api/coupon.php', {
    method: 'POST',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify({action:'validate', code, order_total: SUBTOTAL})
  }).then(r=>r.json()).then(data => {
    const msg = document.getElementById('couponMsg');
    if (data.success) {
      msg.innerHTML = '<span style="color:#27ae60">✓ ' + data.message + '</span>';
      document.getElementById('couponId').value    = data.coupon_id;
      document.getElementById('discountAmt').value = data.discount;
      document.getElementById('discountRow').style.display = 'flex';
      document.getElementById('discountDisplay').textContent = '-₹' + data.discount.toFixed(2);
      recalcTotal(data.discount);
    } else {
      msg.innerHTML = '<span style="color:#e74c3c">✕ ' + data.message + '</span>';
      resetDiscount();
    }
  });
}

function recalcTotal(discount) {
  const taxable = Math.max(0, SUBTOTAL - discount) + SHIPPING;
  const tax     = +(taxable * GST_PCT / 100).toFixed(2);
  const total   = +(taxable + tax).toFixed(2);
  document.getElementById('taxDisplay').textContent  = '₹' + tax.toFixed(2);
  document.getElementById('grandTotal').textContent  = '₹' + total.toFixed(2);
}

function resetDiscount() {
  document.getElementById('couponId').value    = '';
  document.getElementById('discountAmt').value = 0;
  document.getElementById('discountRow').style.display = 'none';
  recalcTotal(0);
}

function placeOrder() {
  const name  = document.getElementById('billingName').value.trim();
  const email = document.getElementById('billingEmail').value.trim();
  if (!name || !email) { showToast('Please fill billing name and email.', 'warning'); return; }
  const btn = document.getElementById('placeOrderBtn');
  btn.disabled = true;
  btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';

  const gateway = document.querySelector('input[name="payment"]:checked')?.value || 'razorpay';
  const discount = parseFloat(document.getElementById('discountAmt').value) || 0;
  const coupon   = parseInt(document.getElementById('couponId').value) || 0;

  fetch('api/checkout.php', {
    method: 'POST',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify({
      action: 'create_order',
      billing_name: name, billing_email: email,
      billing_phone: document.getElementById('billingPhone').value,
      billing_address: document.getElementById('billingAddress').value,
      notes: document.getElementById('orderNotes').value,
      payment_gateway: gateway,
      discount_amount: discount,
      coupon_id: coupon
    })
  }).then(r=>r.json()).then(data => {
    if (data.success) {
      // Simulate payment confirmation (in real app, open Razorpay/Stripe SDK)
      showToast('🎉 Order placed successfully!', 'success');
      setTimeout(() => { window.location.href = 'orders.php?placed=1&order=' + data.order_id; }, 1200);
    } else {
      showToast(data.message || 'Order failed.','error');
      btn.disabled = false;
      btn.innerHTML = '<i class="fas fa-lock"></i> Place Order';
    }
  }).catch(() => {
    showToast('Network error. Please try again.', 'error');
    btn.disabled = false;
    btn.innerHTML = '<i class="fas fa-lock"></i> Place Order';
  });
}
</script>

<?php require_once 'includes/footer.php'; ?>
