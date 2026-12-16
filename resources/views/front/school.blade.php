@extends('layouts.front')

@section('title', 'L\'École & L\'Esprit Salésien — ITIG Don Bosco Goma')
@section('description', 'Histoire de l\'Institut Technique Industriel de Goma depuis 1981, pédagogie salésienne de Don Bosco et équipe de direction.')

@section('content')
    <section class="max-w-7xl mx-auto px-6 md:px-12 pt-16 md:pt-24 pb-16 md:pb-24 border-b border-[#e3e8f0]">
        <p class="text-xs uppercase tracking-[0.14em] text-[#475569] font-medium">
            Institution salésienne • Depuis 1981
        </p>
        <h1 class="mt-4 type-hero font-bold text-[#134e6f] max-w-4xl">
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
            <div class="py-16 md:py-24 lg:pr-12 space-y-4">
                <p class="text-xs uppercase tracking-[0.14em] text-[#2e7d32] font-medium">Devise</p>
                <h2 class="type-section font-semibold text-[#134e6f]">
                    {{ $site->get('school_motto', 'Intègre • Travailleur • Instruit • Généreux') }}
                </h2>
                <p class="text-base leading-[1.65] text-[#475569] max-w-[58ch]">
                    Quatre repères quotidiens qui guident l'attitude de l'élève à l'atelier, en salle de classe et dans sa vie professionnelle future.
                </p>
            </div>

            <div class="py-16 md:py-24 lg:pl-12 border-t lg:border-t-0 border-[#e3e8f0] space-y-4">
                <p class="text-xs uppercase tracking-[0.14em] text-[#2e7d32] font-medium">Système Préventif</p>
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
        <section class="border-b border-[#e3e8f0]">
            <div class="max-w-7xl mx-auto px-6 md:px-12 py-20 md:py-28 space-y-10" data-reveal>
                <x-section-header
                    eyebrow="Repères vérifiés"
                    title="Chiffres &amp; Faits documentés"
                />

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 border-t border-l border-[#e3e8f0]">
                    @foreach($keyFigures as $figure)
                        <div class="p-8 border-r border-b border-[#e3e8f0] bg-white space-y-2">
                            <p class="font-display font-bold text-3xl sm:text-4xl tracking-[-0.03em] text-[#134e6f] tabular-nums">
                                {{ $figure->value }}
                            </p>
                            <p class="text-sm font-medium text-[#111827]">{{ $figure->label }}</p>
                            @if($figure->context)
                                <p class="text-xs text-[#475569]">{{ $figure->context }}</p>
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
