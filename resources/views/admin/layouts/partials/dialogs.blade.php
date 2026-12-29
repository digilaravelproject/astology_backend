{{-- Global Admin Toast & Confirm Modal (zero external CDN dependencies) --}}
<style>
    .admin-toast-stack {
        position: fixed;
        top: 84px;
        right: 18px;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        gap: 10px;
        max-width: min(390px, calc(100vw - 24px));
        pointer-events: none;
    }

    .admin-toast {
        pointer-events: auto;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 13px 15px;
        border-radius: 14px;
        background: #ffffff;
        color: #1f2937;
        border: 1px solid #e5e7eb;
        box-shadow: 0 18px 40px -12px rgba(15, 23, 42, 0.22);
        transform: translateX(24px);
        opacity: 0;
        transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.22s ease;
        position: relative;
        overflow: hidden;
    }

    .admin-toast.is-visible {
        transform: translateX(0);
        opacity: 1;
    }

    .admin-toast__icon {
        width: 30px;
        height: 30px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex: none;
        font-size: 13px;
    }

    .admin-toast--success .admin-toast__icon { background: rgba(16, 185, 129, 0.14); color: #059669; }
    .admin-toast--error   .admin-toast__icon { background: rgba(239, 68, 68, 0.14); color: #dc2626; }
    .admin-toast--warning .admin-toast__icon { background: rgba(245, 158, 11, 0.16); color: #d97706; }
    .admin-toast--info    .admin-toast__icon { background: rgba(123, 30, 59, 0.12); color: #7b1e3b; }

    .admin-toast__bar {
        position: absolute;
        left: 0;
        bottom: 0;
        height: 3px;
        width: 100%;
        transform-origin: left center;
        animation: adminToastBar linear forwards;
    }

    .admin-toast--success .admin-toast__bar { background: #10b981; }
    .admin-toast--error   .admin-toast__bar { background: #ef4444; }
    .admin-toast--warning .admin-toast__bar { background: #f59e0b; }
    .admin-toast--info    .admin-toast__bar { background: #7b1e3b; }

    @keyframes adminToastBar {
        from { transform: scaleX(1); }
        to   { transform: scaleX(0); }
    }

    .admin-confirm-backdrop {
        position: fixed;
        inset: 0;
        z-index: 10000;
        background: rgba(15, 23, 42, 0.52);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.2s ease;
    }

    .admin-confirm-backdrop.is-open {
        opacity: 1;
        pointer-events: auto;
    }

    .admin-confirm-card {
        width: 100%;
        max-width: 430px;
        background: #fffdfb;
        border: 1px solid rgba(123, 30, 59, 0.12);
        border-radius: 20px;
        padding: 26px 24px 22px;
        box-shadow: 0 28px 64px -16px rgba(15, 23, 42, 0.36);
        transform: translateY(10px) scale(0.96);
        transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        text-align: center;
    }

    .admin-confirm-backdrop.is-open .admin-confirm-card {
        transform: translateY(0) scale(1);
    }

    .admin-confirm-icon {
        width: 58px;
        height: 58px;
        border-radius: 18px;
        margin: 0 auto 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .admin-confirm-icon--danger {
        background: rgba(239, 68, 68, 0.12);
        color: #dc2626;
    }

    .admin-confirm-icon--primary {
        background: rgba(123, 30, 59, 0.1);
        color: #7b1e3b;
    }

    @media (max-width: 767px) {
        .admin-toast-stack {
            top: 70px;
            right: 12px;
            left: 12px;
            max-width: none;
        }
    }
</style>

<div id="admin-toast-stack" class="admin-toast-stack" aria-live="polite" aria-atomic="true"></div>

<div id="admin-confirm-backdrop" class="admin-confirm-backdrop" role="dialog" aria-modal="true" aria-labelledby="admin-confirm-title" aria-describedby="admin-confirm-message" aria-hidden="true">
    <div class="admin-confirm-card" role="document">
        <div id="admin-confirm-icon" class="admin-confirm-icon admin-confirm-icon--danger">
            <i class="fas fa-triangle-exclamation"></i>
        </div>
        <h3 id="admin-confirm-title" class="text-lg font-extrabold text-gray-900 mb-2">Confirm Action</h3>
        <p id="admin-confirm-message" class="text-sm text-gray-600 leading-relaxed mb-6 break-words"></p>
        <div class="flex items-center justify-center gap-3">
            <button type="button" id="admin-confirm-cancel" class="px-5 py-2.5 rounded-xl border border-gray-200 bg-white text-gray-700 text-sm font-semibold hover:bg-gray-50 transition cursor-pointer min-w-[110px]">
                Cancel
            </button>
            <button type="button" id="admin-confirm-ok" class="px-5 py-2.5 rounded-xl text-white text-sm font-bold shadow-sm transition cursor-pointer min-w-[130px]">
                Confirm
            </button>
        </div>
    </div>
</div>

<script>
(function () {
    const toastStack = document.getElementById('admin-toast-stack');
    const backdrop = document.getElementById('admin-confirm-backdrop');
    const iconBox = document.getElementById('admin-confirm-icon');
    const titleEl = document.getElementById('admin-confirm-title');
    const messageEl = document.getElementById('admin-confirm-message');
    const okBtn = document.getElementById('admin-confirm-ok');
    const cancelBtn = document.getElementById('admin-confirm-cancel');

    let activeResolver = null;

    function isDestructiveMessage(message) {
        return /\b(delete|remove|permanently|irreversible|cannot be undone|destroy|wipe|clear all)\b/i.test(String(message || ''));
    }

    function decodeJsString(raw) {
        return String(raw || '')
            .replace(/\\'/g, "'")
            .replace(/\\"/g, '"')
            .replace(/\\n/g, '\n')
            .replace(/\\\\/g, '\\')
            .trim();
    }

    function extractConfirmMessage(attrValue) {
        if (!attrValue) return null;
        const match = String(attrValue).match(/confirm\(\s*(['"])((?:\\.|(?!\1).)*)\1\s*\)/);
        return match ? decodeJsString(match[2]) : null;
    }

    window.adminToast = function (message, type = 'info', duration = 4500) {
        if (!toastStack || !message) return;
        const safeType = ['success', 'error', 'warning', 'info'].includes(type) ? type : 'info';
        const iconMap = {
            success: 'fa-circle-check',
            error: 'fa-circle-exclamation',
            warning: 'fa-triangle-exclamation',
            info: 'fa-circle-info',
        };
        const titleMap = {
            success: 'Success',
            error: 'Error',
            warning: 'Warning',
            info: 'Notice',
        };

        const toast = document.createElement('div');
        toast.className = `admin-toast admin-toast--${safeType}`;

        const icon = document.createElement('div');
        icon.className = 'admin-toast__icon';
        icon.innerHTML = `<i class="fas ${iconMap[safeType]}"></i>`;

        const body = document.createElement('div');
        body.className = 'flex-1 min-w-0';

        const heading = document.createElement('div');
        heading.className = 'text-xs font-extrabold uppercase tracking-wider text-gray-800 mb-0.5';
        heading.textContent = titleMap[safeType];

        const text = document.createElement('div');
        text.className = 'text-[13px] text-gray-600 leading-snug break-words';
        text.textContent = String(message);

        body.appendChild(heading);
        body.appendChild(text);

        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'text-gray-400 hover:text-gray-700 text-lg leading-none px-1 cursor-pointer';
        closeBtn.setAttribute('aria-label', 'Close notification');
        closeBtn.innerHTML = '&times;';

        const bar = document.createElement('div');
        bar.className = 'admin-toast__bar';
        bar.style.animationDuration = `${duration}ms`;

        toast.appendChild(icon);
        toast.appendChild(body);
        toast.appendChild(closeBtn);
        toast.appendChild(bar);
        toastStack.appendChild(toast);

        requestAnimationFrame(() => toast.classList.add('is-visible'));

        let closed = false;
        function removeToast() {
            if (closed) return;
            closed = true;
            toast.classList.remove('is-visible');
            setTimeout(() => toast.remove(), 220);
        }

        const timer = setTimeout(removeToast, duration);
        closeBtn.addEventListener('click', () => {
            clearTimeout(timer);
            removeToast();
        });
    };

    window.adminConfirm = function (options) {
        const opts = typeof options === 'string' ? { message: options } : (options || {});
        const message = String(opts.message || 'Are you sure you want to continue?');
        const danger = typeof opts.danger === 'boolean' ? opts.danger : isDestructiveMessage(message);

        if (activeResolver) {
            activeResolver(false);
            activeResolver = null;
        }

        titleEl.textContent = opts.title || (danger ? 'Confirm Delete' : 'Confirm Action');
        messageEl.textContent = message;
        cancelBtn.textContent = opts.cancelText || 'Cancel';
        okBtn.textContent = opts.confirmText || (danger ? 'Yes, Delete' : 'Confirm');

        iconBox.className = 'admin-confirm-icon ' + (danger ? 'admin-confirm-icon--danger' : 'admin-confirm-icon--primary');
        iconBox.innerHTML = danger
            ? '<i class="fas fa-trash-can"></i>'
            : '<i class="fas fa-circle-question"></i>';

        okBtn.style.background = danger ? '#dc2626' : '#7b1e3b';

        backdrop.classList.add('is-open');
        backdrop.setAttribute('aria-hidden', 'false');
        setTimeout(() => okBtn.focus(), 40);

        return new Promise((resolve) => {
            activeResolver = resolve;
        });
    };

    function closeConfirm(result) {
        if (!activeResolver) return;
        const resolve = activeResolver;
        activeResolver = null;
        backdrop.classList.remove('is-open');
        backdrop.setAttribute('aria-hidden', 'true');
        resolve(result);
    }

    okBtn.addEventListener('click', () => closeConfirm(true));
    cancelBtn.addEventListener('click', () => closeConfirm(false));
    backdrop.addEventListener('click', (e) => {
        if (e.target === backdrop) closeConfirm(false);
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && activeResolver) {
            closeConfirm(false);
        }
    });

    // Replace native window.alert globally with sleek toast notifications
    window.alert = function (message) {
        const text = String(message ?? '');
        const type = /fail|error|invalid|unable|wrong/i.test(text) ? 'error' : 'info';
        window.adminToast(text, type);
    };

    // Upgrade inline onsubmit="return confirm('...')" and onclick="return confirm('...')" globally
    function upgradeInlineConfirm(root) {
        const scope = root && root.querySelectorAll ? root : document;

        scope.querySelectorAll('form[onsubmit*="confirm("]').forEach((form) => {
            if (form.dataset.adminConfirmUpgraded) return;
            const msg = extractConfirmMessage(form.getAttribute('onsubmit'));
            if (!msg) return;
            form.dataset.adminConfirmUpgraded = '1';
            form.dataset.adminConfirm = msg;
            form.removeAttribute('onsubmit');
        });

        scope.querySelectorAll('button[onclick*="confirm("], a[onclick*="confirm("]').forEach((el) => {
            if (el.dataset.adminConfirmUpgraded) return;
            const rawOnclick = el.getAttribute('onclick') || '';
            const msg = extractConfirmMessage(rawOnclick);
            if (!msg) return;
            // Only auto-upgrade pure return confirm(...) handlers
            if (!/^\s*return\s+confirm\(/.test(rawOnclick)) return;
            el.dataset.adminConfirmUpgraded = '1';
            el.dataset.adminConfirm = msg;
            el.removeAttribute('onclick');
        });
    }

    upgradeInlineConfirm(document);

    if (typeof MutationObserver !== 'undefined') {
        const observer = new MutationObserver((mutations) => {
            for (const mutation of mutations) {
                for (const node of mutation.addedNodes) {
                    if (node.nodeType === 1) upgradeInlineConfirm(node);
                }
            }
        });
        observer.observe(document.body, { childList: true, subtree: true });
    }

    // Handle upgraded form submits
    document.addEventListener('submit', async (e) => {
        const form = e.target;
        if (!(form instanceof HTMLFormElement)) return;
        if (form.dataset.adminConfirmed === '1') {
            delete form.dataset.adminConfirmed;
            return;
        }
        const msg = form.dataset.adminConfirm;
        if (!msg) return;

        e.preventDefault();
        e.stopPropagation();

        const ok = await window.adminConfirm({
            message: msg,
            title: form.dataset.adminConfirmTitle || undefined,
            confirmText: form.dataset.adminConfirmOk || undefined,
        });

        if (ok) {
            form.dataset.adminConfirmed = '1';
            if (typeof form.requestSubmit === 'function') {
                form.requestSubmit();
            } else {
                form.submit();
            }
        }
    }, true);

    // Handle upgraded button/link confirms & explicit data-confirm-form buttons
    document.addEventListener('click', async (e) => {
        const el = e.target.closest('[data-admin-confirm], [data-confirm-form]');
        if (!el || el.tagName === 'FORM') return;
        if (el.dataset.adminConfirmed === '1') {
            delete el.dataset.adminConfirmed;
            return;
        }

        const msg = el.dataset.adminConfirm || el.dataset.confirmMessage;
        if (!msg) return;

        e.preventDefault();
        e.stopPropagation();

        const ok = await window.adminConfirm({
            message: msg,
            title: el.dataset.adminConfirmTitle || undefined,
            confirmText: el.dataset.adminConfirmOk || undefined,
        });

        if (!ok) return;

        if (el.dataset.confirmForm) {
            const targetForm = document.getElementById(el.dataset.confirmForm);
            if (targetForm) {
                targetForm.dataset.adminConfirmed = '1';
                targetForm.submit();
            }
            return;
        }

        el.dataset.adminConfirmed = '1';
        el.click();
    }, true);

    // Handle status/action select dropdowns using data-confirm-select
    document.addEventListener('focusin', (e) => {
        const sel = e.target;
        if (sel instanceof HTMLSelectElement && sel.dataset.confirmSelect !== undefined) {
            sel.dataset.prevValue = sel.value;
        }
    });

    document.addEventListener('change', async (e) => {
        const sel = e.target;
        if (!(sel instanceof HTMLSelectElement) || sel.dataset.confirmSelect === undefined) return;
        if (sel.dataset.adminConfirmed === '1') {
            delete sel.dataset.adminConfirmed;
            return;
        }

        const prev = sel.dataset.prevValue ?? sel.defaultValue ?? '';
        const selectedLabel = sel.options[sel.selectedIndex]?.text || sel.value;
        const template = sel.dataset.confirmSelect || 'Change status to :value?';
        const msg = template.replace(':value', selectedLabel);

        const ok = await window.adminConfirm({
            message: msg,
            title: 'Confirm Status Change',
            confirmText: 'Yes, Change',
            danger: false,
        });

        if (ok) {
            sel.dataset.adminConfirmed = '1';
            sel.dataset.prevValue = sel.value;
            if (sel.form) sel.form.submit();
        } else {
            sel.value = prev;
        }
    }, true);

    // Automatically show Laravel session flash messages as floating toasts
    @if(session('success'))
        window.adminToast(@json(session('success')), 'success', 4500);
    @endif
    @if(session('error'))
        window.adminToast(@json(session('error')), 'error', 5500);
    @endif
    @if(session('warning'))
        window.adminToast(@json(session('warning')), 'warning', 5000);
    @endif
    @if(session('info'))
        window.adminToast(@json(session('info')), 'info', 4500);
    @endif
})();
</script>
