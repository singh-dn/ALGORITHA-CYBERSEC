const orbit = document.querySelector('[data-about-orbit]');
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

const counters = [...orbit.querySelectorAll('[data-orbit-count]')].map((element) => {
    return { element, value: Number(element.textContent) };
});

if (!reducedMotion.matches && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver(([entry]) => {
        if (!entry.isIntersecting) return;
        observer.disconnect();
        if (reducedMotion.matches) return;
        orbit.classList.add('is-playing');
        const start = performance.now();

        function count(now) {
            const progress = reducedMotion.matches ? 1 : Math.min((now - start) / 1050, 1);
            const ease = 1 - (1 - progress) ** 3;
            for (const { element, value } of counters) {
                element.textContent = Math.round(value * ease);
            }
            if (progress < 1) requestAnimationFrame(count);
        }

        requestAnimationFrame(count);
    }, { threshold: .25 });

    observer.observe(orbit);
}
