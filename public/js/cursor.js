(() => {
    /** A soft green hollow ring follows the pointer to show movement smoothly. */
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    if (!window.matchMedia('(pointer: fine)').matches) return;

    const ring = document.createElement('div');
    ring.className = 'cursor-ring';
    ring.setAttribute('aria-hidden', 'true');
    document.body.appendChild(ring);

    let targetX = window.innerWidth / 2;
    let targetY = window.innerHeight / 2;
    let x = targetX;
    let y = targetY;
    let visible = false;

    const interactive = 'a, button, input, select, textarea, label, summary, [role="button"], [data-chat-open], [data-filter]';

    const setVisible = (value) => {
        if (visible === value) return;
        visible = value;
        ring.classList.toggle('is-visible', value);
    };

    window.addEventListener('pointermove', (event) => {
        if (event.pointerType && event.pointerType !== 'mouse') return;
        targetX = event.clientX;
        targetY = event.clientY;
        setVisible(true);
    }, { passive: true });

    document.addEventListener('pointerover', (event) => {
        const hover = event.target instanceof Element && event.target.closest(interactive);
        ring.classList.toggle('is-active', Boolean(hover));
    });

    document.addEventListener('pointerdown', () => ring.classList.add('is-down'));
    document.addEventListener('pointerup', () => ring.classList.remove('is-down'));
    document.addEventListener('mouseleave', () => setVisible(false));
    document.addEventListener('mouseenter', () => setVisible(true));

    const render = () => {
        x += (targetX - x) * 0.22;
        y += (targetY - y) * 0.22;
        ring.style.transform = `translate3d(${x.toFixed(2)}px, ${y.toFixed(2)}px, 0)`;
        requestAnimationFrame(render);
    };

    requestAnimationFrame(render);
})();
