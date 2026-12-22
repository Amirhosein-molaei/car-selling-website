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
