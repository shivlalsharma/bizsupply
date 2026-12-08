import './bootstrap';
import { createIcons, icons } from 'lucide';
import Chart from 'chart.js/auto';

window.Chart = Chart;
window.refreshIcons = () => createIcons({ icons });

const getCsrfToken = () =>
    document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

/**
 * Global Toast Notification Helper
 */
window.showToast = (message, type = 'success') => {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const palette = {
        success: 'bg-emerald-700 text-white border-emerald-800',
        error: 'bg-rose-700 text-white border-rose-800',
        info: 'bg-slate-900 text-white border-slate-950',
    };

    const toast = document.createElement('div');
    toast.className = `flex items-center gap-3 px-4 py-3 rounded-xl shadow-lg border text-sm font-medium transition-all duration-300 transform translate-y-2 opacity-0 ${palette[type] || palette.info}`;
    toast.innerHTML = `
        <span class="flex-1">${escapeHtml(message)}</span>
        <button type="button" class="opacity-80 hover:opacity-100 text-xs font-bold" onclick="this.parentElement.remove()">✕</button>
    `;

    container.appendChild(toast);
    requestAnimationFrame(() => {
        toast.classList.remove('translate-y-2', 'opacity-0');
    });

    setTimeout(() => {
        toast.classList.add('opacity-0', 'translate-y-2');
        setTimeout(() => toast.remove(), 300);
    }, 4500);
};

function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str ?? '';
    return div.innerHTML;
}

/**
 * Unified Fetch API AJAX Client with CSRF, loading state & duplicate-submit guard
 */
window.bizAjax = async (url, options = {}) => {
    const method = (options.method || 'GET').toUpperCase();
    const headers = {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        ...(options.headers || {}),
    };

    if (method !== 'GET' && method !== 'HEAD') {
        headers['X-CSRF-TOKEN'] = getCsrfToken();
    }

    if (options.body && !(options.body instanceof FormData) && !headers['Content-Type']) {
        headers['Content-Type'] = 'application/json';
    }

    const response = await fetch(url, {
        ...options,
        method,
        headers,
    });

    const contentType = response.headers.get('content-type') || '';
    const payload = contentType.includes('application/json') ? await response.json() : { success: response.ok, message: await response.text() };

    if (!response.ok) {
        const err = new Error(payload.message || 'Request failed');
        err.status = response.status;
        err.errors = payload.errors || {};
        throw err;
    }

    return payload;
};

/**
 * Submit any form marked with [data-ajax-form] via Fetch API
 */
function bindAjaxForms() {
    document.addEventListener('submit', async (event) => {
        const form = event.target.closest('[data-ajax-form]');
        if (!form) return;

        event.preventDefault();
        if (form.dataset.submitting === 'true') return;

        form.dataset.submitting = 'true';
        const submitBtn = form.querySelector('[type="submit"]');
        const originalBtnHtml = submitBtn ? submitBtn.innerHTML : '';
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = `<span class="inline-flex items-center gap-2"><span class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></span>Processing...</span>`;
        }

        // Clear inline field errors
        form.querySelectorAll('[data-field-error]').forEach((el) => {
            el.textContent = '';
            el.classList.add('hidden');
        });

        try {
            const method = (form.getAttribute('method') || 'POST').toUpperCase();
            const formData = new FormData(form);
            const payload = await window.bizAjax(form.action, {
                method: method === 'GET' ? 'GET' : 'POST',
                body: formData,
            });

            window.showToast(payload.message || 'Action completed successfully.', 'success');

            if (form.dataset.resetOnSuccess === 'true') {
                form.reset();
            }

            if (form.dataset.closeModal) {
                const modal = document.getElementById(form.dataset.closeModal);
                if (modal) modal.classList.add('hidden');
            }

            if (payload.data?.redirect && form.dataset.noRedirect !== 'true') {
                window.location.href = payload.data.redirect;
                return;
            }

            if (form.dataset.reloadOnSuccess === 'true') {
                window.location.reload();
            }

            form.dispatchEvent(new CustomEvent('ajax:success', { detail: payload, bubbles: true }));
        } catch (error) {
            if (error.errors) {
                Object.entries(error.errors).forEach(([field, messages]) => {
                    const errEl = form.querySelector(`[data-field-error="${field}"]`);
                    if (errEl) {
                        errEl.textContent = Array.isArray(messages) ? messages[0] : messages;
                        errEl.classList.remove('hidden');
                    }
                });
            }
            window.showToast(error.message || 'Please check the highlighted errors.', 'error');
        } finally {
            form.dataset.submitting = 'false';
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnHtml;
            }
        }
    });
}

/**
 * Global Cart & Wishlist AJAX Handlers
 */
function bindMarketplaceActions() {
    document.addEventListener('click', async (event) => {
        // Add to cart button
        const addCartBtn = event.target.closest('[data-add-to-cart]');
        if (addCartBtn) {
            event.preventDefault();
            if (addCartBtn.disabled) return;
            const productId = addCartBtn.dataset.productId;
            const qtyInputSelector = addCartBtn.dataset.qtyInput;
            const qtyEl = qtyInputSelector ? document.querySelector(qtyInputSelector) : null;
            const quantity = qtyEl ? parseInt(qtyEl.value || '1', 10) : parseInt(addCartBtn.dataset.moq || '1', 10);

            const orig = addCartBtn.innerHTML;
            addCartBtn.disabled = true;
            addCartBtn.innerHTML = 'Adding...';
            try {
                const res = await window.bizAjax('/buyer/cart/items', {
                    method: 'POST',
                    body: JSON.stringify({ product_id: productId, quantity }),
                });
                const badge = document.getElementById('nav-cart-count');
                if (badge && res.data?.item_count !== undefined) {
                    badge.textContent = res.data.item_count;
                    badge.classList.remove('hidden');
                }
                window.showToast(res.message, 'success');
            } catch (err) {
                if (err.status === 401) {
                    window.location.href = '/login';
                    return;
                }
                window.showToast(err.message, 'error');
            } finally {
                addCartBtn.disabled = false;
                addCartBtn.innerHTML = orig;
                window.refreshIcons();
            }
            return;
        }

        // Toggle wishlist button
        const wishBtn = event.target.closest('[data-toggle-wishlist]');
        if (wishBtn) {
            event.preventDefault();
            const productId = wishBtn.dataset.productId;
            try {
                const res = await window.bizAjax('/buyer/wishlist/toggle', {
                    method: 'POST',
                    body: JSON.stringify({ product_id: productId }),
                });
                const active = Boolean(res.data?.in_wishlist);
                wishBtn.classList.toggle('text-rose-600', active);
                wishBtn.classList.toggle('border-rose-200', active);
                wishBtn.classList.toggle('bg-rose-50', active);
                wishBtn.classList.toggle('text-slate-500', !active);
                window.showToast(res.message, 'success');
            } catch (err) {
                if (err.status === 401) {
                    window.location.href = '/login';
                    return;
                }
                window.showToast(err.message, 'error');
            }
            return;
        }
    });
}

/**
 * Dynamic Notifications Loader & Mark-As-Read
 */
function bindNotifications() {
    const bellBtn = document.getElementById('notification-bell-btn');
    const dropdown = document.getElementById('notification-dropdown');
    const listEl = document.getElementById('notification-list');
    const badgeEl = document.getElementById('notification-badge');
    const markAllBtn = document.getElementById('mark-all-read-btn');

    if (!bellBtn || !dropdown) return;

    const loadNotifications = async () => {
        try {
            const res = await window.bizAjax('/notifications');
            const unread = res.data?.unread_count || 0;
            if (badgeEl) {
                badgeEl.textContent = unread > 9 ? '9+' : unread;
                badgeEl.classList.toggle('hidden', unread === 0);
            }

            if (listEl) {
                const items = res.data?.notifications || [];
                if (items.length === 0) {
                    listEl.innerHTML = `<div class="p-4 text-center text-xs text-slate-500">No notifications yet.</div>`;
                } else {
                    listEl.innerHTML = items.map((n) => `
                        <div class="p-3 border-b border-slate-100 last:border-0 hover:bg-slate-50 transition ${n.read_at ? 'opacity-70' : 'bg-blue-50/40'}">
                            <div class="flex items-start justify-between gap-2">
                                <a href="${n.action_url || '#'}" class="block flex-1" data-notif-read="${n.id}">
                                    <p class="text-xs font-semibold text-slate-900">${escapeHtml(n.title)}</p>
                                    <p class="text-xs text-slate-600 mt-0.5">${escapeHtml(n.message)}</p>
                                    <p class="text-[11px] text-slate-400 mt-1">${escapeHtml(n.time_ago)}</p>
                                </a>
                                ${!n.read_at ? `<button type="button" data-notif-read="${n.id}" class="text-[11px] font-medium text-blue-600 hover:underline shrink-0">Read</button>` : ''}
                            </div>
                        </div>
                    `).join('');
                }
            }
        } catch {
            // ignore silent poll errors
        }
    };

    loadNotifications();

    bellBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        dropdown.classList.toggle('hidden');
        if (!dropdown.classList.contains('hidden')) {
            loadNotifications();
        }
    });

    document.addEventListener('click', (e) => {
        if (!dropdown.contains(e.target) && !bellBtn.contains(e.target)) {
            dropdown.classList.add('hidden');
        }
    });

    dropdown.addEventListener('click', async (e) => {
        const readTrigger = e.target.closest('[data-notif-read]');
        if (!readTrigger) return;
        const id = readTrigger.dataset.notifRead;
        try {
            await window.bizAjax(`/notifications/${id}/read`, { method: 'PATCH' });
            loadNotifications();
        } catch {
            // ignore
        }
    });

    if (markAllBtn) {
        markAllBtn.addEventListener('click', async () => {
            try {
                await window.bizAjax('/notifications/read-all', { method: 'PATCH' });
                loadNotifications();
                window.showToast('All notifications marked as read.', 'success');
            } catch (err) {
                window.showToast(err.message, 'error');
            }
        });
    }
}

document.addEventListener('DOMContentLoaded', () => {
    window.refreshIcons();
    bindAjaxForms();
    bindMarketplaceActions();
    bindNotifications();
});
