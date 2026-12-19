/**
 * ITIG Don Bosco — Native-scroll pinned Hero (< 15 KB minified, vanilla JS)
 * Strict rules: no preventDefault on wheel/touch, passive scroll + rAF, resize-only layout reads.
 */
(() => {
    const pin = document.querySelector('[data-hero-pin]');
    if (!pin) return;

    const stage = pin.querySelector('.stage');
    const slides = Array.from(pin.querySelectorAll('[data-hero-slide]'));
    const count = slides.length;
    if (count === 0) return;

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const dots = Array.from(pin.querySelectorAll('[data-hero-dot]'));
    const counterEl = pin.querySelector('[data-hero-counter]');
    const progressEl = pin.querySelector('[data-hero-progress]');
    const scrollHintEl = pin.querySelector('[data-hero-scroll-hint]');
    const liveEl = pin.querySelector('[data-hero-live]');
    const canvas = pin.querySelector('[data-hero-sparks]');

    let activeIndex = 0;
    let stepS = 1;
    let pinTopDoc = 0;
    let scrollTicking = false;
    let resizeTimer = null;
    const preloadedSet = new Set();

    // Prepare forge_title spans once, preserving accessible text & <em> styling
    const prepareForgeTitle = (heading) => {
        if (!heading || heading.dataset.forgeReady === '1') return;
        heading.dataset.forgeReady = '1';

        const walk = (node) => {
            if (node.nodeType === Node.TEXT_NODE) {
                const frag = document.createDocumentFragment();
                const chars = Array.from(node.textContent || '');
                chars.forEach((ch) => {
                    if (ch === ' ') {
                        frag.appendChild(document.createTextNode(' '));
                    } else {
                        const span = document.createElement('span');
                        span.className = 'forge-char';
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
        const heading = slide.querySelector('[data-forge-title]');
        if (heading) prepareForgeTitle(heading);
    });

    // Lightweight spark particle canvas (<= 200 particles, paused offscreen / hidden tab)
    const sparkSystem = (() => {
        if (!canvas || reducedMotion) return null;
        const ctx = canvas.getContext('2d');
        if (!ctx) return null;

        const MAX_PARTICLES = 200;
        const particles = [];
        let rafId = null;
        let inViewport = true;
        let tabVisible = !document.hidden;

        const resizeCanvas = () => {
            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            const rect = stage ? stage.getBoundingClientRect() : { width: window.innerWidth, height: window.innerHeight };
            canvas.width = Math.max(1, Math.floor(rect.width * dpr));
            canvas.height = Math.max(1, Math.floor(rect.height * dpr));
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        };

        const spawn = (x, y, amount = 4, speedScale = 1) => {
            if (!inViewport || !tabVisible) return;
            for (let i = 0; i < amount; i++) {
                if (particles.length >= MAX_PARTICLES) particles.shift();
                const angle = Math.random() * Math.PI * 2;
                const speed = (0.7 + Math.random() * 2.6) * speedScale;
                const isGreen = Math.random() < 0.16;
                particles.push({
                    x,
                    y,
                    vx: Math.cos(angle) * speed,
                    vy: Math.sin(angle) * speed - 0.6,
                    life: 1,
                    decay: 0.022 + Math.random() * 0.024,
                    size: 1.2 + Math.random() * 2.1,
                    color: isGreen ? '127, 220, 152' : (Math.random() < 0.55 ? '255, 255, 255' : '143, 208, 240'),
                });
            }
            startLoop();
        };

        const tick = () => {
            if (!inViewport || !tabVisible) {
                rafId = null;
                return;
            }
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            for (let i = particles.length - 1; i >= 0; i--) {
                const p = particles[i];
                p.x += p.vx;
                p.y += p.vy;
                p.vy += 0.055;
                p.life -= p.decay;
                if (p.life <= 0) {
                    particles.splice(i, 1);
                    continue;
                }
                ctx.fillStyle = `rgba(${p.color}, ${p.life.toFixed(2)})`;
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
                ctx.fill();
            }

            if (particles.length > 0) {
                rafId = requestAnimationFrame(tick);
            } else {
                rafId = null;
            }
        };

        const startLoop = () => {
            if (!rafId && inViewport && tabVisible) {
                rafId = requestAnimationFrame(tick);
            }
        };

        if ('IntersectionObserver' in window) {
            const io = new IntersectionObserver((entries) => {
                inViewport = entries[0]?.isIntersecting ?? true;
                if (!inViewport && rafId) {
                    cancelAnimationFrame(rafId);
                    rafId = null;
                } else if (inViewport && particles.length > 0) {
                    startLoop();
                }
            }, { threshold: 0.05 });
            io.observe(pin);
        }

        document.addEventListener('visibilitychange', () => {
            tabVisible = !document.hidden;
            if (!tabVisible && rafId) {
                cancelAnimationFrame(rafId);
                rafId = null;
            } else if (tabVisible && particles.length > 0) {
                startLoop();
            }
        });

        let lastPointer = 0;
        const onPointer = (e) => {
            const now = performance.now();
            if (now - lastPointer < 28) return;
            lastPointer = now;
            const pt = e.touches ? e.touches[0] : e;
            if (!pt || !stage) return;
            const rect = stage.getBoundingClientRect();
            spawn(pt.clientX - rect.left, pt.clientY - rect.top, 2, 0.8);
        };

        pin.addEventListener('pointermove', onPointer, { passive: true });
        pin.addEventListener('touchmove', onPointer, { passive: true });

        resizeCanvas();
        return { spawn, resizeCanvas };
    })();

    let forgeTimers = [];
    const runForgeAnimation = (slide) => {
        forgeTimers.forEach(clearTimeout);
        forgeTimers = [];

        const heading = slide.querySelector('[data-forge-title]');
        if (!heading) return;

        const chars = Array.from(heading.querySelectorAll('.forge-char'));
        if (reducedMotion) {
            chars.forEach((c) => {
                c.classList.remove('is-forging', 'is-cooling');
                c.classList.add('is-forged');
            });
            return;
        }

        chars.forEach((c) => c.classList.remove('is-forging', 'is-cooling', 'is-forged'));

        const stageRect = stage ? stage.getBoundingClientRect() : null;
        chars.forEach((ch, idx) => {
            const delay = idx * 32;
            forgeTimers.push(setTimeout(() => {
                ch.classList.add('is-forging');
                if (sparkSystem && stageRect && idx % 2 === 0) {
                    const r = ch.getBoundingClientRect();
                    sparkSystem.spawn(r.left - stageRect.left + r.width / 2, r.top - stageRect.top + r.height / 2, 3, 1.15);
                }
            }, delay));

            forgeTimers.push(setTimeout(() => {
                ch.classList.remove('is-forging');
                ch.classList.add('is-cooling');
            }, delay + 140));

            forgeTimers.push(setTimeout(() => {
                ch.classList.remove('is-cooling');
                ch.classList.add('is-forged');
            }, delay + 420));
        });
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
                runForgeAnimation(slide);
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

        if (fromChange && sparkSystem && stage) {
            const rect = stage.getBoundingClientRect();
            sparkSystem.spawn(rect.width / 2, rect.height * 0.45, 22, 1.8);
        }

        preloadNextSlide(activeIndex);
    };

    const measureLayout = () => {
        if (count < 2 || !stage) return;
        const pinHeight = pin.offsetHeight;
        const stageHeight = stage.offsetHeight;
        const rect = pin.getBoundingClientRect();
        pinTopDoc = rect.top + window.scrollY;
        stepS = Math.max(1, (pinHeight - stageHeight) / (count - 1 + 0.5));
        sparkSystem?.resizeCanvas();
    };

    const updateOnScroll = () => {
        if (count >= 2) {
            const scrolled = window.scrollY - pinTopDoc;
            const targetIndex = Math.min(count - 1, Math.max(0, Math.round(scrolled / stepS)));
            activateSlide(targetIndex, true);
        }
        scrollTicking = false;
    };

    const scrollToSlide = (targetIndex) => {
        const clamped = Math.min(count - 1, Math.max(0, targetIndex));
        const targetY = pinTopDoc + clamped * stepS;
        window.scrollTo({
            top: targetY,
            behavior: reducedMotion ? 'auto' : 'smooth',
        });
    };

    // Init
    measureLayout();
    activateSlide(0, false);

    if (count >= 2) {
        window.addEventListener('scroll', () => {
            if (!scrollTicking) {
                requestAnimationFrame(updateOnScroll);
                scrollTicking = true;
            }
        }, { passive: true });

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
        if (match) {
            const idx = Number.parseInt(match[1], 10) - 1;
            if (idx >= 0 && idx < count) {
                setTimeout(() => scrollToSlide(idx), 60);
            }
        }
    }
})();
