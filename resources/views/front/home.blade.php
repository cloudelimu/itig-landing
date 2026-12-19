@extends('layouts.front')

@section('title', $site->get('seo_home_title', 'ITIG Don Bosco — Institut Technique Industriel de Goma'))
@section('description', $site->get('seo_home_description', "Depuis 1981 à Goma, l'ITIG Don Bosco forme des techniciens intègres et qualifiés en Mécanique générale, Mécanique automobile, Électricité et Électronique."))

@section('content')
    <x-hero-pinned :slides="$heroSlides" :site="$site" />

    {{-- Parcours de formation --}}
    @if ($programs->isNotEmpty())
        <section class="border-b border-[#e3e8f0]">
            <div class="max-w-7xl mx-auto px-6 md:px-12 py-20 md:py-32">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
                    <div class="lg:col-span-4 lg:sticky lg:top-28" data-reveal>
                        <p class="text-base font-medium text-[#2e7d32]">
                            Orientation technique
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
                        @foreach ($programs as $program)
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
                                        <div class="flex flex-wrap items-center gap-3 min-w-0">
                                            <span class="program-row-title font-[Montserrat] font-semibold text-xl md:text-2xl text-[#111827] tracking-[-0.02em]">
                                                {{ $program->name }}
                                            </span>
                                            @if ($isUpcoming)
                                                <span class="inline-flex items-center px-2.5 py-1 text-sm font-medium text-[#2e7d32]">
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
                                                @if ($program->summary)
                                                    <p class="text-sm md:text-base leading-[1.68] text-[#1e293b] max-w-[60ch]">
                                                    {{ $program->summary }}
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

    {{-- Repères, productions d'atelier et actualités --}}
    @if ($keyFigures->isNotEmpty() || $atelierWorks->isNotEmpty() || $recentPosts->isNotEmpty())
        <section class="border-b border-[#e3e8f0] bg-white">
            <div class="max-w-7xl mx-auto px-6 md:px-12 py-20 md:py-32 space-y-24">
                @if ($keyFigures->isNotEmpty())
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start" data-reveal>
                        <div class="lg:col-span-4">
                            <p class="text-base font-medium text-[#2e7d32]">
                                Réel &amp; repères
                            </p>
                            <h2 class="mt-3 type-section font-semibold text-[#134e6f]">
                                Faits documentés
                            </h2>
                            <p class="mt-4 text-sm leading-[1.65] text-[#475569] max-w-[34ch]">
                                Uniquement des repères vérifiés et publiés par la direction de l'établissement.
                            </p>
                        </div>

                        <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-3 gap-x-10 gap-y-12 border-t border-[#e3e8f0] pt-8">
                            @foreach ($keyFigures as $figure)
                                <div class="space-y-3">
                                    <p class="font-display font-bold text-4xl md:text-5xl tracking-[-0.04em] text-[#134e6f] tabular-nums">
                                        {{ $figure->value }}
                                    </p>
                                    <p class="text-base font-medium text-[#111827] leading-snug">
                                        {{ $figure->label }}
                                    </p>
                                    @if ($figure->context)
                                        <p class="text-sm text-[#475569] leading-relaxed">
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
                                <p class="text-base font-medium text-[#2e7d32]">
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
                                        @if ($work->image_path)
                                            <div class="aspect-[4/3] overflow-hidden border border-[#e3e8f0] bg-[#f8fafc]">
                                                <img
                                                    src="{{ asset('storage/' . $work->image_path) }}"
                                                    alt="{{ $work->title }}"
                                                    class="w-full h-full object-cover editorial-zoom"
                                                    loading="lazy"
                                                    decoding="async"
                                                >
                                            </div>
                                        @endif

                                        <div class="mt-4 flex items-center justify-between gap-4 text-sm text-[#475569]">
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
                                <p class="text-base font-medium text-[#2e7d32]">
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
                                        <div class="md:col-span-3 text-sm text-[#475569]">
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

    {{-- Pédagogie salésienne --}}
    <section class="border-b border-[#e3e8f0]">
        <div class="max-w-7xl mx-auto px-6 md:px-12 py-20 md:py-32">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
                <div class="lg:col-span-7" data-reveal>
                    <p class="text-base font-medium text-[#2e7d32]">
                        Esprit salésien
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
                                    alt="{{ $director->name }}"
                                    class="w-20 h-20 object-cover border border-[#e3e8f0] shrink-0"
                                    loading="lazy"
                                    decoding="async"
                                >
                            @endif
                            <div>
                                @if ($director->quote)
                                    <blockquote class="text-sm md:text-base italic leading-[1.68] text-[#1e293b] max-w-[60ch]">
                                        « {{ $director->quote }} »
                                    </blockquote>
                                @endif
                                <p class="mt-3 font-[Montserrat] font-semibold text-sm text-[#134e6f]">
                                    {{ $director->name }}
                                </p>
                                <p class="text-sm text-[#475569]">
                                    {{ $director->role_title }}
                                </p>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="lg:col-span-5" data-reveal>
                    <div class="bg-white border border-[#e3e8f0] p-8 md:p-10">
                        <p class="text-base font-medium text-[#2e7d32]">
                            Admissions &amp; Secrétariat
                        </p>
                        <h3 class="mt-3 font-[Montserrat] font-semibold text-2xl text-[#134e6f]">
                            {{ $site->bool('admissions_open', true) ? 'Rejoindre l\'ITIG Don Bosco' : 'Informations d\'orientation' }}
                        </h3>
                        <p class="mt-4 text-sm leading-[1.68] text-[#475569]">
                            Consultez les conditions d'admission, déposez une demande d'orientation ou prenez contact avec l'établissement à Goma.
                        </p>

                        <div class="mt-7 flex flex-wrap gap-4">
                            @if ($site->bool('admissions_open', true))
                                <x-button-cta :href="route('admissions.create')" variant="primary">
                                    {{ $site->get('admissions_cta_label', 'Admissions') }}
                                </x-button-cta>
                            @endif
                            <x-button-cta :href="route('contact.create')" variant="ghost">
                                Nous contacter
                            </x-button-cta>
                        </div>

                        @if ($site->get('contact_address'))
                            <div class="mt-8 pt-6 border-t border-[#e3e8f0] text-sm text-[#475569] space-y-1">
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
