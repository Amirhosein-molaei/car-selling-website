(() => {
    /** Fades/slides in every [data-reveal] element as it enters the viewport. */
    function initReveal() {
        onceInView(document.querySelectorAll('[data-reveal]'), (element) =>
            element.classList.add('reveal-in'),
        );
    }

    initReveal();
})();
