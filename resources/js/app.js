document.documentElement.classList.add('js-ready');

document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile navigation drawer toggle
    const toggleBtn = document.getElementById('mobile-menu-toggle');
    const drawer = document.getElementById('mobile-nav-drawer');

    if (toggleBtn && drawer) {
        toggleBtn.addEventListener('click', () => {
            const isOpen = !drawer.classList.contains('hidden');
            drawer.classList.toggle('hidden', isOpen);
            toggleBtn.setAttribute('aria-expanded', String(!isOpen));
        });
    }

    // 2. Monumental Program Index (accessible, interruptible accordion)
    const programTriggers = document.querySelectorAll('[data-program-trigger]');
    programTriggers.forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const targetId = trigger.getAttribute('aria-controls');
            const panel = targetId ? document.getElementById(targetId) : null;
            if (!panel) return;

            const isExpanded = trigger.getAttribute('aria-expanded') === 'true';

            // Close others cleanly
            programTriggers.forEach((other) => {
                if (other !== trigger) {
                    other.setAttribute('aria-expanded', 'false');
                    const otherPanelId = other.getAttribute('aria-controls');
                    const otherPanel = otherPanelId ? document.getElementById(otherPanelId) : null;
                    if (otherPanel) {
                        otherPanel.classList.add('hidden');
                    }
                }
            });

            trigger.setAttribute('aria-expanded', String(!isExpanded));
            panel.classList.toggle('hidden', isExpanded);
        });
    });

    // 3. Subtle IntersectionObserver reveal (respects prefers-reduced-motion)
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const revealEls = document.querySelectorAll('[data-reveal]');

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    } else {
        const observer = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.08, rootMargin: '0px 0px -30px 0px' }
        );

        revealEls.forEach((el) => observer.observe(el));
    }
});
