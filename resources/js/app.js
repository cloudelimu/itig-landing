document.documentElement.classList.add('js-ready');

document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    // 1. Mobile navigation glass overlay (Escape-dismissible, focus-managed, body scroll lock)
    const toggleBtn = document.getElementById('mobile-menu-toggle');
    const overlay = document.getElementById('mobile-nav-overlay');

    if (toggleBtn && overlay) {
        const setOverlayState = (open) => {
            overlay.setAttribute('data-open', open ? 'true' : 'false');
            overlay.setAttribute('aria-hidden', open ? 'false' : 'true');
            toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            toggleBtn.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
            document.body.style.overflow = open ? 'hidden' : '';

            overlay.querySelectorAll('a, button').forEach((el) => {
                if (open) {
                    el.removeAttribute('tabindex');
                } else {
                    el.setAttribute('tabindex', '-1');
                }
            });
        };

        setOverlayState(false);

        toggleBtn.addEventListener('click', () => {
            const isOpen = overlay.getAttribute('data-open') === 'true';
            setOverlayState(!isOpen);
        });

        overlay.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => setOverlayState(false));
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && overlay.getAttribute('data-open') === 'true') {
                setOverlayState(false);
                toggleBtn.focus();
            }
        });
    }

    // 2. Fullscreen Horizontal Scroll-Driven Hero
    const heroScroller = document.querySelector('[data-hero-scroller]');
    const heroTrack = document.querySelector('[data-hero-track]');
    const heroSlides = document.querySelectorAll('[data-hero-slide]');

    if (heroScroller && heroTrack && heroSlides.length > 1 && !prefersReducedMotion) {
        const slideCount = heroSlides.length;
        const dots = document.querySelectorAll('[data-hero-dot]');
        const counterEl = document.querySelector('[data-hero-counter]');
        const heroProgressEl = document.querySelector('[data-hero-progress]');
        const prevBtn = document.querySelector('[data-hero-prev]');
        const nextBtn = document.querySelector('[data-hero-next]');

        let activeIndex = 0;
        let heroTicking = false;

        const syncIndicators = (index, progress) => {
            activeIndex = index;
            dots.forEach((dot, idx) => {
                const isActive = idx === index;
                dot.setAttribute('aria-current', isActive ? 'true' : 'false');
                dot.classList.toggle('w-8', isActive);
                dot.classList.toggle('bg-[#134e6f]', isActive);
                dot.classList.toggle('w-2.5', !isActive);
                dot.classList.toggle('bg-[#134e6f]/25', !isActive);
            });

            if (counterEl) {
                const cur = String(index + 1).padStart(2, '0');
                const tot = String(slideCount).padStart(2, '0');
                counterEl.textContent = `${cur} / ${tot}`;
            }

            if (heroProgressEl) {
                heroProgressEl.style.transform = `scaleX(${progress})`;
            }
        };

        const updateHeroHorizontal = () => {
            const rect = heroScroller.getBoundingClientRect();
            const scrollable = heroScroller.offsetHeight - window.innerHeight;
            const progress = scrollable > 0 ? Math.min(1, Math.max(0, -rect.top / scrollable)) : 0;
            const maxShiftVw = (slideCount - 1) * 100;

            heroTrack.style.transform = `translate3d(${-progress * maxShiftVw}vw, 0, 0)`;

            const nearest = Math.min(slideCount - 1, Math.max(0, Math.round(progress * (slideCount - 1))));
            syncIndicators(nearest, progress);
            heroTicking = false;
        };

        const scrollToSlide = (targetIndex) => {
            const clamped = Math.min(slideCount - 1, Math.max(0, targetIndex));
            const scrollerTop = heroScroller.getBoundingClientRect().top + window.scrollY;
            const scrollable = heroScroller.offsetHeight - window.innerHeight;
            const targetY = scrollerTop + (scrollable * clamped) / (slideCount - 1);

            window.scrollTo({
                top: targetY,
                behavior: 'smooth',
            });
        };

        window.addEventListener('scroll', () => {
            if (!heroTicking) {
                requestAnimationFrame(updateHeroHorizontal);
                heroTicking = true;
            }
        }, { passive: true });

        window.addEventListener('resize', () => {
            if (!heroTicking) {
                requestAnimationFrame(updateHeroHorizontal);
                heroTicking = true;
            }
        }, { passive: true });

        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                const idx = Number.parseInt(dot.getAttribute('data-hero-dot') || '0', 10);
                scrollToSlide(idx);
            });
        });

        prevBtn?.addEventListener('click', () => scrollToSlide(activeIndex - 1));
        nextBtn?.addEventListener('click', () => scrollToSlide(activeIndex + 1));

        updateHeroHorizontal();
    }

    // 3. Architectural Specimen Card pointer-tracking glow (rAF-throttled, fine pointer only)
    const specimenCard = document.getElementById('itig-specimen-card');
    const specimenGlow = document.getElementById('itig-specimen-glow');

    if (specimenCard && specimenGlow && !prefersReducedMotion && finePointer) {
        let glowFrame = null;

        specimenCard.addEventListener('pointermove', (event) => {
            if (glowFrame) return;
            glowFrame = requestAnimationFrame(() => {
                const rect = specimenCard.getBoundingClientRect();
                const x = ((event.clientX - rect.left) / rect.width) * 100;
                const y = ((event.clientY - rect.top) / rect.height) * 100;
                specimenGlow.style.background = `radial-gradient(360px circle at ${x}% ${y}%, rgba(19, 78, 111, 0.08), transparent 65%)`;
                specimenGlow.style.opacity = '1';
                glowFrame = null;
            });
        });

        specimenCard.addEventListener('pointerleave', () => {
            specimenGlow.style.opacity = '0';
        });
    }

    // 4. Monumental Program Index (single-open accordion + left accent bar sync)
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

    // 5. Header scroll progress hairline (passive, rAF-throttled)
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

    // 6. IntersectionObserver scroll reveal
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
