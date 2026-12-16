@extends('layouts.front')

@section('title', $program->seo_title ?: $program->name . ' — Filières ITIG Don Bosco Goma')
@section('description', $program->seo_description ?: ($program->summary ?: 'Filière ' . $program->name . ' à l\'Institut Technique Industriel de Goma (ITIG Don Bosco).'))

@section('content')
    <section class="max-w-7xl mx-auto px-6 md:px-12 pt-14 md:pt-20 pb-16 border-b border-[#e3e8f0]">
        <nav aria-label="Fil d'Ariane" class="flex items-center gap-2.5 text-xs uppercase tracking-[0.12em] text-[#475569] mb-8">
            <a href="{{ route('programs.index') }}" class="hover:text-[#134e6f] transition-colors py-1">Filières</a>
            <x-icon name="chevron-right" class="w-3.5 h-3.5 text-[#475569]" />
            <span class="text-[#111827] font-medium">{{ $program->name }}</span>
        </nav>

        <div class="flex flex-wrap items-center gap-4 mb-5">
            @if($program->code)
                <span class="rounded-full bg-[#134e6f]/6 px-3 py-1 font-display text-[10px] font-semibold tracking-[0.18em] text-[#134e6f] tabular-nums">
                    FILIÈRE {{ $program->code }}
                </span>
            @endif
            @if($program->isUpcoming())
                <span class="inline-flex items-center rounded-full px-3 py-1 text-[10px] font-medium uppercase tracking-[0.18em] text-[#2e7d32] bg-[#2e7d32]/8 border border-[#2e7d32]/25">
                    Ouverture prochaine
                </span>
            @endif
        </div>

        <h1 class="type-hero font-bold text-[#134e6f]">
            {{ $program->name }}
        </h1>

        @if($program->summary)
            <p class="mt-6 text-base sm:text-lg leading-[1.65] text-[#1e293b] max-w-[65ch]">
                {{ $program->summary }}
            </p>
        @endif

        @if($program->image_path)
            <div class="mt-12">
                <x-editorial-frame
                    :src="asset('storage/' . $program->image_path)"
                    :alt="$program->name"
                    aspect="aspect-[16/9] md:aspect-[21/9]"
                    :eager="true"
                    class="rounded-[1.5rem]"
                />
            </div>
        @endif
    </section>

    <section class="max-w-7xl mx-auto px-6 md:px-12 py-16 md:py-24 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16">
        <div class="lg:col-span-8 space-y-12 max-w-[68ch]">
            @if($program->description)
                <div class="space-y-4">
                    <h2 class="font-display font-semibold text-xl tracking-[-0.02em] text-[#134e6f]">Présentation de la filière</h2>
                    <div class="text-base leading-[1.7] text-[#1e293b] whitespace-pre-line">{{ $program->description }}</div>
                </div>
            @endif

            @if($program->objectives)
                <div class="space-y-4 pt-10 border-t border-[#e3e8f0]">
                    <h2 class="font-display font-semibold text-xl tracking-[-0.02em] text-[#134e6f]">Objectifs de formation</h2>
                    <div class="text-base leading-[1.7] text-[#1e293b] whitespace-pre-line">{{ $program->objectives }}</div>
                </div>
            @endif

            @if($program->workshop_equipment)
                <div class="space-y-4 pt-10 border-t border-[#e3e8f0]">
                    <h2 class="font-display font-semibold text-xl tracking-[-0.02em] text-[#134e6f]">Travaux d'atelier &amp; Équipements</h2>
                    <div class="text-base leading-[1.7] text-[#1e293b] whitespace-pre-line">{{ $program->workshop_equipment }}</div>
                </div>
            @endif

            @if($program->career_prospects)
                <div class="space-y-4 pt-10 border-t border-[#e3e8f0]">
                    <h2 class="font-display font-semibold text-xl tracking-[-0.02em] text-[#134e6f]">Débouchés &amp; Poursuite</h2>
                    <div class="text-base leading-[1.7] text-[#1e293b] whitespace-pre-line">{{ $program->career_prospects }}</div>
                </div>
            @endif

            @if(!$program->description && !$program->objectives && !$program->workshop_equipment && !$program->career_prospects)
                <div class="rounded-[1.25rem] border border-[#e3e8f0] bg-white p-8 text-sm leading-[1.65] text-[#475569]">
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
                <div class="rounded-[1.25rem] border border-[#e3e8f0] bg-white p-7 space-y-3">
                    <h2 class="font-display font-semibold text-base text-[#134e6f]">Conditions d'accès</h2>
                    <div class="text-sm text-[#475569] leading-[1.65] whitespace-pre-line">{{ $program->admission_requirements }}</div>
                </div>
            @endif

            @if($site->bool('admissions_open', true))
                <div class="rounded-[1.5rem] bg-[#134e6f] text-white p-8 space-y-5 shadow-[0_20px_50px_rgba(19,78,111,0.16)]">
                    <span class="inline-flex items-center rounded-full bg-white/10 px-3 py-1 text-[10px] uppercase tracking-[0.2em] text-white/90 font-medium">Orientation</span>
                    <h2 class="font-display font-bold text-xl tracking-[-0.02em]">
                        {{ $program->isUpcoming() ? 'Être informé de l\'ouverture' : 'Intégrer cette filière' }}
                    </h2>
                    <p class="text-sm leading-[1.65] text-white/80">
                        Déposez une demande auprès du secrétariat de l'ITIG Don Bosco à Goma.
                    </p>
                    <x-button-cta :href="route('admissions.create', ['filiere' => $program->slug])" variant="light" icon="arrow-up-right" class="w-full">
                        Aller aux Admissions
                    </x-button-cta>
                </div>
            @endif

            @if($otherPrograms->isNotEmpty())
                <div class="border-t border-[#e3e8f0] pt-6 space-y-4">
                    <p class="text-xs uppercase tracking-[0.14em] text-[#475569] font-medium">Autres filières</p>
                    <ul class="divide-y divide-[#e3e8f0] text-sm">
                        @foreach($otherPrograms as $other)
                            <li>
                                <a href="{{ route('programs.show', $other->slug) }}"
                                   class="text-[#1e293b] hover:text-[#134e6f] transition-colors flex items-center justify-between min-h-[44px] py-2">
                                    <span>{{ $other->name }}</span>
                                    @if($other->isUpcoming())
                                        <span class="text-[11px] uppercase tracking-[0.12em] text-[#2e7d32]">Prochainement</span>
                                    @else
                                        <x-icon name="arrow-right" class="w-4 h-4 text-[#475569]" />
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
        <section class="border-t border-[#e3e8f0]">
            <div class="max-w-7xl mx-auto px-6 md:px-12 py-16 md:py-24 space-y-10">
                <x-section-header
                    eyebrow="Travaux & Vie d'atelier"
                    title="Réalisations &amp; Actualités liées"
                />

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($relatedPosts as $post)
                        <article class="border-b border-[#e3e8f0] pb-6 space-y-3">
                            @if($post->published_at)
                                <time class="text-xs uppercase tracking-[0.12em] text-[#475569]" datetime="{{ $post->published_at->toDateString() }}">
                                    {{ $post->published_at->translatedFormat('d M Y') }}
                                </time>
                            @endif
                            <h3 class="font-display font-semibold text-lg text-[#111827]">
                                <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-[#134e6f]">{{ $post->title }}</a>
                            </h3>
                            @if($post->excerpt)
                                <p class="text-sm leading-[1.65] text-[#475569]">{{ $post->excerpt }}</p>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
