(() => {
    /** Opens/closes the mobile navigation; closes it again when a link is followed. */
    function initMobileMenu() {
        const toggle = document.querySelector('[data-menu-toggle]');
        const menu = document.querySelector('[data-menu]');
        if (!toggle || !menu) return;

        const setOpen = (open) => {
            toggle.setAttribute('aria-expanded', String(open));
            menu.dataset.open = String(open);
        };

        toggle.addEventListener('click', () => setOpen(menu.dataset.open !== 'true'));
        menu.addEventListener('click', (event) => {
            if (event.target.closest('a')) setOpen(false);
        });
    }

    initMobileMenu();
})();
