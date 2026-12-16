@extends('layouts.front')

@section('title', $site->get('seo_home_title', 'ITIG Don Bosco Goma — Intègre, Travailleur, Instruit, Généreux'))
@section('description', $site->get('seo_home_description', 'Depuis 1981 à Goma, l\'ITIG Don Bosco forme des techniciens intègres et qualifiés en Mécanique générale, Mécanique automobile, Électricité et Électronique.'))

@section('content')
    {{-- ACTE I — Devise-Manifeste & Plan-Séquence d'Atelier --}}
    <section class="max-w-6xl mx-auto px-5 sm:px-8 pt-16 sm:pt-24 pb-16 sm:pb-24">
        <div class="max-w-4xl space-y-8">
            <p class="text-[11px] sm:text-xs uppercase tracking-[0.22em] text-[#475569] font-medium">
                {{ $site->get('hero_eyebrow', 'GOMA • DEPUIS 1981 • DON BOSCO') }}
            </p>

            <h1 class="font-display font-extrabold text-3xl sm:text-5xl lg:text-[3.5rem] leading-[1.08] tracking-[-0.025em] text-[#134e6f]">
                {{ $site->get('school_motto', 'Intègre • Travailleur • Instruit • Généreux') }}
            </h1>

            <p class="text-base sm:text-lg text-[#1e293b] leading-relaxed max-w-2xl">
                {{ $site->get('hero_lead', 'Formation technique industrielle et éducation humaine dans l\'esprit de Saint Jean Bosco, au service des jeunes de Goma.') }}
            </p>

            <div class="flex flex-wrap items-center gap-5 pt-2">
                <a href="{{ route('programs.index') }}"
                   class="group inline-flex items-center gap-3 bg-[#134e6f] hover:bg-[#0e3b54] text-white text-sm font-medium pl-6 pr-2 py-2 rounded-full transition-all duration-300 ease-[cubic-bezier(0.23,1,0.32,1)] active:scale-[0.98]">
                    <span>Découvrir les filières</span>
                    <span class="w-8 h-8 rounded-full bg-white/15 flex items-center justify-center text-xs transition-transform duration-300 ease-[cubic-bezier(0.23,1,0.32,1)] group-hover:translate-x-0.5 group-hover:-translate-y-0.5" aria-hidden="true">
                        ↗
                    </span>
                </a>

                <a href="{{ route('school') }}"
                   class="inline-flex items-center gap-2 text-sm font-medium text-[#134e6f] hover:text-[#0e3b54] py-2 border-b border-[#e3e8f0] hover:border-[#134e6f] transition-colors duration-200">
                    <span>L'esprit de l'école</span>
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>

        {{-- Cadre photographique épuré : affiché UNIQUEMENT si une vraie photo d'atelier est configurée --}}
        @if($site->filled('hero_image_path'))
            <div class="mt-14 sm:mt-20 border border-[#e3e8f0] bg-white p-1.5 sm:p-2" data-reveal>
                <div class="overflow-hidden bg-[#f8fafc] aspect-[16/9] sm:aspect-[21/9]">
                    <img
                        src="{{ asset('storage/' . $site->get('hero_image_path')) }}"
                        alt="{{ $site->get('hero_image_alt', 'Atelier de formation technique de l\'ITIG Don Bosco à Goma') }}"
                        class="w-full h-full object-cover"
                        loading="eager"
                    >
                </div>
            </div>
        @endif
    </section>

    {{-- ACTE II — L'Index Monumental des Filières --}}
    @if($programs->isNotEmpty())
        <section class="border-t border-[#e3e8f0] max-w-6xl mx-auto px-5 sm:px-8 py-20 sm:py-28" data-reveal>
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-10 border-b border-[#e3e8f0]">
                <div class="space-y-2">
                    <p class="text-[11px] uppercase tracking-[0.2em] text-[#475569] font-medium">
                        Acte II • Orientation technique
                    </p>
                    <h2 class="font-display font-bold text-2xl sm:text-3xl tracking-tight text-[#134e6f]">
                        Les Filières de l'ITIG
                    </h2>
                </div>
                <a href="{{ route('programs.index') }}" class="text-sm font-medium text-[#134e6f] hover:underline underline-offset-4">
                    Toutes les filières →
                </a>
            </div>

            <div class="divide-y divide-[#e3e8f0] border-b border-[#e3e8f0]">
                @foreach($programs as $index => $program)
                    @php
                        $panelId = 'program-panel-' . $program->id;
                        $number = $program->code ?: str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
                    @endphp
                    <div class="py-6 sm:py-8">
                        <button
                            type="button"
                            data-program-trigger
                            aria-expanded="false"
                            aria-controls="{{ $panelId }}"
                            class="w-full text-left flex items-center justify-between gap-6 group focus-visible:outline-2 focus-visible:outline-[#134e6f]"
                        >
                            <div class="flex items-baseline gap-5 sm:gap-10">
                                <span class="font-display text-xs sm:text-sm font-semibold tracking-widest text-[#475569] tabular-nums">
                                    {{ $number }}
                                </span>
                                <span class="font-display font-bold text-xl sm:text-3xl tracking-tight text-[#111827] group-hover:text-[#134e6f] transition-colors duration-200">
                                    {{ $program->name }}
                                </span>
                                @if($program->isUpcoming())
                                    <span class="inline-flex items-center px-2.5 py-0.5 text-[11px] font-medium uppercase tracking-[0.14em] text-[#2e7d32] border border-[#2e7d32]/30 rounded-full">
                                        Prochainement
                                    </span>
                                @endif
                            </div>

                            <span class="w-9 h-9 shrink-0 rounded-full border border-[#e3e8f0] group-hover:border-[#134e6f] flex items-center justify-center text-[#134e6f] text-sm transition-transform duration-300 ease-[cubic-bezier(0.23,1,0.32,1)] group-aria-expanded:rotate-45" aria-hidden="true">
                                +
                            </span>
                        </button>

                        <div id="{{ $panelId }}" class="hidden pt-6 pl-0 sm:pl-16 pr-2 max-w-3xl space-y-5">
                            @if($program->summary)
                                <p class="text-sm sm:text-base text-[#1e293b] leading-relaxed">
                                    {{ $program->summary }}
                                </p>
                            @endif

                            @if($program->objectives)
                                <div class="text-sm text-[#475569] leading-relaxed border-l-2 border-[#e3e8f0] pl-4">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($program->objectives), 220) }}
                                </div>
                            @endif

                            <div class="flex flex-wrap items-center gap-6 pt-1">
                                <a href="{{ route('programs.show', $program->slug) }}"
                                   class="inline-flex items-center gap-2 text-sm font-medium text-[#134e6f] hover:text-[#0e3b54]">
                                    <span>Consulter la fiche filière</span>
                                    <span aria-hidden="true">→</span>
                                </a>

                                @if(!$program->isUpcoming() && $site->bool('admissions_open', true))
                                    <a href="{{ route('admissions.create', ['filiere' => $program->slug]) }}"
                                       class="text-sm text-[#2e7d32] font-medium hover:underline underline-offset-4">
                                        Demander une orientation
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ACTE III — Repères Vérifiés & Œuvres d'Atelier (strictement conditionnel) --}}
    @if($keyFigures->isNotEmpty() || $atelierWorks->isNotEmpty() || $recentPosts->isNotEmpty())
        <section class="border-t border-[#e3e8f0] max-w-6xl mx-auto px-5 sm:px-8 py-20 sm:py-28 space-y-20" data-reveal>
            @if($keyFigures->isNotEmpty())
                <div class="space-y-8">
                    <div class="space-y-2">
                        <p class="text-[11px] uppercase tracking-[0.2em] text-[#475569] font-medium">
                            Acte III • Repères vérifiés
                        </p>
                        <h2 class="font-display font-bold text-2xl sm:text-3xl tracking-tight text-[#134e6f]">
                            L'ancrage à Goma
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 border-t border-l border-[#e3e8f0]">
                        @foreach($keyFigures as $figure)
                            <div class="p-6 sm:p-8 border-r border-b border-[#e3e8f0] bg-[#f8fafc]">
                                <p class="font-display font-extrabold text-3xl sm:text-4xl tracking-tight text-[#134e6f] tabular-nums">
                                    {{ $figure->value }}
                                </p>
                                <p class="mt-2 text-sm font-medium text-[#111827]">
                                    {{ $figure->label }}
                                </p>
                                @if($figure->context)
                                    <p class="mt-1 text-xs text-[#475569]">
                                        {{ $figure->context }}
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($atelierWorks->isNotEmpty())
                <div class="space-y-8">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-[#e3e8f0] pb-6">
                        <div class="space-y-2">
                            <p class="text-[11px] uppercase tracking-[0.2em] text-[#475569] font-medium">
                                Ce qui sort de l'atelier
                            </p>
                            <h2 class="font-display font-bold text-2xl sm:text-3xl tracking-tight text-[#134e6f]">
                                Réalisations &amp; Travaux pratiques
                            </h2>
                        </div>
                        <a href="{{ route('posts.index', ['type' => 'atelier_work']) }}" class="text-sm font-medium text-[#134e6f] hover:underline underline-offset-4">
                            Voir tout →
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        @foreach($atelierWorks as $work)
                            <article class="border border-[#e3e8f0] bg-white p-5 sm:p-6 flex flex-col justify-between gap-5">
                                @if($work->image_path)
                                    <div class="aspect-[16/10] overflow-hidden bg-[#f8fafc] border border-[#e3e8f0]">
                                        <img
                                            src="{{ asset('storage/' . $work->image_path) }}"
                                            alt="{{ $work->title }}"
                                            class="w-full h-full object-cover"
                                            loading="lazy"
                                        >
                                    </div>
                                @endif
                                <div class="space-y-2">
                                    <div class="flex items-center gap-3 text-xs text-[#475569]">
                                        @if($work->published_at)
                                            <time datetime="{{ $work->published_at->toDateString() }}">
                                                {{ $work->published_at->translatedFormat('d M Y') }}
                                            </time>
                                        @endif
                                        @if($work->context_note)
                                            <span>• {{ $work->context_note }}</span>
                                        @endif
                                    </div>
                                    <h3 class="font-display font-bold text-lg text-[#111827]">
                                        <a href="{{ route('posts.show', $work->slug) }}" class="hover:text-[#134e6f] transition-colors">
                                            {{ $work->title }}
                                        </a>
                                    </h3>
                                    @if($work->excerpt)
                                        <p class="text-sm text-[#475569] leading-relaxed">
                                            {{ $work->excerpt }}
                                        </p>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($recentPosts->isNotEmpty())
                <div class="space-y-8">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-[#e3e8f0] pb-6">
                        <div class="space-y-2">
                            <p class="text-[11px] uppercase tracking-[0.2em] text-[#475569] font-medium">
                                Vie de l'établissement
                            </p>
                            <h2 class="font-display font-bold text-2xl sm:text-3xl tracking-tight text-[#134e6f]">
                                Réel &amp; Actualités
                            </h2>
                        </div>
                        <a href="{{ route('posts.index') }}" class="text-sm font-medium text-[#134e6f] hover:underline underline-offset-4">
                            Toutes les actualités →
                        </a>
                    </div>

                    <div class="divide-y divide-[#e3e8f0] border-b border-[#e3e8f0]">
                        @foreach($recentPosts as $post)
                            <article class="py-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="space-y-1.5 max-w-2xl">
                                    <div class="flex items-center gap-3 text-xs text-[#475569]">
                                        @if($post->published_at)
                                            <time datetime="{{ $post->published_at->toDateString() }}">
                                                {{ $post->published_at->translatedFormat('d M Y') }}
                                            </time>
                                        @endif
                                        @if($post->category)
                                            <span class="uppercase tracking-wider text-[#2e7d32] font-medium">{{ $post->category }}</span>
                                        @endif
                                    </div>
                                    <h3 class="font-display font-semibold text-lg text-[#111827]">
                                        <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-[#134e6f] transition-colors">
                                            {{ $post->title }}
                                        </a>
                                    </h3>
                                    @if($post->excerpt)
                                        <p class="text-sm text-[#475569]">{{ $post->excerpt }}</p>
                                    @endif
                                </div>
                                <a href="{{ route('posts.show', $post->slug) }}" class="text-sm font-medium text-[#134e6f] shrink-0">
                                    Lire →
                                </a>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>
    @endif

    {{-- ACTE IV — Pédagogie Salésienne, Direction & Seuil d'Admission --}}
    <section class="border-t border-[#e3e8f0] max-w-6xl mx-auto px-5 sm:px-8 py-20 sm:py-28 space-y-16" data-reveal>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <div class="lg:col-span-7 space-y-6">
                <p class="text-[11px] uppercase tracking-[0.2em] text-[#475569] font-medium">
                    Acte IV • Pédagogie salésienne
                </p>
                <h2 class="font-display font-bold text-2xl sm:text-3xl tracking-tight text-[#134e6f]">
                    Raison, Religion, Affection
                </h2>
                <p class="text-base text-[#1e293b] leading-relaxed">
                    Selon le Système Préventif de Saint Jean Bosco, la maîtrise technique s'accomplit dans la droiture morale et la fraternité d'atelier :
                    <span class="italic text-[#134e6f] font-medium">« Vivre sous le regard de Dieu, le cœur et les mains ouverts. »</span>
                </p>

                @if($director)
                    <div class="pt-6 mt-6 border-t border-[#e3e8f0] flex items-start gap-5">
                        @if($director->photo_path)
                            <img
                                src="{{ asset('storage/' . $director->photo_path) }}"
                                alt="{{ $director->name }}"
                                class="w-16 h-16 object-cover border border-[#e3e8f0] shrink-0"
                                loading="lazy"
                            >
                        @endif
                        <div class="space-y-2">
                            @if($director->quote)
                                <blockquote class="text-sm sm:text-base text-[#1e293b] leading-relaxed">
                                    « {{ $director->quote }} »
                                </blockquote>
                            @endif
                            <p class="text-xs font-medium text-[#134e6f]">
                                {{ $director->name }} — <span class="text-[#475569] font-normal">{{ $director->role_title }}</span>
                            </p>
                        </div>
                    </div>
                @endif
            </div>

            <div class="lg:col-span-5 border border-[#e3e8f0] bg-white p-7 sm:p-9 space-y-6">
                <p class="text-[11px] uppercase tracking-[0.2em] text-[#2e7d32] font-medium">
                    Seuil d'admission
                </p>
                <h3 class="font-display font-bold text-xl text-[#134e6f]">
                    Rejoindre l'ITIG Don Bosco
                </h3>
                @if($site->filled('admissions_status_note'))
                    <p class="text-sm text-[#475569] leading-relaxed">
                        {{ $site->get('admissions_status_note') }}
                    </p>
                @else
                    <p class="text-sm text-[#475569] leading-relaxed">
                        Renseignez-vous auprès du secrétariat de l'ITIG à Goma ou déposez une demande d'orientation en ligne.
                    </p>
                @endif

                <div class="flex flex-col sm:flex-row lg:flex-col gap-3 pt-2">
                    @if($site->bool('admissions_open', true))
                        <a href="{{ route('admissions.create') }}"
                           class="inline-flex items-center justify-center gap-2 bg-[#134e6f] hover:bg-[#0e3b54] text-white text-sm font-medium px-5 py-3 rounded-full transition-colors">
                            <span>Pré-inscription &amp; Orientation</span>
                            <span aria-hidden="true">↗</span>
                        </a>
                    @endif
                    <a href="{{ route('contact.create') }}"
                       class="inline-flex items-center justify-center gap-2 border border-[#e3e8f0] hover:border-[#134e6f] text-[#1e293b] text-sm font-medium px-5 py-3 rounded-full transition-colors">
                        <span>Contacter l'administration</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
