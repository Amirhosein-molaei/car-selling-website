(() => {
    const DURATION = 1600;
    const formatter = new Intl.NumberFormat('fa-IR');
    const easeOutCubic = (t) => 1 - (1 - t) ** 3;

    function countUp(element) {
        const target = Number(element.dataset.countTo);
        const start = performance.now();

        const tick = (now) => {
            const progress = Math.min((now - start) / DURATION, 1);
            element.textContent = formatter.format(Math.round(target * easeOutCubic(progress)));
            if (progress < 1) requestAnimationFrame(tick);
        };

        requestAnimationFrame(tick);
    }

    /** Animates [data-count-to] numbers from zero; the server already renders the final value. */
    function initCounters() {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        onceInView(document.querySelectorAll('[data-count-to]'), countUp, 0.5);
    }

    initCounters();
})();
