document.documentElement.classList.add('js-ready');

document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    // 1. Fullscreen Mobile Glass Overlay (Escape-dismissible, focus-managed)
    const toggleBtn = document.getElementById('mobile-menu-toggle');
    const overlay = document.getElementById('mobile-nav-overlay');

    if (toggleBtn && overlay) {
        const setOverlayState = (open) => {
            overlay.setAttribute('data-open', open ? 'true' : 'false');
            overlay.setAttribute('aria-hidden', open ? 'false' : 'true');
            toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            toggleBtn.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
            document.body.style.overflow = open ? 'hidden' : '';

            overlay.querySelectorAll('a').forEach((link) => {
                if (open) {
                    link.removeAttribute('tabindex');
                } else {
                    link.setAttribute('tabindex', '-1');
                }
            });
        };

        setOverlayState(false);

        toggleBtn.addEventListener('click', () => {
            const isOpen = overlay.getAttribute('data-open') === 'true';
            setOverlayState(!isOpen);
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && overlay.getAttribute('data-open') === 'true') {
                setOverlayState(false);
                toggleBtn.focus();
            }
        });
    }

    // 2. Monumental Program Index (single-open accordion)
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

    // 3. Pointer-responsive light sheen on Architectural Specimen Card (desktop fine pointer only)
    const specimenCard = document.getElementById('itig-specimen-card');
    const specimenGlow = document.getElementById('itig-specimen-glow');

    if (specimenCard && specimenGlow && finePointer && !prefersReducedMotion) {
        let rafId = null;
        let targetX = 50;
        let targetY = 30;
        let currentX = 50;
        let currentY = 30;

        const animateGlow = () => {
            currentX += (targetX - currentX) * 0.14;
            currentY += (targetY - currentY) * 0.14;
            specimenGlow.style.background = `radial-gradient(420px circle at ${currentX}% ${currentY}%, rgba(255, 255, 255, 0.14), transparent 70%)`;

            if (Math.abs(targetX - currentX) > 0.1 || Math.abs(targetY - currentY) > 0.1) {
                rafId = requestAnimationFrame(animateGlow);
            } else {
                rafId = null;
            }
        };

        specimenCard.addEventListener('pointermove', (e) => {
            const rect = specimenCard.getBoundingClientRect();
            targetX = ((e.clientX - rect.left) / rect.width) * 100;
            targetY = ((e.clientY - rect.top) / rect.height) * 100;
            if (!rafId) {
                rafId = requestAnimationFrame(animateGlow);
            }
        });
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
