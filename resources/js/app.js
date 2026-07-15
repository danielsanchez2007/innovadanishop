import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    // Password eye
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const targetId = button.getAttribute('data-password-toggle');
            const input = document.getElementById(targetId);
            if (!input) return;

            const showing = input.type === 'text';
            input.type = showing ? 'password' : 'text';
            button.classList.toggle('is-visible', !showing);
            button.setAttribute('aria-label', showing ? 'Mostrar contraseña' : 'Ocultar contraseña');
        });
    });

    // Avatar menu
    document.querySelectorAll('[data-avatar-menu]').forEach((menu) => {
        const toggle = menu.querySelector('[data-avatar-toggle]');
        const dropdown = menu.querySelector('[data-avatar-dropdown]');
        if (!toggle || !dropdown) return;

        toggle.addEventListener('click', (event) => {
            event.stopPropagation();
            const isHidden = dropdown.hasAttribute('hidden');
            document.querySelectorAll('[data-avatar-dropdown]').forEach((el) => el.setAttribute('hidden', ''));
            if (isHidden) {
                dropdown.removeAttribute('hidden');
                toggle.setAttribute('aria-expanded', 'true');
            } else {
                dropdown.setAttribute('hidden', '');
                toggle.setAttribute('aria-expanded', 'false');
            }
        });
    });

    document.addEventListener('click', () => {
        document.querySelectorAll('[data-avatar-dropdown]').forEach((el) => el.setAttribute('hidden', ''));
        document.querySelectorAll('[data-avatar-toggle]').forEach((el) => el.setAttribute('aria-expanded', 'false'));
    });

    // Mobile sidebar
    const shell = document.querySelector('[data-shell]');
    const openBtn = document.querySelector('[data-sidebar-open]');
    const closeBtn = document.querySelector('[data-sidebar-close]');
    const overlay = document.querySelector('[data-sidebar-overlay]');

    const openSidebar = () => {
        shell?.classList.add('is-sidebar-open');
        overlay?.removeAttribute('hidden');
    };

    const closeSidebar = () => {
        shell?.classList.remove('is-sidebar-open');
        overlay?.setAttribute('hidden', '');
    };

    openBtn?.addEventListener('click', openSidebar);
    closeBtn?.addEventListener('click', closeSidebar);
    overlay?.addEventListener('click', closeSidebar);

    // Collapsible nav groups
    document.querySelectorAll('[data-nav-group]').forEach((group) => {
        const toggle = group.querySelector('[data-nav-toggle]');
        const body = group.querySelector('[data-nav-body]');
        if (!toggle || !body) return;

        if (!body.hasAttribute('hidden')) {
            group.classList.add('is-open');
            toggle.setAttribute('aria-expanded', 'true');
        }

        toggle.addEventListener('click', () => {
            const open = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', open ? 'false' : 'true');
            group.classList.toggle('is-open', !open);
            if (open) body.setAttribute('hidden', '');
            else body.removeAttribute('hidden');
        });
    });

    // Toast
    const toast = document.querySelector('[data-toast]');
    const toastTitle = document.querySelector('[data-toast-title]');
    const toastMessage = document.querySelector('[data-toast-message]');
    const toastIcon = document.querySelector('[data-toast-icon]');
    const toastClose = document.querySelector('[data-toast-close]');
    let toastTimer;

    const showToast = (message, type = 'success') => {
        if (!toast) return;
        toast.classList.toggle('is-error', type === 'error');
        if (toastTitle) toastTitle.textContent = type === 'error' ? 'Atención' : '¡Éxito!';
        if (toastMessage) toastMessage.textContent = message;
        if (toastIcon) toastIcon.textContent = type === 'error' ? '!' : '✓';
        toast.removeAttribute('hidden');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.setAttribute('hidden', ''), 4200);
    };

    toastClose?.addEventListener('click', () => toast?.setAttribute('hidden', ''));
    if (window.__flashStatus) showToast(window.__flashStatus, 'success');
    if (window.__flashError) showToast(window.__flashError, 'error');
    window.showToast = showToast;

    // Confirm modal helpers declared early for Escape key
    const confirmModal = document.querySelector('[data-confirm-modal]');
    const confirmTitle = document.querySelector('[data-confirm-title]');
    const confirmMessage = document.querySelector('[data-confirm-message]');
    const confirmOk = document.querySelector('[data-confirm-ok]');
    let pendingForm = null;

    const closeConfirm = () => {
        confirmModal?.setAttribute('hidden', '');
        pendingForm = null;
        if (!document.querySelector('[data-modal]:not([hidden])')) {
            document.body.classList.remove('modal-open');
        }
    };

    // Form modals (create / edit)
    const openModal = (id) => {
        const modal = document.getElementById(id);
        if (!modal) return;
        document.querySelectorAll('[data-modal]').forEach((m) => m.setAttribute('hidden', ''));
        modal.removeAttribute('hidden');
        document.body.classList.add('modal-open');
        const focusable = modal.querySelector('input, select, textarea, button');
        focusable?.focus();
    };

    const closeModal = (modal) => {
        modal?.setAttribute('hidden', '');
        if (!document.querySelector('[data-modal]:not([hidden]), [data-confirm-modal]:not([hidden])')) {
            document.body.classList.remove('modal-open');
        }
    };

    document.querySelectorAll('[data-open-modal]').forEach((btn) => {
        btn.addEventListener('click', () => openModal(btn.getAttribute('data-open-modal')));
    });

    document.querySelectorAll('[data-modal]').forEach((modal) => {
        modal.querySelectorAll('[data-close-modal]').forEach((el) => {
            el.addEventListener('click', () => closeModal(modal));
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        document.querySelectorAll('[data-modal]:not([hidden])').forEach((m) => closeModal(m));
        closeConfirm();
    });

    if (window.__openModalOnLoad) {
        openModal(window.__openModalOnLoad);
    }

    window.openModal = openModal;
    window.closeModal = closeModal;

    document.querySelectorAll('[data-confirm-cancel]').forEach((el) => {
        el.addEventListener('click', closeConfirm);
    });

    confirmOk?.addEventListener('click', () => {
        if (pendingForm) pendingForm.submit();
        closeConfirm();
    });

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            pendingForm = form;
            if (confirmTitle) confirmTitle.textContent = form.dataset.confirmTitle || 'Confirmar acción';
            if (confirmMessage) confirmMessage.textContent = form.dataset.confirm || '¿Deseas continuar?';
            if (confirmOk) confirmOk.textContent = form.dataset.confirmOk || 'Confirmar';
            confirmModal?.removeAttribute('hidden');
            document.body.classList.add('modal-open');
        });
    });

    // Live search
    const liveSearch = document.querySelector('[data-live-search]');
    const searchInput = liveSearch?.querySelector('[data-search-input]');
    const suggestBox = liveSearch?.querySelector('[data-search-suggest]');
    let searchTimer;

    const renderSuggest = (data) => {
        if (!suggestBox) return;
        const items = [...(data.products || []), ...(data.services || []), ...(data.categories || [])];

        if (!items.length) {
            suggestBox.innerHTML = '<div class="search-suggest__empty">Sin resultados</div>';
            suggestBox.removeAttribute('hidden');
            return;
        }

        suggestBox.innerHTML = items.map((item) => `
            <a class="search-suggest__item" href="${item.url}">
                ${item.image
                    ? `<img class="search-suggest__thumb" src="${item.image}" alt="">`
                    : `<div class="search-suggest__thumb" style="display:grid;place-items:center;font-weight:700;color:#7c3aed;background:#f3eefe;">${item.type[0]}</div>`}
                <div class="search-suggest__meta">
                    <strong>${item.name}</strong>
                    <span>${item.type} · ${item.price}</span>
                </div>
            </a>
        `).join('');
        suggestBox.removeAttribute('hidden');
    };

    searchInput?.addEventListener('input', () => {
        const q = searchInput.value.trim();
        clearTimeout(searchTimer);
        if (q.length < 2) {
            suggestBox?.setAttribute('hidden', '');
            return;
        }
        searchTimer = setTimeout(async () => {
            try {
                const res = await fetch(`/buscar/sugerencias?q=${encodeURIComponent(q)}`, {
                    headers: { Accept: 'application/json' },
                });
                renderSuggest(await res.json());
            } catch (e) {
                suggestBox?.setAttribute('hidden', '');
            }
        }, 220);
    });

    searchInput?.addEventListener('focus', () => {
        if (searchInput.value.trim().length >= 2) searchInput.dispatchEvent(new Event('input'));
    });

    document.addEventListener('click', (e) => {
        if (liveSearch && !liveSearch.contains(e.target)) {
            suggestBox?.setAttribute('hidden', '');
        }
    });

    // Negotiable toggles (all service forms)
    const bindNego = (toggle) => {
        const form = toggle.closest('form');
        const priceField = form?.querySelector('[data-price-field]');
        if (!priceField) return;

        const sync = () => {
            const on = toggle.checked;
            priceField.disabled = on;
            priceField.closest('.form-group')?.classList.toggle('is-disabled', on);
            if (on) priceField.value = '';
        };

        toggle.addEventListener('change', sync);
        sync();
    };

    document.querySelectorAll('[data-negotiable-toggle]').forEach(bindNego);
});
