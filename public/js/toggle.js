(() => {
    /** <button data-toggle="#target"> shows/hides the target (used for mobile filters). */
    document.querySelectorAll('[data-toggle]').forEach((button) => {
        const target = document.querySelector(button.dataset.toggle);

        button.addEventListener('click', () => {
            const hidden = target.classList.toggle('hidden');
            button.setAttribute('aria-expanded', String(!hidden));
        });
    });
})();
