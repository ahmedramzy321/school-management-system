import './bootstrap.js';

// Sidebar toggle (mobile)
document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('[data-sidebar-toggle]');
    const sidebar = document.querySelector('.sidebar');
    toggle?.addEventListener('click', () => sidebar?.classList.toggle('open'));

    // Animate stat numbers
    document.querySelectorAll('.stat .value[data-count]').forEach(el => {
        const target = parseFloat(el.dataset.count) || 0;
        let n = 0; const step = Math.max(1, target / 40);
        const id = setInterval(() => {
            n += step;
            if (n >= target) { el.textContent = formatNumber(target); clearInterval(id); }
            else el.textContent = formatNumber(Math.round(n));
        }, 24);
    });

    // Delete confirm
    document.querySelectorAll('form[data-confirm]').forEach(form => {
        form.addEventListener('submit', (e) => {
            if (!confirm(form.dataset.confirm)) e.preventDefault();
        });
    });
});

export function toast(message, type = 'success') {
    let stack = document.querySelector('.toast-stack');
    if (!stack) { stack = document.createElement('div'); stack.className = 'toast-stack'; document.body.appendChild(stack); }
    const t = document.createElement('div');
    t.className = `toast ${type}`; t.textContent = message;
    stack.appendChild(t);
    setTimeout(() => t.remove(), 4000);
}

export async function ajaxJson(url, options = {}) {
    const opts = { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', ...(options.headers || {}) }, ...options };
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    if (csrf) opts.headers['X-CSRF-TOKEN'] = csrf;
    if (opts.body && typeof opts.body !== 'string' && !(opts.body instanceof FormData)) {
        opts.headers['Content-Type'] = 'application/json';
        opts.body = JSON.stringify(opts.body);
    }
    const res = await fetch(url, opts);
    const data = await res.json().catch(() => ({}));
    if (!res.ok) throw Object.assign(new Error(data.message || 'Request failed'), { data, status: res.status });
    return data;
}

function formatNumber(n) { return n.toLocaleString(); }

window.SMS = { toast, ajaxJson };
