(() => {
    const STORAGE_KEY = 'theme';
    const DARK = 'dark';
    const LIGHT = 'light';

    const root = document.documentElement;
    const isDark = () => root.classList.contains(DARK);
    const applyTheme = (dark) => root.classList.toggle(DARK, dark);

    /**
     * Light/dark switch. The initial theme is applied inline in the layout (before
     * first paint); here we handle the toggle button and follow the system theme
     * until the visitor makes an explicit choice.
     */
    function initTheme() {
        document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
            button.addEventListener('click', () => {
                const dark = !isDark();
                localStorage.setItem(STORAGE_KEY, dark ? DARK : LIGHT);
                applyTheme(dark);
            });
        });

        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (event) => {
            if (!localStorage.getItem(STORAGE_KEY)) applyTheme(event.matches);
        });
    }

    initTheme();
})();
