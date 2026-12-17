@extends('layouts.front')

@section('title', $site->get('seo_home_title', 'ITIG Don Bosco Goma — Intègre, Travailleur, Instruit, Généreux'))
@section('description', $site->get('seo_home_description', "Depuis 1981 à Goma, l'ITIG Don Bosco forme des techniciens intègres et qualifiés en Mécanique générale, Mécanique automobile, Électricité et Électronique."))

@section('content')
    @php
        $motto = $site->get('school_motto', 'Intègre • Travailleur • Instruit • Généreux');
        $mottoWords = preg_split('/\s+/', trim($motto)) ?: [];
        $activeCount = $programs->where('status', 'active')->count();
        $upcomingCount = $programs->where('status', 'upcoming')->count();
    @endphp

    {{-- ACTE I — Devise-Manifeste & Repère Architectural --}}
    <section class="max-w-7xl mx-auto px-6 md:px-12 pt-16 md:pt-28 pb-20 md:pb-32">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-12 items-end">
            <div class="lg:col-span-8 space-y-8">
                <p class="text-xs uppercase tracking-[0.14em] text-[#475569] font-medium">
                    {{ $site->get('hero_eyebrow', 'GOMA • DEPUIS 1981 • DON BOSCO') }}
                </p>

                <h1 class="type-hero font-bold text-[#134e6f]" aria-label="{{ $motto }}">
                    <span aria-hidden="true">
                        @foreach($mottoWords as $wIndex => $word)
                            <span class="hero-word-clip"><span class="hero-word" style="--word-delay: {{ $wIndex * 50 }}ms">{{ $word }}</span></span>@if(!$loop->last) @endif
                        @endforeach
                    </span>
                </h1>

                <p class="text-base sm:text-lg leading-[1.65] text-[#1e293b] max-w-[60ch]">
                    {{ $site->get('hero_lead', "Formation technique industrielle et éducation humaine dans l'esprit de Saint Jean Bosco, au service des jeunes de Goma.") }}
                </p>

                <div class="flex flex-wrap items-center gap-6 pt-2">
                    <x-button-cta :href="route('programs.index')" variant="primary" icon="arrow-up-right">
                        Découvrir les filières
                    </x-button-cta>

                    <a href="{{ route('school') }}"
                       class="group inline-flex items-center gap-2 text-sm font-medium text-[#134e6f] hover:text-[#0e3b54] min-h-[48px] py-2 border-b border-[#e3e8f0] hover:border-[#134e6f] transition-colors">
                        <span>L'esprit de l'école</span>
                        <x-icon name="arrow-right" class="w-4 h-4 transition-transform duration-200 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:translate-x-1" />
                    </a>
                </div>
            </div>

            {{-- Colonne droite architecturale ouverte (filet 1px, emblème géométrique fin, 1981) --}}
            <div class="lg:col-span-4 lg:border-l lg:border-[#e3e8f0] lg:pl-10 space-y-7">
                <div class="flex items-center justify-between">
                    {{-- Emblème géométrique d'atelier (compas & précision) --}}
                    <svg class="w-10 h-10 text-[#134e6f]" viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="1.25" aria-hidden="true">
                        <circle class="emblem-stroke" cx="20" cy="20" r="17" />
                        <path class="emblem-stroke" d="M20 3v34M3 20h34" stroke-opacity="0.35" />
                        <circle cx="20" cy="20" r="3" fill="#2e7d32" stroke="none" />
                    </svg>
                    <span class="text-[11px] uppercase tracking-[0.14em] text-[#475569]">
                        Nord-Kivu • RDC
                    </span>
                </div>

                <div class="space-y-1.5">
                    <p class="font-display font-bold text-6xl tracking-[-0.04em] text-[#134e6f] tabular-nums leading-none">
                        1981
                    </p>
                    <p class="text-xs leading-[1.6] text-[#475569]">
                        {{ $site->get('school_tutelle', 'Don Bosco • Vice-Province ACE Saint Joseph') }}
                    </p>
                </div>

                <div class="pt-5 border-t border-[#e3e8f0] grid grid-cols-2 gap-4 text-xs">
                    <div>
                        <p class="text-[#475569] uppercase tracking-[0.12em] text-[10px]">Filières actives</p>
                        <p class="font-display font-bold text-2xl text-[#111827] mt-1 tabular-nums">{{ $activeCount }}</p>
                    </div>
                    @if($upcomingCount > 0)
                        <div>
                            <p class="text-[#475569] uppercase tracking-[0.12em] text-[10px]">En préparation</p>
                            <p class="font-display font-semibold text-sm text-[#2e7d32] mt-2">
                                +{{ $upcomingCount }} Construction
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Grande photographie authentique d'atelier encadrée 1px solid #e3e8f0, zéro texte ni badge superposé --}}
        @if($site->filled('hero_image_path'))
            <div class="mt-16 md:mt-24" data-reveal>
                <x-editorial-frame
                    :src="asset('storage/' . $site->get('hero_image_path'))"
                    :alt="$site->get('hero_image_alt', 'Atelier de formation technique de l\'ITIG Don Bosco à Goma')"
                    aspect="aspect-[16/9] md:aspect-[21/9]"
                    :eager="true"
                />
            </div>
        @endif
    </section>

    {{-- ACTE II — L'Index Monumental des Filières (Monograph Split avec colonne gauche fixe) --}}
    @if($programs->isNotEmpty())
        <section class="border-t border-[#e3e8f0]">
            <div class="max-w-7xl mx-auto px-6 md:px-12 py-20 md:py-32" data-reveal>
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                    <div class="lg:col-span-4 lg:sticky lg:top-28 space-y-5">
                        <p class="text-xs uppercase tracking-[0.14em] text-[#475569] font-medium tabular-nums">
                            02 / Orientation technique
                        </p>
                        <h2 class="type-section font-semibold text-[#134e6f]">
                            Les Filières de l'ITIG
                        </h2>
                        <p class="text-sm leading-[1.65] text-[#475569] max-w-[34ch]">
                            Sélectionnez une filière pour consulter ses objectifs, son esprit d'atelier et son accès.
                        </p>
                        <a href="{{ route('programs.index') }}"
                           class="group inline-flex items-center gap-2 text-sm font-medium text-[#134e6f] hover:text-[#0e3b54] min-h-[44px] py-2">
                            <span>Toutes les filières</span>
                            <x-icon name="arrow-right" class="w-4 h-4 transition-transform duration-200 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:translate-x-1" />
                        </a>
                    </div>

                    <div class="lg:col-span-8 border-t border-[#e3e8f0]">
                        @foreach($programs as $index => $program)
                            <x-program-row
                                :program="$program"
                                :index="$index"
                                :admissionsOpen="$site->bool('admissions_open', true)"
                            />
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ACTE III — Repères Vérifiés & Œuvres d'Atelier (strictement conditionnel) --}}
    @if($keyFigures->isNotEmpty() || $atelierWorks->isNotEmpty() || $recentPosts->isNotEmpty())
        <section class="border-t border-[#e3e8f0]">
            <div class="max-w-7xl mx-auto px-6 md:px-12 py-20 md:py-32" data-reveal>
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                    <div class="lg:col-span-4 lg:sticky lg:top-28 space-y-4">
                        <p class="text-xs uppercase tracking-[0.14em] text-[#475569] font-medium tabular-nums">
                            03 / Réel &amp; Repères
                        </p>
                        <h2 class="type-section font-semibold text-[#134e6f]">
                            L'ancrage à Goma
                        </h2>
                        <p class="text-sm leading-[1.65] text-[#475569] max-w-[34ch]">
                            Faits vérifiés, travaux d'atelier et actualités publiés par l'établissement.
                        </p>
                    </div>

                    <div class="lg:col-span-8 space-y-20">
                        @if($keyFigures->isNotEmpty())
                            <div class="grid grid-cols-1 sm:grid-cols-2 border-t border-l border-[#e3e8f0]">
                                @foreach($keyFigures as $figure)
                                    <div class="p-8 border-r border-b border-[#e3e8f0] bg-white space-y-2">
                                        <p class="font-display font-bold text-4xl sm:text-5xl tracking-[-0.03em] text-[#134e6f] tabular-nums">
                                            {{ $figure->value }}
                                        </p>
                                        <p class="text-sm font-medium text-[#111827]">
                                            {{ $figure->label }}
                                        </p>
                                        @if($figure->context)
                                            <p class="text-xs leading-[1.6] text-[#475569]">
                                                {{ $figure->context }}
                                            </p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @if($atelierWorks->isNotEmpty())
                            <div class="space-y-8">
                                <div class="flex items-end justify-between border-b border-[#e3e8f0] pb-4">
                                    <h3 class="font-display font-semibold text-xl text-[#134e6f]">Ce qui sort de l'atelier</h3>
                                    <a href="{{ route('posts.index', ['type' => 'atelier_work']) }}" class="text-xs uppercase tracking-[0.12em] font-medium text-[#134e6f] hover:underline">
                                        Tout voir
                                    </a>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                                    @foreach($atelierWorks as $work)
                                        <article class="group border-b border-[#e3e8f0] pb-6 flex flex-col gap-4">
                                            @if($work->image_path)
                                                <a href="{{ route('posts.show', $work->slug) }}" class="block">
                                                    <x-editorial-frame
                                                        :src="asset('storage/' . $work->image_path)"
                                                        :alt="$work->title"
                                                        aspect="aspect-[4/3]"
                                                        :interactive="true"
                                                    />
                                                </a>
                                            @endif
                                            <div class="space-y-2">
                                                <div class="flex flex-wrap items-center gap-3 text-xs uppercase tracking-[0.12em] text-[#475569]">
                                                    @if($work->published_at)
                                                        <time datetime="{{ $work->published_at->toDateString() }}">
                                                            {{ $work->published_at->translatedFormat('d M Y') }}
                                                        </time>
                                                    @endif
                                                    @if($work->context_note)
                                                        <span>• {{ $work->context_note }}</span>
                                                    @endif
                                                </div>
                                                <h4 class="font-display font-semibold text-lg text-[#111827] group-hover:text-[#134e6f] transition-colors">
                                                    <a href="{{ route('posts.show', $work->slug) }}">{{ $work->title }}</a>
                                                </h4>
                                                @if($work->excerpt)
                                                    <p class="text-sm leading-[1.65] text-[#475569]">{{ $work->excerpt }}</p>
                                                @endif
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if($recentPosts->isNotEmpty())
                            <div class="space-y-6">
                                <div class="flex items-end justify-between border-b border-[#e3e8f0] pb-4">
                                    <h3 class="font-display font-semibold text-xl text-[#134e6f]">Réel &amp; Actualités</h3>
                                    <a href="{{ route('posts.index') }}" class="text-xs uppercase tracking-[0.12em] font-medium text-[#134e6f] hover:underline">
                                        Toutes les actualités
                                    </a>
                                </div>

                                <div class="divide-y divide-[#e3e8f0] border-b border-[#e3e8f0]">
                                    @foreach($recentPosts as $post)
                                        <article class="py-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                            <div class="space-y-1.5 max-w-[60ch]">
                                                <div class="flex flex-wrap items-center gap-3 text-xs uppercase tracking-[0.12em] text-[#475569]">
                                                    @if($post->published_at)
                                                        <time datetime="{{ $post->published_at->toDateString() }}">
                                                            {{ $post->published_at->translatedFormat('d M Y') }}
                                                        </time>
                                                    @endif
                                                    @if($post->category)
                                                        <span class="text-[#2e7d32] font-medium">{{ $post->category }}</span>
                                                    @endif
                                                </div>
                                                <h4 class="font-display font-semibold text-lg text-[#111827]">
                                                    <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-[#134e6f] transition-colors">
                                                        {{ $post->title }}
                                                    </a>
                                                </h4>
                                                @if($post->excerpt)
                                                    <p class="text-sm leading-[1.65] text-[#475569]">{{ $post->excerpt }}</p>
                                                @endif
                                            </div>
                                            <a href="{{ route('posts.show', $post->slug) }}"
                                               class="group inline-flex items-center gap-2 text-sm font-medium text-[#134e6f] shrink-0 min-h-[44px]">
                                                <span>Lire</span>
                                                <x-icon name="arrow-right" class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" />
                                            </a>
                                        </article>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ACTE IV — Pédagogie Salésienne, Direction & Seuil d'Admission --}}
    <section class="border-t border-[#e3e8f0]">
        <div class="max-w-7xl mx-auto px-6 md:px-12 py-20 md:py-32" data-reveal>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                <div class="lg:col-span-4 lg:sticky lg:top-28 space-y-4">
                    <p class="text-xs uppercase tracking-[0.14em] text-[#2e7d32] font-medium tabular-nums">
                        04 / Esprit salésien
                    </p>
                    <h2 class="type-section font-semibold text-[#134e6f]">
                        Système Préventif
                    </h2>
                    <p class="text-sm italic leading-[1.65] text-[#475569] max-w-[34ch]">
                        « Vivre sous le regard de Dieu, le cœur et les mains ouverts. »
                    </p>
                </div>

                <div class="lg:col-span-8 space-y-14">
                    <div class="grid grid-cols-1 sm:grid-cols-3 border-t border-b border-[#e3e8f0] divide-y sm:divide-y-0 sm:divide-x divide-[#e3e8f0]">
                        <div class="py-7 sm:pr-7 space-y-2">
                            <p class="text-[11px] uppercase tracking-[0.14em] text-[#475569]">Pilier 01</p>
                            <p class="font-display font-semibold text-xl text-[#134e6f]">Raison</p>
                            <p class="text-sm leading-[1.65] text-[#475569]">Rigueur intellectuelle, clarté des règles et maîtrise technique.</p>
                        </div>
                        <div class="py-7 sm:px-7 space-y-2">
                            <p class="text-[11px] uppercase tracking-[0.14em] text-[#475569]">Pilier 02</p>
                            <p class="font-display font-semibold text-xl text-[#134e6f]">Religion</p>
                            <p class="text-sm leading-[1.65] text-[#475569]">Droiture intérieure et sens du service désintéressé.</p>
                        </div>
                        <div class="py-7 sm:pl-7 space-y-2">
                            <p class="text-[11px] uppercase tracking-[0.14em] text-[#475569]">Pilier 03</p>
                            <p class="font-display font-semibold text-xl text-[#134e6f]">Affection</p>
                            <p class="text-sm leading-[1.65] text-[#475569]">Présence éducative bienveillante et fraternité d'atelier.</p>
                        </div>
                    </div>

                    @if($director)
                        <div class="flex flex-col sm:flex-row items-start gap-6 pb-10 border-b border-[#e3e8f0]">
                            @if($director->photo_path)
                                <div class="w-20 h-20 shrink-0 border border-[#e3e8f0] overflow-hidden bg-white">
                                    <img
                                        src="{{ asset('storage/' . $director->photo_path) }}"
                                        alt="{{ $director->name }}"
                                        width="80"
                                        height="80"
                                        loading="lazy"
                                        decoding="async"
                                        class="w-full h-full object-cover"
                                    >
                                </div>
                            @endif

                            <div class="space-y-2.5 max-w-[60ch]">
                                @if($director->quote)
                                    <blockquote class="text-base leading-[1.65] text-[#1e293b]">
                                        « {{ $director->quote }} »
                                    </blockquote>
                                @endif
                                <p class="text-xs uppercase tracking-[0.12em] font-medium text-[#134e6f]">
                                    {{ $director->name }} — <span class="text-[#475569]">{{ $director->role_title }}</span>
                                </p>
                            </div>
                        </div>
                    @endif

                    <div class="border border-[#e3e8f0] bg-white p-8 md:p-10 flex flex-col md:flex-row md:items-center justify-between gap-8">
                        <div class="space-y-2 max-w-[46ch]">
                            <p class="text-xs uppercase tracking-[0.14em] text-[#2e7d32] font-medium">
                                Seuil d'admission
                            </p>
                            <h3 class="font-display font-semibold text-2xl tracking-[-0.02em] text-[#134e6f]">
                                Rejoindre l'ITIG Don Bosco
                            </h3>
                            <p class="text-sm leading-[1.65] text-[#475569]">
                                {{ $site->get('admissions_status_note', "Consultez les consignes du secrétariat de l'ITIG à Goma ou déposez une demande d'orientation en ligne.") }}
                            </p>
                        </div>

                        <div class="flex flex-col sm:flex-row md:flex-col gap-3 shrink-0">
                            @if($site->bool('admissions_open', true))
                                <x-button-cta :href="route('admissions.create')" variant="primary" icon="arrow-up-right">
                                    Pré-inscription
                                </x-button-cta>
                            @endif

                            <x-button-cta :href="route('contact.create')" variant="outline" icon="arrow-right">
                                Contact
                            </x-button-cta>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
