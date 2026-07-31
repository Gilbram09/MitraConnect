import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const revealTargets = document.querySelectorAll('[data-reveal]');

// The 'reveal-ready' class (which hides the element via CSS) is only ever
// added here, in the same script that also reveals it on intersection. If
// this script never runs (blocked, failed to load, JS disabled), elements
// simply keep their default visible state instead of staying hidden forever.
if (revealTargets.length && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver(
        (entries, obs) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    obs.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.15, rootMargin: '0px 0px -40px 0px' }
    );

    revealTargets.forEach((target, index) => {
        target.classList.add('reveal-ready');
        target.style.transitionDelay = `${Math.min(index % 4, 3) * 75}ms`;
        observer.observe(target);
    });
}
