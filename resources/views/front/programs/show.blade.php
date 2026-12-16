@extends('layouts.front')

@section('title', $program->seo_title ?: $program->name . ' — Filières ITIG Don Bosco Goma')
@section('description', $program->seo_description ?: ($program->summary ?: 'Filière ' . $program->name . ' à l\'Institut Technique Industriel de Goma (ITIG Don Bosco).'))

@section('content')
    <section class="max-w-6xl mx-auto px-5 sm:px-8 pt-14 sm:pt-20 pb-14 border-b border-[#e3e8f0]">
        <div class="flex items-center gap-3 text-xs text-[#475569] mb-6">
            <a href="{{ route('programs.index') }}" class="hover:text-[#134e6f] transition-colors">Filières</a>
            <span aria-hidden="true">/</span>
            <span class="text-[#111827]">{{ $program->name }}</span>
        </div>

        <div class="flex flex-wrap items-center gap-4 mb-4">
            @if($program->code)
                <span class="font-display text-xs font-semibold tracking-widest text-[#475569] tabular-nums">
                    FILIÈRE {{ $program->code }}
                </span>
            @endif
            @if($program->isUpcoming())
                <span class="inline-flex items-center px-3 py-1 text-[11px] font-medium uppercase tracking-[0.14em] text-[#2e7d32] border border-[#2e7d32]/30 rounded-full">
                    Ouverture prochaine
                </span>
            @endif
        </div>

        <h1 class="font-display font-extrabold text-3xl sm:text-5xl tracking-tight text-[#134e6f] leading-[1.1]">
            {{ $program->name }}
        </h1>

        @if($program->summary)
            <p class="mt-6 text-base sm:text-lg text-[#1e293b] leading-relaxed max-w-3xl">
                {{ $program->summary }}
            </p>
        @endif

        @if($program->image_path)
            <div class="mt-10 border border-[#e3e8f0] bg-white p-1.5 sm:p-2">
                <div class="aspect-[16/9] sm:aspect-[21/9] overflow-hidden bg-[#f8fafc]">
                    <img
                        src="{{ asset('storage/' . $program->image_path) }}"
                        alt="{{ $program->name }}"
                        class="w-full h-full object-cover"
                    >
                </div>
            </div>
        @endif
    </section>

    <section class="max-w-6xl mx-auto px-5 sm:px-8 py-14 sm:py-20 grid grid-cols-1 lg:grid-cols-12 gap-12">
        <div class="lg:col-span-8 space-y-12">
            @if($program->description)
                <div class="space-y-3">
                    <h2 class="font-display font-bold text-xl text-[#134e6f]">Présentation de la filière</h2>
                    <div class="text-base text-[#1e293b] leading-relaxed whitespace-pre-line">{{ $program->description }}</div>
                </div>
            @endif

            @if($program->objectives)
                <div class="space-y-3 pt-8 border-t border-[#e3e8f0]">
                    <h2 class="font-display font-bold text-xl text-[#134e6f]">Objectifs de formation</h2>
                    <div class="text-base text-[#1e293b] leading-relaxed whitespace-pre-line">{{ $program->objectives }}</div>
                </div>
            @endif

            @if($program->workshop_equipment)
                <div class="space-y-3 pt-8 border-t border-[#e3e8f0]">
                    <h2 class="font-display font-bold text-xl text-[#134e6f]">Travaux d'atelier &amp; Équipements</h2>
                    <div class="text-base text-[#1e293b] leading-relaxed whitespace-pre-line">{{ $program->workshop_equipment }}</div>
                </div>
            @endif

            @if($program->career_prospects)
                <div class="space-y-3 pt-8 border-t border-[#e3e8f0]">
                    <h2 class="font-display font-bold text-xl text-[#134e6f]">Débouchés &amp; Poursuite</h2>
                    <div class="text-base text-[#1e293b] leading-relaxed whitespace-pre-line">{{ $program->career_prospects }}</div>
                </div>
            @endif

            @if(!$program->description && !$program->objectives && !$program->workshop_equipment && !$program->career_prospects)
                <div class="border border-[#e3e8f0] bg-white p-6 text-sm text-[#475569]">
                    @if($program->isUpcoming())
                        Cette filière est actuellement en préparation. Les précisions pédagogiques et modalités d'ouverture seront publiées dès validation par la direction de l'ITIG.
                    @else
                        Les informations détaillées sur les ateliers et le programme de cette filière sont communiquées par le secrétariat de l'école.
                    @endif
                </div>
            @endif
        </div>

        <aside class="lg:col-span-4 space-y-8">
            @if($program->admission_requirements)
                <div class="border border-[#e3e8f0] bg-white p-6 space-y-3">
                    <h2 class="font-display font-bold text-base text-[#134e6f]">Conditions d'accès</h2>
                    <div class="text-sm text-[#475569] leading-relaxed whitespace-pre-line">{{ $program->admission_requirements }}</div>
                </div>
            @endif

            @if($site->bool('admissions_open', true))
                <div class="border border-[#e3e8f0] bg-white p-6 space-y-4">
                    <p class="text-[11px] uppercase tracking-[0.2em] text-[#2e7d32] font-medium">Orientation</p>
                    <h2 class="font-display font-bold text-lg text-[#134e6f]">
                        {{ $program->isUpcoming() ? 'Être informé de l\'ouverture' : 'Intégrer cette filière' }}
                    </h2>
                    <p class="text-sm text-[#475569] leading-relaxed">
                        Déposez une demande auprès du secrétariat de l'ITIG Don Bosco à Goma.
                    </p>
                    <a href="{{ route('admissions.create', ['filiere' => $program->slug]) }}"
                       class="inline-flex w-full items-center justify-center gap-2 bg-[#134e6f] hover:bg-[#0e3b54] text-white text-sm font-medium px-5 py-3 rounded-full transition-colors">
                        <span>Aller aux Admissions</span>
                        <span aria-hidden="true">↗</span>
                    </a>
                </div>
            @endif

            @if($otherPrograms->isNotEmpty())
                <div class="border-t border-[#e3e8f0] pt-6 space-y-3">
                    <p class="text-xs uppercase tracking-[0.16em] text-[#475569] font-medium">Autres filières</p>
                    <ul class="space-y-2 text-sm">
                        @foreach($otherPrograms as $other)
                            <li>
                                <a href="{{ route('programs.show', $other->slug) }}" class="text-[#1e293b] hover:text-[#134e6f] transition-colors flex items-center justify-between py-1">
                                    <span>{{ $other->name }}</span>
                                    @if($other->isUpcoming())
                                        <span class="text-[11px] text-[#2e7d32]">Prochainement</span>
                                    @else
                                        <span aria-hidden="true">→</span>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </aside>
    </section>

    @if($relatedPosts->isNotEmpty())
        <section class="border-t border-[#e3e8f0] max-w-6xl mx-auto px-5 sm:px-8 py-14 sm:py-20">
            <h2 class="font-display font-bold text-xl text-[#134e6f] mb-8">Réalisations &amp; Actualités liées</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($relatedPosts as $post)
                    <article class="border border-[#e3e8f0] bg-white p-5 space-y-3">
                        @if($post->published_at)
                            <time class="text-xs text-[#475569]" datetime="{{ $post->published_at->toDateString() }}">
                                {{ $post->published_at->translatedFormat('d M Y') }}
                            </time>
                        @endif
                        <h3 class="font-display font-bold text-base text-[#111827]">
                            <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-[#134e6f]">{{ $post->title }}</a>
                        </h3>
                        @if($post->excerpt)
                            <p class="text-sm text-[#475569]">{{ $post->excerpt }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        </section>
    @endif
@endsection
