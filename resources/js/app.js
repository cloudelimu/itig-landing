document.documentElement.classList.add('js-ready');

document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Mobile navigation drawer (Escape-dismissible, focus-managed)
    const toggleBtn = document.getElementById('mobile-menu-toggle');
    const drawer = document.getElementById('mobile-nav-drawer');

    if (toggleBtn && drawer) {
        const setDrawerState = (open) => {
            drawer.setAttribute('data-open', open ? 'true' : 'false');
            drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
            toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            toggleBtn.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');

            drawer.querySelectorAll('a').forEach((link) => {
                if (open) {
                    link.removeAttribute('tabindex');
                } else {
                    link.setAttribute('tabindex', '-1');
                }
            });
        };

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

    // 2. Monumental Program Index (single-open accordion + left accent bar sync)
    const programTriggers = document.querySelectorAll('[data-program-trigger]');
    programTriggers.forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const targetId = trigger.getAttribute('aria-controls');
            const panel = targetId ? document.getElementById(targetId) : null;
            const rowWrap = trigger.closest('.program-row-wrap');
            if (!panel) return;

            const isExpanded = trigger.getAttribute('aria-expanded') === 'true';

            programTriggers.forEach((other) => {
                if (other !== trigger) {
                    other.setAttribute('aria-expanded', 'false');
                    other.closest('.program-row-wrap')?.setAttribute('data-expanded', 'false');
                    const otherPanelId = other.getAttribute('aria-controls');
                    const otherPanel = otherPanelId ? document.getElementById(otherPanelId) : null;
                    if (otherPanel) {
                        otherPanel.setAttribute('data-open', 'false');
                    }
                }
            });

            const nextState = isExpanded ? 'false' : 'true';
            trigger.setAttribute('aria-expanded', nextState);
            panel.setAttribute('data-open', nextState);
            rowWrap?.setAttribute('data-expanded', nextState);
        });
    });

    // 3. Header scroll progress hairline (passive, rAF-throttled)
    const progressBar = document.getElementById('scroll-progress-bar');
    if (progressBar && !prefersReducedMotion) {
        let ticking = false;
        const updateProgress = () => {
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const progress = docHeight > 0 ? Math.min(1, Math.max(0, window.scrollY / docHeight)) : 0;
            progressBar.style.transform = `scaleX(${progress})`;
            ticking = false;
        };

        window.addEventListener('scroll', () => {
            if (!ticking) {
                requestAnimationFrame(updateProgress);
                ticking = true;
            }
        }, { passive: true });
        updateProgress();
    }

    // 4. IntersectionObserver scroll reveal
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
