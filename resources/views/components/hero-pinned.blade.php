@props([
    'slides',
    'site',
])

@php
    $n = $slides->count();
    $isPinned = $n >= 2;
    $showDots = $site->bool('hero_show_dots', true);
    $scrollHint = $site->get('hero_scroll_hint', 'Défiler pour explorer');
@endphp

@if ($n > 0)
    @push('head')
        <style>
            :root {
                --itig-deep-blue: var(--color-itig-primary, #0f4c75);
                --itig-teal-blue: #1f5878;
                --itig-night-blue: #14405a;
                --itig-sky: #8fd0f0;
                --itig-laurel: var(--color-itig-secondary, #1b7a30);
                --itig-laurel-light: #7fdc98;
                --itig-bg: var(--color-itig-bg, #f8fafc);
                --itig-slate: var(--color-itig-muted, #475569);
            }

            .hero-em {
                font-style: italic;
                color: var(--itig-sky);
            }

            .hero-pin {
                position: relative;
                width: 100%;
                background: var(--itig-night-blue);
            }

            .hero-stage {
                position: sticky;
                top: 0;
                width: 100%;
                height: 100vh;
                height: 100svh;
                overflow: hidden;
                background: var(--itig-night-blue);
                padding-top: env(safe-area-inset-top, 0px);
                padding-bottom: env(safe-area-inset-bottom, 0px);
                padding-left: env(safe-area-inset-left, 0px);
                padding-right: env(safe-area-inset-right, 0px);
            }

            .hero-pin--single .hero-stage {
                position: relative;
                height: auto;
                min-height: 100vh;
                min-height: 100svh;
            }

            .hero-slide {
                position: absolute;
                inset: 0;
                opacity: 0;
                visibility: hidden;
                transition: opacity 550ms cubic-bezier(0.22, 1, 0.36, 1), visibility 0s linear 550ms;
            }

            .hero-slide.is-active {
                opacity: 1;
                visibility: visible;
                z-index: 2;
                will-change: opacity, transform;
                transition: opacity 550ms cubic-bezier(0.22, 1, 0.36, 1), visibility 0s linear 0s;
            }

            /* Blueprint underlayer + real-color clip-path wipe (1.8s) */
            .hero-photo-blueprint {
                filter: grayscale(100%) contrast(1.12);
                opacity: 0.92;
            }

            .hero-blueprint-tint {
                background: linear-gradient(135deg, rgba(15, 76, 117, 0.88), rgba(20, 64, 90, 0.82));
                mix-blend-mode: multiply;
            }

            .hero-photo-real-wrap {
                clip-path: inset(100% 0 0 0);
                transition: clip-path 1.85s cubic-bezier(0.22, 1, 0.36, 1);
            }

            .hero-slide.is-active .hero-photo-real-wrap {
                clip-path: inset(0 0 0 0);
                will-change: clip-path;
            }

            .hero-kenburns {
                transform: scale(1);
                transition: transform 8.5s cubic-bezier(0.16, 1, 0.3, 1);
            }

            .hero-slide.is-active .hero-kenburns {
                transform: scale(1.075);
                will-change: transform;
            }

            /* Technical blueprint SVG trace */
            .hero-svg-line {
                stroke-dasharray: 1200;
                stroke-dashoffset: 1200;
                transition: stroke-dashoffset 1.9s cubic-bezier(0.22, 1, 0.36, 1), opacity 600ms ease 1.3s;
            }

            .hero-slide.is-active .hero-svg-line {
                stroke-dashoffset: 0;
                opacity: 0.28;
            }

            /* Welding forge letter reveal */
            .forge-char {
                display: inline-block;
                opacity: 0.14;
                color: rgba(255, 255, 255, 0.45);
                text-shadow: none;
                transition: opacity 220ms ease, color 360ms ease, text-shadow 360ms ease;
            }

            .forge-char.is-forging {
                opacity: 1;
                color: #ffffff;
                text-shadow: 0 0 18px #ffffff, 0 0 34px var(--itig-sky);
            }

            .forge-char.is-cooling {
                opacity: 1;
                color: var(--itig-sky);
                text-shadow: 0 0 12px rgba(143, 208, 240, 0.7);
            }

            .forge-char.is-forged {
                opacity: 1;
                color: inherit;
                text-shadow: none;
            }

            @media (prefers-reduced-motion: reduce) {
                .hero-photo-real-wrap {
                    clip-path: inset(0 0 0 0) !important;
                    transition: none !important;
                }

                .hero-kenburns {
                    transform: none !important;
                    transition: none !important;
                }

                .hero-svg-line {
                    stroke-dashoffset: 0 !important;
                    transition: none !important;
                    opacity: 0.22 !important;
                }

                .hero-slide {
                    transition: opacity 150ms ease !important;
                }

                .forge-char {
                    opacity: 1 !important;
                    color: inherit !important;
                    text-shadow: none !important;
                    transition: none !important;
                }
            }

            .no-js .hero-pin {
                height: auto !important;
            }

            .no-js .hero-stage {
                position: relative !important;
                height: auto !important;
                overflow: visible !important;
            }

            .no-js .hero-slide {
                position: relative !important;
                min-height: 100svh;
                opacity: 1 !important;
                visibility: visible !important;
            }

            .no-js .hero-photo-real-wrap {
                clip-path: inset(0 0 0 0) !important;
            }
        </style>
        <noscript>
            <style>
                .hero-pin { height: auto !important; }
                .hero-stage { position: relative !important; height: auto !important; overflow: visible !important; }
                .hero-slide { position: relative !important; min-height: 100svh; opacity: 1 !important; visibility: visible !important; }
                .hero-photo-real-wrap { clip-path: inset(0 0 0 0) !important; }
                .hero-controls-ui { display: none !important; }
            </style>
        </noscript>
    @endpush

    <section
        id="pin"
        data-hero-pin
        data-slide-count="{{ $n }}"
        class="hero-pin {{ $isPinned ? '' : 'hero-pin--single' }}"
        @if ($isPinned)
            style="height: calc(100vh + ({{ $n }} - 1 + 0.5) * 85vh); height: calc(100svh + ({{ $n }} - 1 + 0.5) * 85svh);"
        @endif
        aria-label="Présentation principale de l'ITIG Don Bosco"
    >
        <div class="stage hero-stage">
            {{-- Canvas d'étincelles (particules plafonnées, pause hors écran / onglet caché) --}}
            <canvas
                data-hero-sparks
                class="pointer-events-none absolute inset-0 z-20 w-full h-full"
                aria-hidden="true"
            ></canvas>

            {{-- Annonce accessibilité lors du changement de slide --}}
            <div data-hero-live class="sr-only" aria-live="polite" aria-atomic="true">
                Slide 1 sur {{ $n }}
            </div>

            @foreach ($slides as $index => $slide)
                @php
                    $isFirst = $index === 0;
                    $desktopAvif = $slide->srcsetFor('desktop', 'avif');
                    $desktopWebp = $slide->srcsetFor('desktop', 'webp');
                    $mobileAvif = $slide->srcsetFor('mobile', 'avif');
                    $mobileWebp = $slide->srcsetFor('mobile', 'webp');
                    $fallbackSrc = $slide->image_desktop ? asset('storage/' . $slide->image_desktop) : '';
                    $focalStyle = "object-position: {$slide->focal_x}% {$slide->focal_y}%;";
                    $ov = max(0, min(80, (int) $slide->overlay_opacity)) / 100;
                    $ovBottom = min(0.92, $ov + 0.22);
                    $preloadSrc = $desktopWebp ?: $fallbackSrc;
                @endphp

                <article
                    id="slide-{{ $index + 1 }}"
                    data-hero-slide="{{ $index }}"
                    data-preload-src="{{ $preloadSrc }}"
                    class="hero-slide {{ $isFirst ? 'is-active' : '' }}"
                    @if (! $isFirst) inert @endif
                    aria-label="Slide {{ $index + 1 }} sur {{ $n }} : {{ $slide->plainTitle() }}"
                >
                    {{-- Couche 1 : Fond dominant + Bleu de plan --}}
                    <div
                        class="absolute inset-0"
                        style="background-color: {{ $slide->dominant_color ?: '#0f4c75' }};"
                    >
                        @if ($fallbackSrc)
                            <picture>
                                @if ($mobileAvif)
                                    <source media="(max-width: 767px)" type="image/avif" srcset="{{ $mobileAvif }}" sizes="100vw">
                                @endif
                                @if ($mobileWebp)
                                    <source media="(max-width: 767px)" type="image/webp" srcset="{{ $mobileWebp }}" sizes="100vw">
                                @endif
                                @if ($desktopAvif)
                                    <source type="image/avif" srcset="{{ $desktopAvif }}" sizes="100vw">
                                @endif
                                @if ($desktopWebp)
                                    <source type="image/webp" srcset="{{ $desktopWebp }}" sizes="100vw">
                                @endif
                                <img
                                    src="{{ $fallbackSrc }}"
                                    alt=""
                                    width="1920"
                                    height="1080"
                                    class="w-full h-full object-cover hero-photo-blueprint hero-kenburns"
                                    style="{{ $focalStyle }}"
                                    @if ($isFirst) fetchpriority="high" @else loading="lazy" decoding="async" @endif
                                    aria-hidden="true"
                                >
                            </picture>
                            <div class="absolute inset-0 hero-blueprint-tint" aria-hidden="true"></div>
                        @endif
                    </div>

                    {{-- Couche 2 : Photo réelle révélée par balayage clip-path (Le plan devient réalité) --}}
                    @if ($fallbackSrc)
                        <div class="hero-photo-real-wrap absolute inset-0">
                            <picture>
                                @if ($mobileAvif)
                                    <source media="(max-width: 767px)" type="image/avif" srcset="{{ $mobileAvif }}" sizes="100vw">
                                @endif
                                @if ($mobileWebp)
                                    <source media="(max-width: 767px)" type="image/webp" srcset="{{ $mobileWebp }}" sizes="100vw">
                                @endif
                                @if ($desktopAvif)
                                    <source type="image/avif" srcset="{{ $desktopAvif }}" sizes="100vw">
                                @endif
                                @if ($desktopWebp)
                                    <source type="image/webp" srcset="{{ $desktopWebp }}" sizes="100vw">
                                @endif
                                <img
                                    src="{{ $fallbackSrc }}"
                                    alt="{{ $slide->image_alt }}"
                                    width="1920"
                                    height="1080"
                                    class="w-full h-full object-cover hero-kenburns"
                                    style="{{ $focalStyle }}"
                                    @if ($isFirst) fetchpriority="high" @else loading="lazy" decoding="async" @endif
                                >
                            </picture>
                        </div>
                    @endif

                    {{-- Couche 3 : Calque SVG Plan technique (grille + traits de cotes) --}}
                    <svg
                        class="pointer-events-none absolute inset-0 w-full h-full"
                        viewBox="0 0 1440 810"
                        preserveAspectRatio="none"
                        fill="none"
                        aria-hidden="true"
                    >
                        <g stroke="#8fd0f0" stroke-width="0.9">
                            <line class="hero-svg-line" x1="72" y1="0" x2="72" y2="810" opacity="0.55" />
                            <line class="hero-svg-line" x1="1368" y1="0" x2="1368" y2="810" opacity="0.55" />
                            <line class="hero-svg-line" x1="0" y1="110" x2="1440" y2="110" opacity="0.45" />
                            <line class="hero-svg-line" x1="0" y1="700" x2="1440" y2="700" opacity="0.45" />
                            <rect class="hero-svg-line" x="110" y="140" width="1220" height="530" stroke-dasharray="6 6" opacity="0.35" />
                            <circle class="hero-svg-line" cx="720" cy="405" r="210" opacity="0.28" />
                        </g>
                    </svg>

                    {{-- Couche 4 : Dégradé de lisibilité AA aux couleurs ITIG --}}
                    <div
                        class="pointer-events-none absolute inset-0"
                        style="background: linear-gradient(180deg, rgba(15, 76, 117, {{ $ov }}) 0%, rgba(20, 64, 90, {{ $ovBottom }}) 100%);"
                        aria-hidden="true"
                    ></div>

                    {{-- Couche 5 : Contenu éditorial centré --}}
                    <div class="relative z-10 h-full max-w-5xl mx-auto px-6 md:px-12 pt-24 pb-20 flex flex-col items-center justify-center text-center text-white">
                        @if ($slide->kicker)
                            <p class="text-[11px] sm:text-xs font-semibold uppercase tracking-[0.2em] text-[#8fd0f0] mb-4">
                                {{ $slide->kicker }}
                            </p>
                        @endif

                        @if ($isFirst)
                            <h1
                                class="font-[Montserrat] font-extrabold text-[clamp(2rem,5vw,4.35rem)] leading-[1.05] tracking-[-0.03em] text-white max-w-[18ch]"
                                aria-label="{{ $slide->plainTitle() }}"
                                @if ($slide->forge_title) data-forge-title="1" @endif
                            >{!! $slide->formattedTitleHtml() !!}</h1>
                        @else
                            <h2
                                class="font-[Montserrat] font-extrabold text-[clamp(1.85rem,4.6vw,4rem)] leading-[1.06] tracking-[-0.03em] text-white max-w-[18ch]"
                                aria-label="{{ $slide->plainTitle() }}"
                                @if ($slide->forge_title) data-forge-title="1" @endif
                            >{!! $slide->formattedTitleHtml() !!}</h2>
                        @endif

                        @if ($slide->description)
                            <p class="mt-5 max-w-[56ch] text-sm sm:text-base md:text-lg leading-[1.65] text-white/90">
                                {{ $slide->description }}
                            </p>
                        @endif

                        @if (($slide->cta1_label && $slide->cta1_url) || ($slide->cta2_label && $slide->cta2_url))
                            <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                                @if ($slide->cta1_label && $slide->cta1_url)
                                    <a
                                        href="{{ $slide->cta1_url }}"
                                        class="inline-flex items-center gap-3 rounded-full bg-white text-[#0f4c75] font-semibold text-sm px-6 py-3 min-h-[44px] hover:bg-[#8fd0f0] hover:text-[#14405a] active:scale-[0.98] transition-colors duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                                    >
                                        <span>{{ $slide->cta1_label }}</span>
                                        <span class="w-6 h-6 rounded-full bg-[#0f4c75]/10 flex items-center justify-center" aria-hidden="true">↗</span>
                                    </a>
                                @endif

                                @if ($slide->cta2_label && $slide->cta2_url)
                                    <a
                                        href="{{ $slide->cta2_url }}"
                                        class="inline-flex items-center gap-2 rounded-full border border-white/60 bg-[#14405a]/45 text-white font-medium text-sm px-6 py-3 min-h-[44px] hover:bg-white/15 active:scale-[0.98] transition-colors duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                                    >
                                        <span>{{ $slide->cta2_label }}</span>
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach

            {{-- Interface de navigation & indicateurs (uniquement si >= 2 slides) --}}
            @if ($isPinned)
                {{-- Points de navigation à droite --}}
                @if ($showDots)
                    <nav
                        class="hero-controls-ui absolute right-4 sm:right-8 top-1/2 -translate-y-1/2 z-30 flex flex-col items-center gap-3"
                        aria-label="Navigation des slides"
                    >
                        @foreach ($slides as $dotIndex => $s)
                            <button
                                type="button"
                                data-hero-dot="{{ $dotIndex }}"
                                aria-label="Aller à la slide {{ $dotIndex + 1 }} sur {{ $n }}"
                                aria-current="{{ $dotIndex === 0 ? 'true' : 'false' }}"
                                class="group p-1.5 rounded-full focus-visible:outline-2 focus-visible:outline-white"
                            >
                                <span
                                    data-hero-dot-pill
                                    class="block rounded-full transition-all duration-300 {{ $dotIndex === 0 ? 'w-2.5 h-7 bg-white' : 'w-2.5 h-2.5 bg-white/45 group-hover:bg-white/80' }}"
                                ></span>
                            </button>
                        @endforeach
                    </nav>
                @endif

                {{-- Barre inférieure : compteur + progression + indice de scroll --}}
                <div class="hero-controls-ui pointer-events-none absolute bottom-5 inset-x-0 z-30 px-6 md:px-12 pb-[env(safe-area-inset-bottom,0px)]">
                    <div class="max-w-7xl mx-auto flex items-center justify-between gap-4 text-white">
                        <div class="flex items-center gap-3">
                            <span
                                data-hero-counter
                                class="font-[Montserrat] text-xs font-bold tracking-[0.14em] tabular-nums"
                            >01 / {{ str_pad((string) $n, 2, '0', STR_PAD_LEFT) }}</span>

                            <div class="w-24 sm:w-36 h-[2px] bg-white/25 overflow-hidden">
                                <div
                                    data-hero-progress
                                    class="h-full bg-[#8fd0f0] origin-left"
                                    style="transform: scaleX({{ 1 / $n }});"
                                ></div>
                            </div>
                        </div>

                        @if ($scrollHint)
                            <p
                                data-hero-scroll-hint
                                class="text-[11px] uppercase tracking-[0.16em] text-white/80 transition-opacity duration-300"
                            >
                                {{ $scrollHint }} ↓
                            </p>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </section>

    @push('scripts')
        @vite(['resources/js/hero.js'])
    @endpush
@endif
