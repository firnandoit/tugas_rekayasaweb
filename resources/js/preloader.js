// Intro overlay on the landing page. Short, skippable by finishing as soon as the page is ready.
export function initPreloader() {
    const overlay = document.getElementById('site-preloader');
    if (!overlay) return;

    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const minimum = reduce ? 250 : 1000;
    const started = performance.now();
    let scheduled = false;

    document.documentElement.classList.add('is-preloading');

    const finish = () => {
        if (scheduled) return;
        scheduled = true;

        const wait = Math.max(0, minimum - (performance.now() - started));

        window.setTimeout(() => {
            overlay.classList.add('is-done');
            document.documentElement.classList.remove('is-preloading');

            const remove = () => overlay.remove();
            overlay.addEventListener('transitionend', remove, { once: true });
            window.setTimeout(remove, 700);
        }, wait);
    };

    if (document.readyState === 'complete') {
        finish();
    } else {
        window.addEventListener('load', finish, { once: true });
    }

    // Slow images must not trap the visitor behind the overlay.
    window.setTimeout(finish, 2200);
}
