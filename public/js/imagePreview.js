(() => {
    /**
     * Shows thumbnails for the photos picked in a file input.
     * Thumbnail markup comes from the <template data-preview-template> in the HTML.
     */
    function initImagePreview(root) {
        const input = root.querySelector('[data-preview-input]');
        const list = root.querySelector('[data-preview-list]');
        const template = root.querySelector('[data-preview-template]');

        input.addEventListener('change', () => {
            list.querySelectorAll('img').forEach((image) => URL.revokeObjectURL(image.src));

            const thumbnails = [...input.files].map((file) => {
                const thumbnail = template.content.cloneNode(true);
                const image = thumbnail.querySelector('img');
                image.src = URL.createObjectURL(file);
                image.alt = file.name;
                return thumbnail;
            });

            list.replaceChildren(...thumbnails);
        });
    }

    document.querySelectorAll('[data-image-preview]').forEach(initImagePreview);
})();
