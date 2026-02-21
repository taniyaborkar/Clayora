/* ============================================================
   CLAYORA – Admin JavaScript
   ============================================================ */
'use strict';

// ── Sidebar Toggle (mobile) ────────────────────────────────
const sidebarToggle = document.querySelector('.admin-sidebar-toggle');
const adminSidebar = document.querySelector('.admin-sidebar');
sidebarToggle?.addEventListener('click', () => {
    adminSidebar?.classList.toggle('open');
});

// ── Dark / Light Mode ──────────────────────────────────────
const saved = localStorage.getItem('clayora-theme') || 'light';
document.documentElement.setAttribute('data-theme', saved);

document.querySelectorAll('.theme-toggle').forEach(btn => {
    const icon = btn.querySelector('i');
    icon && (icon.className = saved === 'dark' ? 'fas fa-sun' : 'fas fa-moon');
    btn.addEventListener('click', () => {
        const cur = document.documentElement.getAttribute('data-theme');
        const next = cur === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', next);
        localStorage.setItem('clayora-theme', next);
        document.querySelectorAll('.theme-toggle i').forEach(i => {
            i.className = next === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
        });
    });
});

// ── Confirm Delete ─────────────────────────────────────────
document.addEventListener('click', e => {
    const btn = e.target.closest('[data-confirm]');
    if (!btn) return;
    const msg = btn.dataset.confirm || 'Are you sure?';
    if (!confirm(msg)) e.preventDefault();
});

// ── Flash message auto-hide ────────────────────────────────
document.querySelectorAll('.alert').forEach(el => {
    setTimeout(() => el.style.opacity = '0', 3500);
    setTimeout(() => el.remove(), 4000);
});

// ── Image preview on file upload ──────────────────────────
document.querySelectorAll('[data-img-preview]').forEach(input => {
    input.addEventListener('change', e => {
        const target = document.querySelector(input.dataset.imgPreview);
        if (!target) return;
        const file = e.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = ev => { target.src = ev.target.result; };
        reader.readAsDataURL(file);
    });
});

// ── Tab switching ──────────────────────────────────────────
document.querySelectorAll('[data-tab]').forEach(tab => {
    tab.addEventListener('click', () => {
        const group = tab.dataset.tab;
        document.querySelectorAll(`[data-tab="${group}"]`).forEach(t => t.classList.remove('active'));
        document.querySelectorAll(`[data-panel="${group}"]`).forEach(p => p.classList.remove('active'));
        tab.classList.add('active');
        const panel = document.querySelector(`[data-panel="${tab.dataset.tabTarget}"]`);
        panel?.classList.add('active');
    });
});

// ── Toast ──────────────────────────────────────────────────
window.showToast = function (msg, type = 'success') {
    let container = document.querySelector('.toast-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container';
        Object.assign(container.style, {
            position: 'fixed', bottom: '24px', right: '24px',
            zIndex: 9999, display: 'flex', flexDirection: 'column', gap: '0.75rem'
        });
        document.body.appendChild(container);
    }
    const icons = { success: '✓', error: '✕', info: 'ℹ', warning: '⚠' };
    const toast = document.createElement('div');
    toast.style.cssText = 'background:#fff;padding:1rem 1.3rem;border-radius:10px;box-shadow:0 6px 24px rgba(0,0,0,.12);display:flex;align-items:center;gap:.75rem;min-width:260px;animation:slideIn .3s ease;border-left:3px solid #C08A6A;';
    toast.innerHTML = `<span>${icons[type] || icons.success}</span><span style="flex:1;font-size:.88rem">${msg}</span><button onclick="this.parentElement.remove()" style="background:none;border:none;cursor:pointer;font-size:1rem">×</button>`;
    container.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
};
