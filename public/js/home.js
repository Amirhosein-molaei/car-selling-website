(() => {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /** Gentle pointer parallax on the hero stage. */
    const hero = document.querySelector('[data-hero]');
    if (hero && !reduceMotion) {
        const layers = hero.querySelectorAll('[data-hero-layer]');

        hero.addEventListener('pointermove', (event) => {
            const rect = hero.getBoundingClientRect();
            const x = (event.clientX - rect.left) / rect.width - 0.5;
            const y = (event.clientY - rect.top) / rect.height - 0.5;

            layers.forEach((layer) => {
                const depth = Number(layer.dataset.heroLayer) || 1;
                layer.style.transform = `translate3d(${(-x * 14 * depth).toFixed(2)}px, ${(-y * 10 * depth).toFixed(2)}px, 0)`;
            });
        });

        hero.addEventListener('pointerleave', () => {
            layers.forEach((layer) => {
                layer.style.transform = '';
            });
        });
    }

    /** Cursor spotlight on service and feature cards. */
    document.querySelectorAll('[data-spotlight]').forEach((card) => {
        card.addEventListener('pointermove', (event) => {
            const rect = card.getBoundingClientRect();
            card.style.setProperty('--spot-x', `${event.clientX - rect.left}px`);
            card.style.setProperty('--spot-y', `${event.clientY - rect.top}px`);
        });
    });
})();
