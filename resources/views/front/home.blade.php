@extends('layouts.front')

@section('title', $site->get('seo_home_title', 'ITIG Don Bosco Goma — Intègre, Travailleur, Instruit, Généreux'))
@section('description', $site->get('seo_home_description', "Depuis 1981 à Goma, l'ITIG Don Bosco forme des techniciens intègres et qualifiés en Mécanique générale, Mécanique automobile, Électricité et Électronique."))

@section('content')
    @php
        $motto = $site->get('school_motto', 'Intègre • Travailleur • Instruit • Généreux');
        $activeCount = $programs->where('status', 'active')->count();
        $upcomingCount = $programs->where('status', 'upcoming')->count();
    @endphp

    {{-- ACTE I — Devise-Manifeste & Photographie d'Atelier / Ancrage --}}
    <section class="max-w-7xl mx-auto px-6 md:px-12 pt-16 md:pt-24 pb-20 md:pb-32">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-12 items-start">
            <div class="lg:col-span-8 space-y-8">
                <p class="text-xs uppercase tracking-[0.14em] text-[#475569] font-medium">
                    {{ $site->get('hero_eyebrow', 'GOMA • DEPUIS 1981 • DON BOSCO') }}
                </p>

                <h1 class="type-hero font-bold text-[#134e6f]">
                    {{ $motto }}
                </h1>

                <p class="text-base sm:text-lg leading-[1.65] text-[#1e293b] max-w-[62ch]">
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

            {{-- Unique bloc d'ancrage ciblé (remplacé par la vraie photo d'atelier dès qu'elle est saisie dans le back-office) --}}
            <div class="lg:col-span-4">
                @if(!$site->filled('hero_image_path'))
                    <div id="itig-specimen-card"
                         class="relative overflow-hidden bg-[#134e6f] text-white p-8 sm:p-9 space-y-8 border border-[#134e6f]">
                        <div id="itig-specimen-glow" class="pointer-events-none absolute inset-0 opacity-85" aria-hidden="true"></div>

                        <div class="relative flex items-center justify-between border-b border-white/15 pb-5">
                            <div>
                                <p class="text-[11px] uppercase tracking-[0.16em] text-white/70">Établissement Salésien</p>
                                <p class="font-display font-semibold text-sm mt-1">ITIG Don Bosco • Goma</p>
                            </div>
                            <img src="{{ asset('images/logo.png') }}" alt="" class="h-9 w-9 object-contain bg-white p-1" width="36" height="36">
                        </div>

                        <div class="relative space-y-2">
                            <p class="font-display font-bold text-5xl sm:text-6xl tracking-[-0.04em] tabular-nums leading-none">
                                1981
                            </p>
                            <p class="text-sm text-white/80 leading-[1.6]">
                                Fondation à Goma, Nord-Kivu • {{ $site->get('school_tutelle', 'Don Bosco • Vice-Province ACE Saint Joseph') }}
                            </p>
                        </div>

                        <div class="relative grid grid-cols-2 gap-4 pt-5 border-t border-white/15 text-xs">
                            <div>
                                <p class="text-white/65 uppercase tracking-[0.14em] text-[10px]">Filières actives</p>
                                <p class="font-display font-bold text-2xl mt-1 tabular-nums">{{ $activeCount }}</p>
                            </div>
                            @if($upcomingCount > 0)
                                <div>
                                    <p class="text-white/65 uppercase tracking-[0.14em] text-[10px]">En préparation</p>
                                    <p class="font-display font-semibold text-sm mt-2 text-[#a7f3d0]">
                                        +{{ $upcomingCount }} Construction
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Grande photographie authentique d'atelier encadrée 1px solid #e3e8f0, zéro texte ni badge superposé --}}
        @if($site->filled('hero_image_path'))
            <div class="mt-14 md:mt-20" data-reveal>
                <x-editorial-frame
                    :src="asset('storage/' . $site->get('hero_image_path'))"
                    :alt="$site->get('hero_image_alt', 'Atelier de formation technique de l\'ITIG Don Bosco à Goma')"
                    aspect="aspect-[16/9] md:aspect-[21/9]"
                    :eager="true"
                />
            </div>
        @endif
    </section>

    {{-- ACTE II — L'Index Monumental des Filières --}}
    @if($programs->isNotEmpty())
        <section class="border-t border-[#e3e8f0]">
            <div class="max-w-7xl mx-auto px-6 md:px-12 py-20 md:py-32" data-reveal>
                <x-section-header
                    eyebrow="Acte II • Orientation technique"
                    title="Les Filières de l'ITIG"
                    :actionHref="route('programs.index')"
                    actionLabel="Toutes les filières"
                />

                <div>
                    @foreach($programs as $index => $program)
                        <x-program-row
                            :program="$program"
                            :index="$index"
                            :admissionsOpen="$site->bool('admissions_open', true)"
                        />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ACTE III — Repères Vérifiés & Œuvres d'Atelier (strictement conditionnel) --}}
    @if($keyFigures->isNotEmpty() || $atelierWorks->isNotEmpty() || $recentPosts->isNotEmpty())
        <section class="border-t border-[#e3e8f0]">
            <div class="max-w-7xl mx-auto px-6 md:px-12 py-20 md:py-32 space-y-24" data-reveal>
                @if($keyFigures->isNotEmpty())
                    <div class="space-y-10">
                        <x-section-header
                            eyebrow="Acte III • Repères vérifiés"
                            title="L'ancrage à Goma"
                        />

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 border-t border-l border-[#e3e8f0]">
                            @foreach($keyFigures as $figure)
                                <div class="p-8 border-r border-b border-[#e3e8f0] bg-white space-y-2">
                                    <p class="font-display font-bold text-3xl sm:text-4xl tracking-[-0.03em] text-[#134e6f] tabular-nums">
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
                    </div>
                @endif

                @if($atelierWorks->isNotEmpty())
                    <div class="space-y-10">
                        <x-section-header
                            eyebrow="Ce qui sort de l'atelier"
                            title="Réalisations & Travaux pratiques"
                            :actionHref="route('posts.index', ['type' => 'atelier_work'])"
                            actionLabel="Toutes les réalisations"
                        />

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                            @foreach($atelierWorks as $work)
                                <article class="group border-b border-[#e3e8f0] pb-8 flex flex-col gap-5">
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

                                    <div class="space-y-2.5 max-w-[62ch]">
                                        <div class="flex flex-wrap items-center gap-3 text-xs uppercase tracking-[0.14em] text-[#475569]">
                                            @if($work->published_at)
                                                <time datetime="{{ $work->published_at->toDateString() }}">
                                                    {{ $work->published_at->translatedFormat('d M Y') }}
                                                </time>
                                            @endif
                                            @if($work->context_note)
                                                <span>• {{ $work->context_note }}</span>
                                            @endif
                                        </div>

                                        <h3 class="font-display font-semibold text-xl tracking-[-0.02em] text-[#111827] group-hover:text-[#134e6f] transition-colors">
                                            <a href="{{ route('posts.show', $work->slug) }}">{{ $work->title }}</a>
                                        </h3>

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
                    <div class="space-y-10">
                        <x-section-header
                            eyebrow="Vie de l'établissement"
                            title="Réel & Actualités"
                            :actionHref="route('posts.index')"
                            actionLabel="Toutes les actualités"
                        />

                        <div class="divide-y divide-[#e3e8f0] border-b border-[#e3e8f0]">
                            @foreach($recentPosts as $post)
                                <article class="py-7 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                                    <div class="space-y-2 max-w-[65ch]">
                                        <div class="flex flex-wrap items-center gap-3 text-xs uppercase tracking-[0.14em] text-[#475569]">
                                            @if($post->published_at)
                                                <time datetime="{{ $post->published_at->toDateString() }}">
                                                    {{ $post->published_at->translatedFormat('d M Y') }}
                                                </time>
                                            @endif
                                            @if($post->category)
                                                <span class="text-[#2e7d32] font-medium">{{ $post->category }}</span>
                                            @endif
                                        </div>

                                        <h3 class="font-display font-semibold text-lg sm:text-xl tracking-[-0.015em] text-[#111827]">
                                            <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-[#134e6f] transition-colors">
                                                {{ $post->title }}
                                            </a>
                                        </h3>

                                        @if($post->excerpt)
                                            <p class="text-sm leading-[1.65] text-[#475569]">{{ $post->excerpt }}</p>
                                        @endif
                                    </div>

                                    <a href="{{ route('posts.show', $post->slug) }}"
                                       class="group inline-flex items-center gap-2 text-sm font-medium text-[#134e6f] shrink-0 min-h-[44px]">
                                        <span>Lire</span>
                                        <x-icon name="arrow-right" class="w-4 h-4 transition-transform duration-200 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:translate-x-1" />
                                    </a>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- ACTE IV — Pédagogie Salésienne, Direction & Seuil d'Admission --}}
    <section class="border-t border-[#e3e8f0]">
        <div class="max-w-7xl mx-auto px-6 md:px-12 py-20 md:py-32" data-reveal>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
                <div class="lg:col-span-7 space-y-10">
                    <div class="space-y-3">
                        <p class="text-xs uppercase tracking-[0.14em] text-[#2e7d32] font-medium">
                            Acte IV • Pédagogie salésienne
                        </p>
                        <h2 class="type-section font-semibold text-[#134e6f]">
                            Le Système Préventif de Don Bosco
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 border-t border-b border-[#e3e8f0] divide-y sm:divide-y-0 sm:divide-x divide-[#e3e8f0]">
                        <div class="py-6 sm:pr-6 space-y-1.5">
                            <p class="text-[11px] uppercase tracking-[0.14em] text-[#475569]">Pilier 01</p>
                            <p class="font-display font-semibold text-xl text-[#134e6f]">Raison</p>
                            <p class="text-xs leading-[1.6] text-[#475569]">Rigueur intellectuelle, clarté des règles et maîtrise technique.</p>
                        </div>
                        <div class="py-6 sm:px-6 space-y-1.5">
                            <p class="text-[11px] uppercase tracking-[0.14em] text-[#475569]">Pilier 02</p>
                            <p class="font-display font-semibold text-xl text-[#134e6f]">Religion</p>
                            <p class="text-xs leading-[1.6] text-[#475569]">Droiture intérieure et sens du service désintéressé.</p>
                        </div>
                        <div class="py-6 sm:pl-6 space-y-1.5">
                            <p class="text-[11px] uppercase tracking-[0.14em] text-[#475569]">Pilier 03</p>
                            <p class="font-display font-semibold text-xl text-[#134e6f]">Affection</p>
                            <p class="text-xs leading-[1.6] text-[#475569]">Présence éducative bienveillante et fraternité d'atelier.</p>
                        </div>
                    </div>

                    <p class="text-base sm:text-lg leading-[1.65] text-[#1e293b] max-w-[62ch]">
                        <span class="italic text-[#134e6f] font-medium">« Vivre sous le regard de Dieu, le cœur et les mains ouverts. »</span>
                    </p>

                    @if($director)
                        <div class="pt-8 border-t border-[#e3e8f0] flex flex-col sm:flex-row items-start gap-6">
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
                </div>

                <div class="lg:col-span-5 border border-[#e3e8f0] bg-white p-8 md:p-10 space-y-6">
                    <p class="text-xs uppercase tracking-[0.14em] text-[#2e7d32] font-medium">
                        Seuil d'admission
                    </p>
                    <h3 class="font-display font-semibold text-2xl tracking-[-0.02em] text-[#134e6f]">
                        Rejoindre l'ITIG Don Bosco
                    </h3>

                    @if($site->filled('admissions_status_note'))
                        <p class="text-sm leading-[1.65] text-[#475569]">
                            {{ $site->get('admissions_status_note') }}
                        </p>
                    @else
                        <p class="text-sm leading-[1.65] text-[#475569]">
                            Consultez les consignes du secrétariat de l'ITIG à Goma ou déposez une demande d'orientation en ligne.
                        </p>
                    @endif

                    <div class="flex flex-col gap-3 pt-2">
                        @if($site->bool('admissions_open', true))
                            <x-button-cta :href="route('admissions.create')" variant="primary" icon="arrow-up-right" class="w-full">
                                Pré-inscription &amp; Orientation
                            </x-button-cta>
                        @endif

                        <x-button-cta :href="route('contact.create')" variant="outline" icon="arrow-right" class="w-full">
                            Contacter l'administration
                        </x-button-cta>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
