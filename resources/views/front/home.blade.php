@extends('layouts.front')

@section('title', $site->get('seo_home_title', 'ITIG Don Bosco — Institut Technique Industriel de Goma'))
@section('description', $site->get('seo_home_description', "Depuis 1981 à Goma, l'ITIG Don Bosco forme des techniciens intègres et qualifiés en Mécanique générale, Mécanique automobile, Électricité et Électronique."))

@section('content')
    @php
        $motto = $site->get('school_motto', 'Intègre • Travailleur • Instruit • Généreux');
        $activeCount = $programs->where('status', 'active')->count();
        $upcomingCount = $programs->where('status', 'upcoming')->count();

        $slides = $heroSlides->isNotEmpty()
            ? $heroSlides
            : collect([
                (object) [
                    'eyebrow' => 'Goma • Depuis 1981 • Don Bosco',
                    'title' => $motto,
                    'subtitle' => $site->get('hero_subtitle', "Fondé en 1981 par les Salésiens de Don Bosco à Goma, l'Institut Technique Industriel forme des techniciens capables d'allier maîtrise d'atelier, rigueur scientifique et droiture morale."),
                    'cta_label' => 'Découvrir les filières',
                    'cta_url' => route('programs.index'),
                    'image_path' => $site->get('hero_image_path'),
                    'image_alt' => $site->get('hero_image_alt', "Atelier de formation technique de l'ITIG Don Bosco à Goma"),
                ],
            ]);

        $slideCount = $slides->count();
    @endphp

    {{-- HERO FULLSCREEN HORIZONTAL SCROLL-DRIVEN --}}
    <div
        data-hero-scroller
        class="relative w-full border-b border-[#e3e8f0]"
        style="height: calc({{ $slideCount }} * 100dvh);"
    >
        <div
            data-hero-viewport
            class="sticky top-0 h-[100dvh] w-full overflow-hidden bg-[#f8fafc]"
        >
            <div
                data-hero-track
                class="flex h-full"
                style="width: calc({{ $slideCount }} * 100vw);"
            >
                @foreach ($slides as $slideIndex => $slide)
                    @php
                        $hasImage = !empty($slide->image_path);
                        $titleWords = preg_split('/\s+/', trim((string) $slide->title)) ?: [];
                        $isFirstSlide = $slideIndex === 0;
                    @endphp

                    <article
                        data-hero-slide
                        class="relative w-screen shrink-0 h-full flex items-center {{ $hasImage ? 'bg-[#0b1f2c] text-white' : 'bg-[#f8fafc] text-[#111827]' }}"
                    >
                        @if ($hasImage)
                            <img
                                src="{{ asset('storage/' . $slide->image_path) }}"
                                alt="{{ $slide->image_alt ?: $slide->title }}"
                                class="absolute inset-0 w-full h-full object-cover"
                                loading="{{ $isFirstSlide ? 'eager' : 'lazy' }}"
                                @if ($isFirstSlide) fetchpriority="high" @else decoding="async" @endif
                            >
                            <div
                                class="absolute inset-0 bg-gradient-to-r from-[#0b1f2c]/90 via-[#0b1f2c]/65 to-[#0b1f2c]/30"
                                aria-hidden="true"
                            ></div>
                        @else
                            {{-- Fond architectural subtil en grille technique --}}
                            <div
                                class="absolute inset-0 pointer-events-none opacity-45"
                                style="background-image: linear-gradient(to right, #e3e8f0 1px, transparent 1px), linear-gradient(to bottom, #e3e8f0 1px, transparent 1px); background-size: 64px 64px;"
                                aria-hidden="true"
                            ></div>
                        @endif

                        <div class="relative z-10 w-full max-w-7xl mx-auto px-6 md:px-12 pt-24 pb-20">
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                                <div class="{{ $hasImage ? 'lg:col-span-9' : 'lg:col-span-7' }}">
                                    @if (!empty($slide->eyebrow))
                                        <p class="text-[11px] font-medium uppercase tracking-[0.16em] {{ $hasImage ? 'text-white/80' : 'text-[#2e7d32]' }} mb-5 flex items-center gap-3">
                                            <span class="inline-block w-6 h-[1px] {{ $hasImage ? 'bg-white/60' : 'bg-[#2e7d32]' }}" aria-hidden="true"></span>
                                            <span>{{ $slide->eyebrow }}</span>
                                        </p>
                                    @endif

                                    @if ($isFirstSlide)
                                        <h1 class="type-hero font-bold {{ $hasImage ? 'text-white' : 'text-[#134e6f]' }} max-w-[16ch]">
                                            @foreach ($titleWords as $wordIndex => $word)
                                                <span class="hero-word-clip">
                                                    <span class="hero-word" style="--word-delay: {{ $wordIndex * 45 }}ms">{{ $word }}</span>
                                                </span>@if (!$loop->last) @endif
                                            @endforeach
                                        </h1>
                                    @else
                                        <h2 class="type-hero font-bold {{ $hasImage ? 'text-white' : 'text-[#134e6f]' }} max-w-[16ch]">
                                            {{ $slide->title }}
                                        </h2>
                                    @endif

                                    @if (!empty($slide->subtitle))
                                        <p class="mt-6 max-w-[58ch] text-base md:text-lg leading-[1.68] {{ $hasImage ? 'text-white/85' : 'text-[#1e293b]' }}">
                                            {{ $slide->subtitle }}
                                        </p>
                                    @endif

                                    <div class="mt-9 flex flex-wrap items-center gap-5">
                                        @if (!empty($slide->cta_label) && !empty($slide->cta_url))
                                            <x-button-cta
                                                :href="$slide->cta_url"
                                                :variant="$hasImage ? 'ghost' : 'primary'"
                                            >
                                                {{ $slide->cta_label }}
                                            </x-button-cta>
                                        @else
                                            <x-button-cta :href="route('programs.index')" :variant="$hasImage ? 'ghost' : 'primary'">
                                                Découvrir les filières
                                            </x-button-cta>
                                        @endif

                                        <a
                                            href="{{ route('school') }}"
                                            class="group inline-flex items-center gap-2 min-h-[44px] px-2 text-sm font-medium {{ $hasImage ? 'text-white/90 hover:text-white' : 'text-[#134e6f] hover:text-[#0e3b54]' }} transition-colors duration-200"
                                        >
                                            <span>L'esprit de l'école</span>
                                            <x-icon name="arrow-up-right" class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5" />
                                        </a>
                                    </div>
                                </div>

                                @if (!$hasImage)
                                    {{-- Pièce maîtresse architecturale avec pointer-glow (c6f71c9) lorsque le slide n'a pas encore de photo --}}
                                    <div class="lg:col-span-5 hidden sm:block">
                                        <div
                                            id="itig-specimen-card"
                                            class="relative bg-white border border-[#e3e8f0] p-7 md:p-8 overflow-hidden"
                                        >
                                            <div
                                                id="itig-specimen-glow"
                                                class="pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300"
                                                aria-hidden="true"
                                            ></div>

                                            <div class="relative z-10 flex items-center justify-between pb-5 border-b border-[#e3e8f0]">
                                                <div>
                                                    <p class="text-[11px] uppercase tracking-[0.14em] text-[#475569]">Établissement salésien</p>
                                                    <p class="mt-1 font-[Montserrat] font-bold text-base text-[#134e6f]">Fondation 1981 • Goma</p>
                                                </div>
                                                <svg class="w-10 h-10 text-[#134e6f]" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.35" aria-hidden="true">
                                                    <circle cx="24" cy="24" r="19" class="emblem-stroke" />
                                                    <path d="M24 9v30M9 24h30" stroke-opacity="0.35" />
                                                    <rect x="17" y="17" width="14" height="14" />
                                                </svg>
                                            </div>

                                            <dl class="relative z-10 mt-5 space-y-3.5 text-sm">
                                                <div class="flex items-baseline justify-between gap-4">
                                                    <dt class="text-[#475569]">Filières actives</dt>
                                                    <dd class="font-[Montserrat] font-semibold text-[#134e6f] tabular-nums">{{ str_pad((string) $activeCount, 2, '0', STR_PAD_LEFT) }}</dd>
                                                </div>
                                                <div class="flex items-baseline justify-between gap-4">
                                                    <dt class="text-[#475569]">Extension prévue</dt>
                                                    <dd class="font-medium text-[#2e7d32]">
                                                        {{ $upcomingCount > 0 ? 'Construction (à venir)' : 'Pôle technique' }}
                                                    </dd>
                                                </div>
                                                <div class="flex items-baseline justify-between gap-4">
                                                    <dt class="text-[#475569]">Localisation</dt>
                                                    <dd class="text-[#111827] text-right">Karisimbi, Goma</dd>
                                                </div>
                                            </dl>

                                            <div class="relative z-10 mt-6 pt-4 border-t border-[#e3e8f0] flex items-center justify-between text-[11px] uppercase tracking-[0.12em] text-[#475569]">
                                                <span>Système Préventif</span>
                                                <span class="text-[#134e6f] font-medium">Raison • Religion • Affection</span>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Barre de contrôle horizontale du Hero --}}
            @if ($slideCount > 1)
                <div class="absolute bottom-0 inset-x-0 z-20 border-t border-[#e3e8f0]/60 bg-[#f8fafc]/85 backdrop-blur-md">
                    <div class="relative max-w-7xl mx-auto px-6 md:px-12 h-14 flex items-center justify-between gap-4">
                        <div
                            data-hero-progress
                            class="absolute top-0 left-0 right-0 h-[2px] bg-[#134e6f] origin-left"
                            style="transform: scaleX(0);"
                            aria-hidden="true"
                        ></div>

                        <div class="flex items-center gap-3">
                            <span
                                data-hero-counter
                                class="font-[Montserrat] text-xs font-semibold tracking-[0.12em] text-[#134e6f] tabular-nums"
                            >01 / {{ str_pad((string) $slideCount, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="hidden sm:inline text-xs text-[#475569]">Défilez pour parcourir les séquences</span>
                        </div>

                        <div class="flex items-center gap-2" role="group" aria-label="Navigation des slides">
                            <button
                                type="button"
                                data-hero-prev
                                class="inline-flex items-center justify-center w-8 h-8 border border-[#e3e8f0] bg-white text-[#134e6f] hover:bg-[#134e6f] hover:text-white transition-colors"
                                aria-label="Slide précédent"
                            >
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                                </svg>
                            </button>

                            <div class="flex items-center gap-1.5 px-2">
                                @foreach ($slides as $dotIndex => $s)
                                    <button
                                        type="button"
                                        data-hero-dot="{{ $dotIndex }}"
                                        aria-label="Aller au slide {{ $dotIndex + 1 }}"
                                        aria-current="{{ $dotIndex === 0 ? 'true' : 'false' }}"
                                        class="h-2 rounded-full transition-all duration-200 {{ $dotIndex === 0 ? 'w-8 bg-[#134e6f]' : 'w-2.5 bg-[#134e6f]/25' }}"
                                    ></button>
                                @endforeach
                            </div>

                            <button
                                type="button"
                                data-hero-next
                                class="inline-flex items-center justify-center w-8 h-8 border border-[#e3e8f0] bg-white text-[#134e6f] hover:bg-[#134e6f] hover:text-white transition-colors"
                                aria-label="Slide suivant"
                            >
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- 01 / ORIENTATION TECHNIQUE — L'Index Monumental des Filières --}}
    @if ($programs->isNotEmpty())
        <section class="border-b border-[#e3e8f0]">
            <div class="max-w-7xl mx-auto px-6 md:px-12 py-20 md:py-32">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
                    <div class="lg:col-span-4 lg:sticky lg:top-28" data-reveal>
                        <p class="text-[11px] font-medium uppercase tracking-[0.14em] text-[#2e7d32]">
                            01 / Orientation technique
                        </p>
                        <h2 class="mt-3 type-section font-semibold text-[#134e6f]">
                            Les filières d'atelier
                        </h2>
                        <p class="mt-4 text-sm md:text-base leading-[1.65] text-[#475569] max-w-[36ch]">
                            Un enseignement technique structuré autour de la pratique industrielle réelle et de l'exigence professionnelle à Goma.
                        </p>
                        <div class="mt-7">
                            <a
                                href="{{ route('programs.index') }}"
                                class="inline-flex items-center gap-2 text-sm font-medium text-[#134e6f] hover:text-[#0e3b54] transition-colors"
                            >
                                <span>Voir toutes les filières</span>
                                <x-icon name="arrow-up-right" class="w-4 h-4" />
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-8 border-t border-[#e3e8f0]">
                        @foreach ($programs as $index => $program)
                            @php
                                $panelId = 'program-panel-' . $program->id;
                                $isUpcoming = $program->status === 'upcoming';
                            @endphp
                            <div
                                class="program-row-wrap border-b border-[#e3e8f0]"
                                data-expanded="false"
                                data-reveal
                            >
                                <span class="program-row-accent" aria-hidden="true"></span>

                                <button
                                    type="button"
                                    data-program-trigger
                                    aria-expanded="false"
                                    aria-controls="{{ $panelId }}"
                                    class="program-trigger w-full py-6 md:py-7 pl-4 pr-2 flex items-center justify-between gap-6 text-left min-h-[44px] focus-visible:outline-2 focus-visible:outline-[#134e6f]"
                                >
                                    <div class="flex items-baseline gap-4 md:gap-7 min-w-0">
                                        <span class="font-[Montserrat] text-xs font-semibold tracking-[0.08em] text-[#475569] tabular-nums shrink-0">
                                            {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                        <div class="flex flex-wrap items-center gap-3 min-w-0">
                                            <span class="program-row-title font-[Montserrat] font-semibold text-xl md:text-2xl text-[#111827] tracking-[-0.02em]">
                                                {{ $program->name }}
                                            </span>
                                            @if ($isUpcoming)
                                                <span class="inline-flex items-center px-2.5 py-0.5 text-[11px] font-medium uppercase tracking-[0.1em] text-[#2e7d32] border border-[#2e7d32]/30 bg-[#2e7d32]/5">
                                                    Prochainement
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <span class="shrink-0 w-9 h-9 flex items-center justify-center border border-[#e3e8f0] text-[#134e6f]" aria-hidden="true">
                                        <svg class="w-4 h-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                                            <line x1="3" y1="8" x2="13" y2="8" />
                                            <line x1="8" y1="3" x2="8" y2="13" class="plus-vertical" />
                                        </svg>
                                    </span>
                                </button>

                                <div id="{{ $panelId }}" class="program-panel" data-open="false">
                                    <div class="program-panel-inner">
                                        <div class="pl-4 md:pl-14 pr-4 pb-8 pt-1 grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
                                            <div class="md:col-span-8">
                                                @if ($program->short_description)
                                                    <p class="text-sm md:text-base leading-[1.68] text-[#1e293b] max-w-[60ch]">
                                                        {{ $program->short_description }}
                                                    </p>
                                                @endif

                                                @if (!empty($program->skills_summary))
                                                    <p class="mt-3 text-xs uppercase tracking-[0.1em] text-[#475569]">
                                                        {{ $program->skills_summary }}
                                                    </p>
                                                @endif
                                            </div>

                                            <div class="md:col-span-4 md:text-right">
                                                <x-button-cta :href="route('programs.show', $program->slug)" variant="ghost">
                                                    Fiche filière
                                                </x-button-cta>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- 02 / RÉEL & REPÈRES — Chiffres vérifiés, Ateliers & Journal --}}
    @if ($keyFigures->isNotEmpty() || $atelierWorks->isNotEmpty() || $recentPosts->isNotEmpty())
        <section class="border-b border-[#e3e8f0] bg-white">
            <div class="max-w-7xl mx-auto px-6 md:px-12 py-20 md:py-32 space-y-24">
                @if ($keyFigures->isNotEmpty())
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start" data-reveal>
                        <div class="lg:col-span-4">
                            <p class="text-[11px] font-medium uppercase tracking-[0.14em] text-[#2e7d32]">
                                02 / Réel &amp; Repères
                            </p>
                            <h2 class="mt-3 type-section font-semibold text-[#134e6f]">
                                Faits documentés
                            </h2>
                            <p class="mt-4 text-sm leading-[1.65] text-[#475569] max-w-[34ch]">
                                Uniquement des repères vérifiés et publiés par la direction de l'établissement.
                            </p>
                        </div>

                        <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-3 border-t border-l border-[#e3e8f0]">
                            @foreach ($keyFigures as $figure)
                                <div class="p-7 border-r border-b border-[#e3e8f0] bg-[#f8fafc]/45">
                                    <p class="font-[Montserrat] font-bold text-3xl md:text-4xl tracking-[-0.03em] text-[#134e6f] tabular-nums">
                                        {{ $figure->value }}
                                    </p>
                                    <p class="mt-3 text-xs md:text-sm font-medium text-[#111827] leading-snug">
                                        {{ $figure->label }}
                                    </p>
                                    @if ($figure->context)
                                        <p class="mt-1.5 text-xs text-[#475569] leading-relaxed">
                                            {{ $figure->context }}
                                        </p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($atelierWorks->isNotEmpty())
                    <div data-reveal>
                        <div class="flex flex-wrap items-end justify-between gap-6 pb-6 border-b border-[#e3e8f0]">
                            <div>
                                <p class="text-[11px] font-medium uppercase tracking-[0.14em] text-[#2e7d32]">
                                    Productions d'élèves
                                </p>
                                <h2 class="mt-2 type-section font-semibold text-[#134e6f]">
                                    Ce qui sort de l'atelier
                                </h2>
                            </div>
                            <a
                                href="{{ route('posts.index', ['type' => 'atelier_work']) }}"
                                class="inline-flex items-center gap-2 text-sm font-medium text-[#134e6f] hover:text-[#0e3b54]"
                            >
                                <span>Toutes les réalisations</span>
                                <x-icon name="arrow-up-right" class="w-4 h-4" />
                            </a>
                        </div>

                        <div class="mt-10 grid grid-cols-1 md:grid-cols-2 gap-10">
                            @foreach ($atelierWorks as $work)
                                <article class="group">
                                    <a href="{{ route('posts.show', $work->slug) }}" class="block">
                                        @if ($work->cover_image_path)
                                            <div class="aspect-[4/3] overflow-hidden border border-[#e3e8f0] bg-[#f8fafc]">
                                                <img
                                                    src="{{ asset('storage/' . $work->cover_image_path) }}"
                                                    alt="{{ $work->cover_image_alt ?: $work->title }}"
                                                    class="w-full h-full object-cover editorial-zoom"
                                                    loading="lazy"
                                                    decoding="async"
                                                >
                                            </div>
                                        @endif

                                        <div class="mt-4 flex items-center justify-between gap-4 text-[11px] uppercase tracking-[0.12em] text-[#475569]">
                                            <span>{{ $work->category ?: 'Réalisation' }}</span>
                                            @if ($work->published_at)
                                                <time datetime="{{ $work->published_at->toDateString() }}">
                                                    {{ $work->published_at->translatedFormat('d M Y') }}
                                                </time>
                                            @endif
                                        </div>

                                        <h3 class="mt-2 font-[Montserrat] font-semibold text-xl text-[#111827] group-hover:text-[#134e6f] transition-colors">
                                            {{ $work->title }}
                                        </h3>

                                        @if ($work->excerpt)
                                            <p class="mt-2 text-sm leading-[1.65] text-[#475569] max-w-[58ch]">
                                                {{ $work->excerpt }}
                                            </p>
                                        @endif
                                    </a>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($recentPosts->isNotEmpty())
                    <div data-reveal>
                        <div class="flex flex-wrap items-end justify-between gap-6 pb-6 border-b border-[#e3e8f0]">
                            <div>
                                <p class="text-[11px] font-medium uppercase tracking-[0.14em] text-[#2e7d32]">
                                    Vie de l'établissement
                                </p>
                                <h2 class="mt-2 type-section font-semibold text-[#134e6f]">
                                    Journal de l'école
                                </h2>
                            </div>
                            <a
                                href="{{ route('posts.index') }}"
                                class="inline-flex items-center gap-2 text-sm font-medium text-[#134e6f] hover:text-[#0e3b54]"
                            >
                                <span>Toutes les actualités</span>
                                <x-icon name="arrow-up-right" class="w-4 h-4" />
                            </a>
                        </div>

                        <div class="divide-y divide-[#e3e8f0]">
                            @foreach ($recentPosts as $post)
                                <article class="py-6">
                                    <a href="{{ route('posts.show', $post->slug) }}" class="group grid grid-cols-1 md:grid-cols-12 gap-4 items-baseline">
                                        <div class="md:col-span-3 text-xs uppercase tracking-[0.12em] text-[#475569]">
                                            @if ($post->published_at)
                                                <time datetime="{{ $post->published_at->toDateString() }}">
                                                    {{ $post->published_at->translatedFormat('d M Y') }}
                                                </time>
                                            @endif
                                            @if ($post->category)
                                                <span class="block mt-1 text-[#2e7d32]">{{ $post->category }}</span>
                                            @endif
                                        </div>

                                        <div class="md:col-span-8">
                                            <h3 class="font-[Montserrat] font-semibold text-lg md:text-xl text-[#111827] group-hover:text-[#134e6f] transition-colors">
                                                {{ $post->title }}
                                            </h3>
                                            @if ($post->excerpt)
                                                <p class="mt-2 text-sm leading-[1.65] text-[#475569] max-w-[62ch]">
                                                    {{ $post->excerpt }}
                                                </p>
                                            @endif
                                        </div>

                                        <div class="md:col-span-1 md:text-right text-[#134e6f]">
                                            <x-icon name="arrow-up-right" class="w-4 h-4 inline transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5" />
                                        </div>
                                    </a>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- 03 / ESPRIT SALÉSIEN — Pédagogie, Direction & Seuil d'Admission --}}
    <section class="border-b border-[#e3e8f0]">
        <div class="max-w-7xl mx-auto px-6 md:px-12 py-20 md:py-32">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
                <div class="lg:col-span-7" data-reveal>
                    <p class="text-[11px] font-medium uppercase tracking-[0.14em] text-[#2e7d32]">
                        03 / Esprit salésien
                    </p>
                    <h2 class="mt-3 type-section font-semibold text-[#134e6f]">
                        Le Système Préventif de Don Bosco
                    </h2>
                    <p class="mt-5 text-base md:text-lg leading-[1.7] text-[#1e293b] max-w-[62ch]">
                        « Vivre sous le regard de Dieu, le cœur et les mains ouverts. » À l'ITIG, l'excellence technique s'appuie sur les trois piliers de Saint Jean Bosco : <strong>Raison</strong>, <strong>Religion</strong> et <strong>Affection</strong>.
                    </p>

                    <div class="mt-10 grid grid-cols-1 sm:grid-cols-3 border-t border-l border-[#e3e8f0]">
                        <div class="p-6 border-r border-b border-[#e3e8f0] bg-white">
                            <p class="font-[Montserrat] font-semibold text-base text-[#134e6f]">Raison</p>
                            <p class="mt-2 text-sm text-[#475569] leading-relaxed">Comprendre la méthode, justifier le geste et cultiver le sens critique.</p>
                        </div>
                        <div class="p-6 border-r border-b border-[#e3e8f0] bg-white">
                            <p class="font-[Montserrat] font-semibold text-base text-[#134e6f]">Religion</p>
                            <p class="mt-2 text-sm text-[#475569] leading-relaxed">Éveiller la conscience morale, la droiture et le respect de la dignité humaine.</p>
                        </div>
                        <div class="p-6 border-r border-b border-[#e3e8f0] bg-white">
                            <p class="font-[Montserrat] font-semibold text-base text-[#134e6f]">Affection</p>
                            <p class="mt-2 text-sm text-[#475569] leading-relaxed">Accompagner chaque élève par la présence éducative et la confiance.</p>
                        </div>
                    </div>

                    @if ($director)
                        <div class="mt-12 pt-10 border-t border-[#e3e8f0] flex flex-col sm:flex-row gap-6 items-start">
                            @if ($director->photo_path)
                                <img
                                    src="{{ asset('storage/' . $director->photo_path) }}"
                                    alt="{{ $director->full_name }}"
                                    class="w-20 h-20 object-cover border border-[#e3e8f0] shrink-0"
                                    loading="lazy"
                                    decoding="async"
                                >
                            @endif
                            <div>
                                @if ($director->message)
                                    <blockquote class="text-sm md:text-base italic leading-[1.68] text-[#1e293b] max-w-[60ch]">
                                        « {{ $director->message }} »
                                    </blockquote>
                                @endif
                                <p class="mt-3 font-[Montserrat] font-semibold text-sm text-[#134e6f]">
                                    {{ $director->full_name }}
                                </p>
                                <p class="text-xs uppercase tracking-[0.12em] text-[#475569]">
                                    {{ $director->role }}
                                </p>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="lg:col-span-5" data-reveal>
                    <div class="bg-white border border-[#e3e8f0] p-8 md:p-10">
                        <p class="text-[11px] font-medium uppercase tracking-[0.14em] text-[#2e7d32]">
                            Admissions &amp; Secrétariat
                        </p>
                        <h3 class="mt-3 font-[Montserrat] font-semibold text-2xl text-[#134e6f]">
                            {{ ($siteSettings['admissions_open'] ?? '1') === '1' ? 'Rejoindre l\'ITIG Don Bosco' : 'Informations d\'orientation' }}
                        </h3>
                        <p class="mt-4 text-sm leading-[1.68] text-[#475569]">
                            Consultez les conditions d'admission, déposez une demande d'orientation ou prenez contact avec l'établissement à Goma.
                        </p>

                        <div class="mt-7 flex flex-wrap gap-4">
                            <x-button-cta :href="route('admissions.create')" variant="primary">
                                {{ $site->get('admissions_cta_label', 'Admissions') }}
                            </x-button-cta>
                            <x-button-cta :href="route('contact.create')" variant="ghost">
                                Nous contacter
                            </x-button-cta>
                        </div>

                        @if ($site->get('contact_address'))
                            <div class="mt-8 pt-6 border-t border-[#e3e8f0] text-xs text-[#475569] space-y-1">
                                <p class="uppercase tracking-[0.12em] text-[#111827] font-medium">Localisation</p>
                                <p>{{ $site->get('contact_address') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
