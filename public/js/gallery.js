(() => {
    const toneOf = (thumb) => thumb.dataset.tone.split(' ');

    /**
     * Thumbnail gallery. Until real photos exist each thumbnail carries a color
     * tone; with photos, swap the main image `src` here instead.
     */
    function initGallery(gallery) {
        const main = gallery.querySelector('[data-gallery-main]');
        const thumbs = gallery.querySelectorAll('[data-gallery-thumb]');

        const select = (active) => {
            thumbs.forEach((thumb) => {
                main.classList.remove(...toneOf(thumb));
                thumb.setAttribute('aria-current', String(thumb === active));
            });
            main.classList.add(...toneOf(active));
        };

        thumbs.forEach((thumb) => thumb.addEventListener('click', () => select(thumb)));
    }

    document.querySelectorAll('[data-gallery]').forEach(initGallery);
})();
