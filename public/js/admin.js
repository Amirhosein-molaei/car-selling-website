/* Themed confirm dialog for delete forms. Usage: <form data-confirm-delete data-confirm-title="…" data-confirm-message="…"> */
(() => {
    const modal = document.querySelector('[data-confirm-modal]');
    if (!modal) return;

    const title = modal.querySelector('[data-modal-title]');
    const text = modal.querySelector('[data-modal-text]');
    const accept = modal.querySelector('[data-modal-accept]');
    const cancel = modal.querySelector('[data-modal-cancel]');
    const dismiss = modal.querySelector('[data-modal-dismiss]');
    const panel = modal.querySelector('[role="dialog"]');
    let pendingForm = null;
    let lastFocus = null;

    const open = (form) => {
        pendingForm = form;
        lastFocus = document.activeElement;
        title.textContent = form.dataset.confirmTitle || 'حذف مورد';
        text.textContent = form.dataset.confirmMessage || 'آیا از حذف این مورد مطمئن هستید؟';
        modal.hidden = false;
        document.body.style.overflow = 'hidden';
        cancel.focus();
    };

    const close = () => {
        modal.hidden = true;
        document.body.style.overflow = '';
        pendingForm = null;
        if (lastFocus && typeof lastFocus.focus === 'function') lastFocus.focus();
    };

    document.addEventListener('submit', (event) => {
        const form = event.target.closest('form[data-confirm-delete]');
        if (!form || form.dataset.confirmed === '1') return;
        event.preventDefault();
        open(form);
    });

    accept.addEventListener('click', () => {
        if (!pendingForm) return;
        const form = pendingForm;
        form.dataset.confirmed = '1';
        form.submit();
    });

    cancel.addEventListener('click', close);
    dismiss.addEventListener('click', close);

    document.addEventListener('keydown', (event) => {
        if (modal.hidden) return;
        if (event.key === 'Escape') {
            event.preventDefault();
            close();
            return;
        }
        if (event.key !== 'Tab') return;
        const items = Array.from(panel.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'))
            .filter((el) => !el.disabled && el.offsetParent !== null);
        if (items.length === 0) return;
        const first = items[0];
        const last = items[items.length - 1];
        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    });
})();

/* Image preview pop-up for post images. Usage: <button data-image-preview data-image-src="…"> */
(() => {
    const modal = document.querySelector('[data-image-modal]');
    if (!modal) return;

    const image = modal.querySelector('[data-image-modal-img]');
    let lastFocus = null;

    const close = () => {
        modal.hidden = true;
        image.src = '';
        document.body.style.overflow = '';
        if (lastFocus && typeof lastFocus.focus === 'function') lastFocus.focus();
    };

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-image-preview]');
        if (trigger) {
            lastFocus = document.activeElement;
            image.src = trigger.dataset.imageSrc || '';
            image.alt = trigger.dataset.imageAlt || 'تصویر آگهی';
            modal.hidden = false;
            document.body.style.overflow = 'hidden';
            return;
        }
        if (!modal.hidden && event.target.closest('[data-image-dismiss]')) close();
    });

    document.addEventListener('keydown', (event) => {
        if (modal.hidden || event.key !== 'Escape') return;
        event.preventDefault();
        close();
    });
})();

(() => {
    const STORAGE_KEY = 'admin-sidebar-collapsed';
    const sidebar = document.querySelector('[data-sidebar]');
    const toggle = document.querySelector('[data-sidebar-toggle]');
    const overlay = document.querySelector('[data-sidebar-overlay]');
    if (!sidebar || !toggle) return;

    const desktop = window.matchMedia('(min-width: 1024px)');

    const setCollapsed = (collapsed) => {
        sidebar.dataset.collapsed = String(collapsed);
        localStorage.setItem(STORAGE_KEY, String(collapsed));
        toggle.setAttribute('aria-expanded', String(!collapsed));
    };

    const setOpen = (open) => {
        sidebar.dataset.open = String(open);
        overlay.classList.toggle('hidden', !open);
        toggle.setAttribute('aria-expanded', String(open));
    };

    /* Desktop: collapse to an icon rail. Mobile: slide in as a drawer. */
    toggle.addEventListener('click', () =>
        desktop.matches
            ? setCollapsed(sidebar.dataset.collapsed !== 'true')
            : setOpen(sidebar.dataset.open !== 'true'),
    );

    overlay.addEventListener('click', () => setOpen(false));
    document.addEventListener('keydown', (event) => event.key === 'Escape' && setOpen(false));
    desktop.addEventListener('change', () => setOpen(false));

    setCollapsed(localStorage.getItem(STORAGE_KEY) === 'true');
})();
