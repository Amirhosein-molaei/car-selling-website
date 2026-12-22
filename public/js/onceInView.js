/** Runs `callback(element)` the first time each element scrolls into view. */
function onceInView(elements, callback, threshold = 0.15) {
    const observer = new IntersectionObserver(
        (entries) => {
            entries
                .filter((entry) => entry.isIntersecting)
                .forEach(({ target }) => {
                    observer.unobserve(target);
                    callback(target);
                });
        },
        { threshold },
    );

    elements.forEach((element) => observer.observe(element));
}
