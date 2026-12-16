@extends('layouts.front')

@section('title', 'L\'École & L\'Esprit Salésien — ITIG Don Bosco Goma')
@section('description', 'Histoire de l\'Institut Technique Industriel de Goma depuis 1981, pédagogie salésienne de Don Bosco et équipe de direction.')

@section('content')
    <section class="max-w-7xl mx-auto px-6 md:px-12 pt-14 md:pt-24 pb-16 md:pb-24 border-b border-[#e3e8f0]">
        <span class="inline-flex items-center gap-2 rounded-full border border-[#e3e8f0] bg-white px-3.5 py-1 text-[10px] uppercase tracking-[0.2em] text-[#475569] font-medium">
            <span class="w-1.5 h-1.5 rounded-full bg-[#2e7d32]" aria-hidden="true"></span>
            <span>Institution salésienne • Depuis 1981</span>
        </span>
        <h1 class="mt-6 type-hero font-bold text-[#134e6f] max-w-5xl">
            L'École &amp; L'Esprit Salésien
        </h1>
        <p class="mt-6 text-base sm:text-lg leading-[1.65] text-[#1e293b] max-w-[65ch]">
            Fondé en 1981 à Goma, l'Institut Technique Industriel de Goma (ITIG Don Bosco) relève de la tutelle salésienne
            ({{ $site->get('school_tutelle', 'Don Bosco • Vice-Province ACE Saint Joseph') }}).
            Sa mission unit rigueur technique en atelier et formation humaine intégrale.
        </p>
    </section>

    <section class="border-b border-[#e3e8f0]">
        <div class="max-w-7xl mx-auto px-6 md:px-12 grid grid-cols-1 lg:grid-cols-2 lg:divide-x lg:divide-[#e3e8f0]">
            <div class="py-16 md:py-24 lg:pr-12 space-y-5">
                <span class="inline-flex items-center rounded-full bg-[#2e7d32]/10 text-[#2e7d32] px-3 py-1 text-[10px] uppercase tracking-[0.2em] font-medium">Devise</span>
                <h2 class="type-section font-semibold text-[#134e6f]">
                    {{ $site->get('school_motto', 'Intègre • Travailleur • Instruit • Généreux') }}
                </h2>
                <p class="text-base leading-[1.65] text-[#475569] max-w-[58ch]">
                    Quatre repères quotidiens qui guident l'attitude de l'élève à l'atelier, en salle de classe et dans sa vie professionnelle future.
                </p>
            </div>

            <div class="py-16 md:py-24 lg:pl-12 border-t lg:border-t-0 border-[#e3e8f0] space-y-5">
                <span class="inline-flex items-center rounded-full bg-[#134e6f]/8 text-[#134e6f] px-3 py-1 text-[10px] uppercase tracking-[0.2em] font-medium">Système Préventif</span>
                <h2 class="type-section font-semibold text-[#134e6f]">
                    Raison, Religion, Affection
                </h2>
                <p class="text-base leading-[1.65] text-[#475569] max-w-[58ch]">
                    La pédagogie de Saint Jean Bosco privilégie la présence éducative, la confiance et la responsabilité :
                    « Vivre sous le regard de Dieu, le cœur et les mains ouverts. »
                </p>
            </div>
        </div>
    </section>

    @if($keyFigures->isNotEmpty())
        <section class="bg-[#134e6f] text-white">
            <div class="max-w-7xl mx-auto px-6 md:px-12 py-20 md:py-28 space-y-12" data-reveal>
                <x-section-header
                    eyebrow="Repères vérifiés"
                    title="Chiffres &amp; Faits documentés"
                    :dark="true"
                />

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-0 lg:divide-x lg:divide-white/15">
                    @foreach($keyFigures as $figure)
                        <div class="lg:px-8 first:lg:pl-0 space-y-2">
                            <p class="font-display font-bold text-4xl sm:text-5xl tracking-[-0.035em] tabular-nums">
                                {{ $figure->value }}
                            </p>
                            <p class="text-sm font-medium text-white">{{ $figure->label }}</p>
                            @if($figure->context)
                                <p class="text-xs text-white/70">{{ $figure->context }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if($leadership->isNotEmpty())
        <section class="max-w-7xl mx-auto px-6 md:px-12 py-20 md:py-32 space-y-12" data-reveal>
            <x-section-header
                eyebrow="Gouvernance"
                title="Direction &amp; Équipe"
            />

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
                @foreach($leadership as $member)
                    <article class="border-b border-[#e3e8f0] pb-8 space-y-5">
                        @if($member->photo_path)
                            <x-editorial-frame
                                :src="asset('storage/' . $member->photo_path)"
                                :alt="$member->name"
                                aspect="aspect-[4/3]"
                                class="rounded-[1rem]"
                            />
                        @endif
                        <div>
                            <h3 class="font-display font-semibold text-lg tracking-[-0.015em] text-[#111827]">{{ $member->name }}</h3>
                            <p class="text-xs uppercase tracking-[0.12em] text-[#134e6f] font-medium mt-1">{{ $member->role_title }}</p>
                        </div>
                        @if($member->quote)
                            <p class="text-sm leading-[1.65] text-[#475569]">« {{ $member->quote }} »</p>
                        @endif
                    </article>
                @endforeach
            </div>
        </section>
    @endif
@endsection
