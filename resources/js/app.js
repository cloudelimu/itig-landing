import Lenis from 'lenis';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

document.documentElement.classList.add('js-ready');

document.addEventListener('DOMContentLoaded', () => {
    const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    const prefersReducedMotion = reducedMotionQuery.matches;
    const smoothScrollAllowed = document.body.hasAttribute('data-lenis');
    let lenis = null;

    const lenisFrame = (time) => {
        lenis?.raf(time * 1000);
    };

    const syncSmoothScroll = () => {
        const shouldUseLenis = smoothScrollAllowed && !reducedMotionQuery.matches;

        if (shouldUseLenis && !lenis) {
            lenis = new Lenis({
                autoRaf: false,
                smoothWheel: true,
                syncTouch: false,
            });
            lenis.on('scroll', ScrollTrigger.update);
            gsap.ticker.add(lenisFrame);
            gsap.ticker.lagSmoothing(0);
        } else if (!shouldUseLenis && lenis) {
            gsap.ticker.remove(lenisFrame);
            lenis.destroy();
            lenis = null;
            gsap.ticker.lagSmoothing(500, 33);
        }
    };

    syncSmoothScroll();
    reducedMotionQuery.addEventListener('change', syncSmoothScroll);

    window.addEventListener('pagehide', (event) => {
        if (event.persisted) {
            return;
        }

        if (lenis) {
            gsap.ticker.remove(lenisFrame);
            lenis.destroy();
            lenis = null;
            gsap.ticker.lagSmoothing(500, 33);
        }

        reducedMotionQuery.removeEventListener('change', syncSmoothScroll);
    });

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
            open ? lenis?.stop() : lenis?.start();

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

            if (!isOpen) {
                overlay.querySelector('a, button')?.focus();
            }
        });

        overlay.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => setOverlayState(false));
        });

        document.addEventListener('keydown', (event) => {
            if (overlay.getAttribute('data-open') !== 'true') {
                return;
            }

            if (event.key === 'Escape') {
                setOverlayState(false);
                toggleBtn.focus();

                return;
            }

            if (event.key === 'Tab') {
                const focusableElements = [...overlay.querySelectorAll('a[href], button:not(:disabled)')];
                const firstElement = focusableElements[0];
                const lastElement = focusableElements[focusableElements.length - 1];

                if (event.shiftKey && document.activeElement === firstElement) {
                    event.preventDefault();
                    lastElement?.focus();
                } else if (!event.shiftKey && document.activeElement === lastElement) {
                    event.preventDefault();
                    firstElement?.focus();
                }
            }
        });
    }

    // 2. Desktop horizontal hero, with a vertical sequence as the no-motion fallback.
    const heroScroller = document.querySelector('[data-hero-scroller]');
    const heroTrack = document.querySelector('[data-hero-track]');
    const heroSlides = document.querySelectorAll('[data-hero-slide]');

    if (heroScroller && heroTrack instanceof HTMLElement && heroSlides.length > 1) {
        const slideCount = heroSlides.length;
        const dots = document.querySelectorAll('[data-hero-dot]');
        const counterEl = document.querySelector('[data-hero-counter]');
        const heroProgressEl = document.querySelector('[data-hero-progress]');
        const prevBtn = document.querySelector('[data-hero-prev]');
        const nextBtn = document.querySelector('[data-hero-next]');

        let activeIndex = 0;
        let heroTrigger = null;

        const syncIndicators = (progress) => {
            activeIndex = Math.min(slideCount - 1, Math.max(0, Math.round(progress * (slideCount - 1))));

            dots.forEach((dot, idx) => {
                const isActive = idx === activeIndex;
                dot.setAttribute('aria-current', isActive ? 'true' : 'false');
                dot.classList.toggle('bg-white', isActive);
                dot.classList.toggle('bg-transparent', !isActive);
            });

            if (counterEl) {
                counterEl.textContent = `${activeIndex + 1} / ${slideCount}`;
            }

            if (prevBtn instanceof HTMLButtonElement) {
                prevBtn.disabled = activeIndex === 0;
            }

            if (nextBtn instanceof HTMLButtonElement) {
                nextBtn.disabled = activeIndex === slideCount - 1;
            }

            if (heroProgressEl) {
                heroProgressEl.style.transform = `scaleX(${progress})`;
            }
        };

        const scrollToSlide = (targetIndex) => {
            const clamped = Math.min(slideCount - 1, Math.max(0, targetIndex));

            if (!heroTrigger) {
                heroSlides[clamped]?.scrollIntoView({
                    behavior: reducedMotionQuery.matches ? 'auto' : 'smooth',
                    block: 'start',
                });

                return;
            }

            const targetY = heroTrigger.start
                + ((heroTrigger.end - heroTrigger.start) * clamped) / (slideCount - 1);

            if (lenis) {
                lenis.scrollTo(targetY, { duration: 0.8 });
            } else {
                window.scrollTo({ top: targetY, behavior: 'smooth' });
            }
        };

        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                const idx = Number.parseInt(dot.getAttribute('data-hero-dot') || '0', 10);
                scrollToSlide(idx);
            });
        });

        prevBtn?.addEventListener('click', () => scrollToSlide(activeIndex - 1));
        nextBtn?.addEventListener('click', () => scrollToSlide(activeIndex + 1));
        syncIndicators(0);

        const media = gsap.matchMedia();
        media.add(
            '(min-width: 80rem) and (hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference)',
            () => {
                heroScroller.setAttribute('data-horizontal', 'true');

                const timeline = gsap.timeline({
                    scrollTrigger: {
                        trigger: heroScroller,
                        start: 'top top',
                        end: () => `+=${(slideCount - 1) * window.innerWidth}`,
                        pin: heroScroller.querySelector('[data-hero-viewport]'),
                        scrub: 0.65,
                        anticipatePin: 1,
                        invalidateOnRefresh: true,
                        onUpdate: (self) => syncIndicators(self.progress),
                        onRefresh: (self) => syncIndicators(self.progress),
                    },
                });

                timeline.to(heroTrack, {
                    x: () => -(slideCount - 1) * window.innerWidth,
                    ease: 'none',
                });

                heroTrigger = timeline.scrollTrigger;
                ScrollTrigger.refresh();

                return () => {
                    heroScroller.removeAttribute('data-horizontal');
                    heroTrigger = null;
                    syncIndicators(0);
                };
            },
        );

    }

    // 3. Program index (single-open accordion + left accent bar sync)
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

    // 4. Header scroll progress hairline (passive, rAF-throttled)
    const progressBar = document.getElementById('scroll-progress-bar');
    if (progressBar && !prefersReducedMotion) {
        let ticking = false;
        const updateProgress = () => {
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const progress = docHeight > 0 ? Math.min(1, Math.max(0, window.scrollY / docHeight)) : 0;
            progressBar.style.transform = `scaleX(${progress})`;
            ticking = false;
        };

        const updateOnScroll = () => {
            if (!ticking) {
                requestAnimationFrame(updateProgress);
                ticking = true;
            }
        };

        window.addEventListener('scroll', updateOnScroll, { passive: true });
        updateProgress();
    }

    // 5. IntersectionObserver scroll reveal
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
