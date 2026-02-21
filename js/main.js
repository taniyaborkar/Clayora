/* ============================================================
   CLAYORA – Main JavaScript
   ============================================================ */

'use strict';

// ── Dark Mode Locked (dark only) ──────────────────────────
// Always dark — theme toggle is hidden via CSS
document.documentElement.setAttribute('data-theme', 'dark');
localStorage.setItem('clayora-theme', 'dark');

function updateThemeIcons() { } // no-op kept for compatibility


// ── Navbar scroll effect ───────────────────────────────────
const navbar = document.querySelector('.navbar');
if (navbar) {
    window.addEventListener('scroll', () => {
        navbar.classList.toggle('scrolled', window.scrollY > 50);
    });
}

// ── Mobile nav drawer ─────────────────────────────────────
const hamburger = document.querySelector('.hamburger');
const mobileNav = document.querySelector('.mobile-nav');
const mobileOverlay = document.querySelector('.mobile-nav-overlay');
const mobileClose = document.querySelector('.mobile-nav-close');

function openMobileNav() {
    mobileNav?.classList.add('open');
    mobileOverlay?.classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeMobileNav() {
    mobileNav?.classList.remove('open');
    mobileOverlay?.classList.remove('open');
    document.body.style.overflow = '';
}

hamburger?.addEventListener('click', openMobileNav);
mobileClose?.addEventListener('click', closeMobileNav);
mobileOverlay?.addEventListener('click', closeMobileNav);

// ── Scroll Animations (Intersection Observer) ──────────────
const animItems = document.querySelectorAll('.fade-up, .fade-in');
if (animItems.length) {
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });
    animItems.forEach(el => observer.observe(el));
}

// ── FAQ Accordion ──────────────────────────────────────────
document.querySelectorAll('.faq-question').forEach(btn => {
    btn.addEventListener('click', () => {
        const item = btn.closest('.faq-item');
        const isOpen = item.classList.contains('open');
        document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('open'));
        if (!isOpen) item.classList.add('open');
    });
});

// ── Toast Notifications ────────────────────────────────────
function showToast(msg, type = 'success', duration = 3000) {
    let container = document.querySelector('.toast-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container';
        document.body.appendChild(container);
    }
    const icons = { success: '✓', error: '✕', info: 'ℹ', warning: '⚠' };
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.innerHTML = `
    <span class="toast-icon">${icons[type] || icons.success}</span>
    <span class="toast-msg">${msg}</span>
    <button class="toast-close" onclick="this.closest('.toast').remove()">×</button>`;
    container.appendChild(toast);
    setTimeout(() => toast.remove(), duration);
}
window.showToast = showToast;

// ── Cart Badge Update ──────────────────────────────────────
function updateCartBadge(count) {
    document.querySelectorAll('.cart-badge').forEach(badge => {
        badge.textContent = count;
        badge.style.display = count > 0 ? 'flex' : 'none';
    });
}

// ── Add to Cart (AJAX) ─────────────────────────────────────
document.addEventListener('click', e => {
    const btn = e.target.closest('[data-add-cart]');
    if (!btn) return;
    e.preventDefault();
    const productId = btn.dataset.addCart;
    fetch('api/cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'add', product_id: productId, quantity: 1 })
    })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                updateCartBadge(data.cart_count);
                showToast('Added to cart!', 'success');
            } else {
                showToast(data.message || 'Could not add to cart.', 'error');
            }
        })
        .catch(() => showToast('Network error.', 'error'));
});

// ── Wishlist toggle ────────────────────────────────────────
document.addEventListener('click', e => {
    const btn = e.target.closest('[data-wishlist]');
    if (!btn) return;
    e.preventDefault();
    const icon = btn.querySelector('i');
    if (icon) {
        icon.classList.toggle('fas');
        icon.classList.toggle('far');
        const isAdded = icon.classList.contains('fas');
        showToast(isAdded ? 'Added to wishlist!' : 'Removed from wishlist', isAdded ? 'success' : 'info');
    }
});

// ── Quantity Controls (Cart page) ──────────────────────────
document.addEventListener('click', e => {
    if (e.target.closest('.qty-btn')) {
        const btn = e.target.closest('.qty-btn');
        const wrap = btn.closest('.qty-control');
        const num = wrap.querySelector('.qty-num');
        if (!num) return;
        let val = parseInt(num.textContent);
        const action = btn.dataset.action;
        if (action === 'plus') val = Math.min(val + 1, 99);
        if (action === 'minus') val = Math.max(val - 1, 1);
        num.textContent = val;

        const itemEl = btn.closest('.cart-item');
        const productId = itemEl?.dataset.product;
        if (productId) cartUpdateQty(productId, val);
    }
});

function cartUpdateQty(productId, qty) {
    fetch('api/cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'update', product_id: productId, quantity: qty })
    })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                updateCartBadge(data.cart_count);
                if (typeof refreshCartTotals === 'function') refreshCartTotals(data);
            }
        });
}

// ── Remove from Cart ───────────────────────────────────────
document.addEventListener('click', e => {
    const btn = e.target.closest('.cart-remove');
    if (!btn) return;
    const itemEl = btn.closest('.cart-item');
    const productId = itemEl?.dataset.product;
    if (!productId) return;
    fetch('api/cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'remove', product_id: productId })
    })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                itemEl.style.opacity = '0';
                setTimeout(() => itemEl.remove(), 300);
                updateCartBadge(data.cart_count);
                showToast('Item removed.', 'info');
                if (data.cart_count === 0) {
                    const list = document.querySelector('.cart-items-list');
                    if (list) list.innerHTML = '<div class="empty-state"><div class="empty-icon">🛒</div><h3 class="empty-title">Your cart is empty</h3><a href="products.php" class="btn btn-primary mt-3">Browse Products</a></div>';
                }
            }
        });
});

// ── Product Detail Gallery ─────────────────────────────────
document.querySelectorAll('.detail-thumb').forEach(thumb => {
    thumb.addEventListener('click', () => {
        const mainImg = document.querySelector('.detail-main-img');
        if (mainImg) mainImg.src = thumb.src;
        document.querySelectorAll('.detail-thumb').forEach(t => t.classList.remove('active'));
        thumb.classList.add('active');
    });
});

// ── Active Nav Link ────────────────────────────────────────
(function markActiveNav() {
    const path = location.pathname.split('/').pop() || 'index.php';
    document.querySelectorAll('.nav-links a, .mobile-nav a, .bottom-nav-item').forEach(link => {
        const href = link.getAttribute('href')?.split('/').pop();
        if (href === path) link.classList.add('active');
    });
})();

// ── Initialize cart badge on page load ────────────────────
fetch('api/cart.php?action=count')
    .then(r => r.json())
    .then(data => { if (data.count !== undefined) updateCartBadge(data.count); })
    .catch(() => { });
