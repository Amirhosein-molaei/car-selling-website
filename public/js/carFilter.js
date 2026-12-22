(() => {
    const SHOW_ALL = 'all';

    /** Tabs that show/hide listing cards by their data-kind ("new" | "used"). */
    function initCarFilter() {
        document.querySelectorAll('[data-car-filter]').forEach((section) => {
            const tabs = section.querySelectorAll('[data-filter]');
            const cards = section.querySelectorAll('[data-kind]');

            const select = (activeTab) => {
                const { filter } = activeTab.dataset;

                tabs.forEach((tab) => tab.setAttribute('aria-selected', String(tab === activeTab)));
                cards.forEach((card) => {
                    card.hidden = filter !== SHOW_ALL && card.dataset.kind !== filter;
                });
            };

            tabs.forEach((tab) => tab.addEventListener('click', () => select(tab)));
        });
    }

    initCarFilter();
})();
