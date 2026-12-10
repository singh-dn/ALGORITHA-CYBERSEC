const testimonials = document.querySelector('[data-testimonials]');

if (testimonials) {
    const track = testimonials.querySelector('.testimonials-track');
    const cards = testimonials.querySelector('.testimonials-group');
    const toggle = testimonials.querySelector('.testimonials-toggle');
    const motion = window.matchMedia('(prefers-reduced-motion: reduce)');

    if (cards.children.length >= 3) {
        const repeat = cards.cloneNode(true);
        repeat.inert = true;
        repeat.setAttribute('aria-hidden', 'true');
        track.append(repeat);

        let paused = false;
        function updateMotion() {
            testimonials.classList.toggle('is-scrolling', !paused && !motion.matches);
            toggle.hidden = motion.matches;
            toggle.textContent = paused ? 'Play animation' : 'Pause animation';
        }

        toggle.addEventListener('click', () => {
            paused = !paused;
            updateMotion();
        });
        motion.addEventListener('change', updateMotion);
        new IntersectionObserver(([entry]) => {
            testimonials.classList.toggle('is-visible', entry.isIntersecting);
        }).observe(testimonials);
        updateMotion();
    }
}
