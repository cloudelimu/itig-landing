document.documentElement.classList.add('js-ready');

document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile navigation drawer (accessible, Escape-dismissible, focus-managed)
    const toggleBtn = document.getElementById('mobile-menu-toggle');
    const drawer = document.getElementById('mobile-nav-drawer');

    if (toggleBtn && drawer) {
        const setDrawerState = (open) => {
            drawer.setAttribute('data-open', open ? 'true' : 'false');
            drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
            toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            toggleBtn.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');

            const links = drawer.querySelectorAll('a');
            links.forEach((link) => {
                if (open) {
                    link.removeAttribute('tabindex');
                } else {
                    link.setAttribute('tabindex', '-1');
                }
            });
        };

        // Initialize closed state cleanly for keyboard users
        setDrawerState(false);

        toggleBtn.addEventListener('click', () => {
            const isOpen = drawer.getAttribute('data-open') === 'true';
            setDrawerState(!isOpen);
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && drawer.getAttribute('data-open') === 'true') {
                setDrawerState(false);
                toggleBtn.focus();
            }
        });
    }

    // 2. Monumental Program Index (single-open accordion with smooth grid-rows transition)
    const programTriggers = document.querySelectorAll('[data-program-trigger]');
    programTriggers.forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const targetId = trigger.getAttribute('aria-controls');
            const panel = targetId ? document.getElementById(targetId) : null;
            if (!panel) return;

            const isExpanded = trigger.getAttribute('aria-expanded') === 'true';

            programTriggers.forEach((other) => {
                if (other !== trigger) {
                    other.setAttribute('aria-expanded', 'false');
                    const otherPanelId = other.getAttribute('aria-controls');
                    const otherPanel = otherPanelId ? document.getElementById(otherPanelId) : null;
                    if (otherPanel) {
                        otherPanel.setAttribute('data-open', 'false');
                    }
                }
            });

            trigger.setAttribute('aria-expanded', isExpanded ? 'false' : 'true');
            panel.setAttribute('data-open', isExpanded ? 'false' : 'true');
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
            { threshold: 0.06, rootMargin: '0px 0px -24px 0px' }
        );

        revealEls.forEach((el) => observer.observe(el));
    }
});
