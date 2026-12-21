/**
 * ITIG Don Bosco — Native-scroll pinned Hero (< 15 KB minified, vanilla JS)
 * Strict rules: no preventDefault on wheel/touch, passive scroll + rAF, resize-only layout reads.
 */
import { resolveHeroScrollSnap } from './hero-scroll-snap.js';
import { revealTitleCharacters } from './hero-title-reveal.js';

(() => {
    const pin = document.querySelector('[data-hero-pin]');
    if (!pin) return;

    const stage = pin.querySelector('.stage');
    const slides = Array.from(pin.querySelectorAll('[data-hero-slide]'));
    const count = slides.length;
    if (count === 0) return;

    const motionPreference = window.matchMedia('(prefers-reduced-motion: reduce)');
    const dots = Array.from(pin.querySelectorAll('[data-hero-dot]'));
    const counterEl = pin.querySelector('[data-hero-counter]');
    const progressEl = pin.querySelector('[data-hero-progress]');
    const scrollHintEl = pin.querySelector('[data-hero-scroll-hint]');
    const liveEl = pin.querySelector('[data-hero-live]');
    let activeIndex = 0;
    let stepS = 1;
    let pinTopDoc = 0;
    let scrollTicking = false;
    let pendingTargetIndex = null;
    let scrollSnapTimer = null;
    let resizeTimer = null;
    const preloadedSet = new Set();

    // Prepare title reveal spans once, preserving accessible text & <em> styling
    const prepareTitleReveal = (heading) => {
        if (!heading || heading.dataset.titleRevealReady === '1') return;
        heading.dataset.titleRevealReady = '1';

        const walk = (node) => {
            if (node.nodeType === Node.TEXT_NODE) {
                const frag = document.createDocumentFragment();
                const chars = Array.from(node.textContent || '');
                chars.forEach((ch) => {
                    if (ch === ' ') {
                        frag.appendChild(document.createTextNode(' '));
                    } else {
                        const span = document.createElement('span');
                        span.className = 'hero-title-char';
                        span.setAttribute('aria-hidden', 'true');
                        span.textContent = ch;
                        frag.appendChild(span);
                    }
                });
                node.parentNode.replaceChild(frag, node);
            } else if (node.nodeType === Node.ELEMENT_NODE) {
                Array.from(node.childNodes).forEach(walk);
            }
        };

        walk(heading);
    };

    slides.forEach((slide) => {
        const heading = slide.querySelector('[data-title-reveal]');
        if (heading) prepareTitleReveal(heading);
    });

    let titleRevealTimers = [];
    const runTitleReveal = (slide) => {
        titleRevealTimers.forEach(clearTimeout);
        titleRevealTimers = [];

        const heading = slide.querySelector('[data-title-reveal]');
        if (!heading) return;

        const characters = Array.from(heading.querySelectorAll('.hero-title-char'));
        titleRevealTimers = revealTitleCharacters(characters, motionPreference.matches);
    };

    const preloadNextSlide = (index) => {
        const nextSlide = slides[index + 1];
        if (!nextSlide) return;
        const srcset = nextSlide.dataset.preloadSrc;
        if (!srcset || preloadedSet.has(srcset)) return;
        preloadedSet.add(srcset);
        const firstUrl = srcset.split(',')[0]?.trim().split(' ')[0];
        if (firstUrl) {
            const img = new Image();
            img.src = firstUrl;
        }
    };

    const activateSlide = (nextIndex, fromChange = true) => {
        const clamped = Math.min(count - 1, Math.max(0, nextIndex));
        if (motionPreference.matches) {
            activeIndex = clamped;
            slides.forEach((slide) => slide.removeAttribute('inert'));
            return;
        }
        if (fromChange && clamped === activeIndex) return;
        activeIndex = clamped;

        slides.forEach((slide, idx) => {
            const active = idx === activeIndex;
            if (active) {
                slide.removeAttribute('inert');
                // Retrigger clip-path + SVG draw cleanly when revisiting
                slide.classList.remove('is-active');
                void slide.offsetWidth;
                slide.classList.add('is-active');
                runTitleReveal(slide);
            } else {
                slide.classList.remove('is-active');
                slide.setAttribute('inert', '');
            }
        });

        dots.forEach((dot, idx) => {
            const active = idx === activeIndex;
            dot.setAttribute('aria-current', active ? 'true' : 'false');
            const pill = dot.querySelector('[data-hero-dot-pill]');
            if (pill) {
                pill.classList.toggle('h-7', active);
                pill.classList.toggle('bg-white', active);
                pill.classList.toggle('h-2.5', !active);
                pill.classList.toggle('bg-white/45', !active);
            }
        });

        if (counterEl) {
            counterEl.textContent = `${String(activeIndex + 1).padStart(2, '0')} / ${String(count).padStart(2, '0')}`;
        }

        if (progressEl) {
            progressEl.style.transform = `scaleX(${(activeIndex + 1) / count})`;
        }

        if (scrollHintEl) {
            const isLast = activeIndex === count - 1;
            scrollHintEl.style.opacity = isLast ? '0' : '1';
        }

        if (liveEl) {
            liveEl.textContent = `Slide ${activeIndex + 1} sur ${count}`;
        }

        preloadNextSlide(activeIndex);
    };

    const measureLayout = () => {
        if (count < 2 || !stage) return;
        const pinHeight = pin.offsetHeight;
        const stageHeight = stage.offsetHeight;
        const rect = pin.getBoundingClientRect();
        pinTopDoc = rect.top + window.scrollY;
        stepS = Math.max(1, (pinHeight - stageHeight) / count);
    };

    const updateOnScroll = () => {
        if (count >= 2) {
            const targetIndex = resolveHeroActiveIndex(
                window.scrollY,
                pinTopDoc,
                stepS,
                count,
                pendingTargetIndex,
            );
            activateSlide(targetIndex, true);
        }
        scrollTicking = false;
    };

    const scrollToSlide = (targetIndex) => {
        const clamped = Math.min(count - 1, Math.max(0, targetIndex));
        const targetY = pinTopDoc + clamped * stepS;

        if (motionPreference.matches) return;

        pendingTargetIndex = clamped;
        activateSlide(clamped, true);

        if (Math.abs(window.scrollY - targetY) < 2) {
            pendingTargetIndex = null;
            return;
        }

        window.scrollTo({
            top: targetY,
            behavior: 'smooth',
        });
    };

    const settleScrollOnSlide = () => {
        if (pendingTargetIndex !== null) {
            const targetY = pinTopDoc + pendingTargetIndex * stepS;
            const reachedTarget = Math.abs(window.scrollY - targetY) < 2;

            pendingTargetIndex = null;
            if (!reachedTarget) {
                updateOnScroll();
            }
        }

        if (motionPreference.matches) return;

        const snap = resolveHeroScrollSnap(window.scrollY, pinTopDoc, stepS, count);
        if (!snap || Math.abs(window.scrollY - snap.top) < 2) return;

        window.scrollTo({ top: snap.top, behavior: 'smooth' });
    };

    const cancelScrollSnap = () => {
        clearTimeout(scrollSnapTimer);
        scrollSnapTimer = null;
    };

    const onScrollEnd = () => {
        cancelScrollSnap();
        settleScrollOnSlide();
    };

    const releasePendingNavigation = () => {
        if (pendingTargetIndex !== null) {
            pendingTargetIndex = null;
            updateOnScroll();
        }
    };

    // Init
    measureLayout();
    activateSlide(0, false);

    motionPreference.addEventListener('change', () => {
        titleRevealTimers.forEach(clearTimeout);
        titleRevealTimers = [];
        cancelScrollSnap();
        pendingTargetIndex = null;

        if (motionPreference.matches) {
            slides.forEach((slide) => slide.removeAttribute('inert'));
            runTitleReveal(slides[activeIndex]);
            return;
        }

        measureLayout();
        updateOnScroll();
    });

    if (count >= 2) {
        window.addEventListener('wheel', releasePendingNavigation, { passive: true });
        window.addEventListener('touchstart', releasePendingNavigation, { passive: true });
        window.addEventListener('keydown', (event) => {
            const scrollKeys = ['ArrowDown', 'ArrowUp', 'PageDown', 'PageUp', 'Home', 'End', ' '];
            const target = event.target;
            const isEditingText = target instanceof HTMLElement
                && (target.isContentEditable || target.matches('input, textarea, select'));

            if (scrollKeys.includes(event.key) && !isEditingText) {
                releasePendingNavigation();
            }
        }, { passive: true });

        window.addEventListener('scroll', () => {
            if (!scrollTicking) {
                requestAnimationFrame(() => updateOnScroll());
                scrollTicking = true;
            }

            clearTimeout(scrollSnapTimer);
            scrollSnapTimer = setTimeout(() => {
                scrollSnapTimer = null;
                settleScrollOnSlide();
            }, 240);
        }, { passive: true });

        if ('onscrollend' in document) {
            document.addEventListener('scrollend', onScrollEnd, { passive: true });
        }

        const onResize = () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => {
                measureLayout();
                updateOnScroll();
            }, 90);
        };

        window.addEventListener('resize', onResize, { passive: true });
        window.addEventListener('orientationchange', onResize, { passive: true });

        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                const idx = Number.parseInt(dot.dataset.heroDot || '0', 10);
                scrollToSlide(idx);
            });
        });

        // Support #slide-N hash on initial load
        const match = window.location.hash.match(/^#slide-(\d+)$/);
        if (match && !motionPreference.matches) {
            const idx = Number.parseInt(match[1], 10) - 1;
            if (idx >= 0 && idx < count) {
                setTimeout(() => scrollToSlide(idx), 60);
            }
        }
    }
})();
