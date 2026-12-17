@extends('layouts.front')

@section('title', "L'École & L'Esprit Salésien — ITIG Don Bosco Goma")
@section('description', "Histoire de l'Institut Technique Industriel de Goma depuis 1981, pédagogie salésienne de Don Bosco et équipe de direction.")

@section('content')
    <section class="max-w-7xl mx-auto px-6 md:px-12 pt-16 md:pt-28 pb-16 md:pb-24 border-b border-[#e3e8f0]">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-end">
            <div class="lg:col-span-9 space-y-6">
                <p class="text-xs uppercase tracking-[0.14em] text-[#475569] font-medium">
                    Institution salésienne • Depuis 1981
                </p>
                <h1 class="type-hero font-bold text-[#134e6f]">
                    L'École &amp; L'Esprit Salésien
                </h1>
                <p class="text-base sm:text-lg leading-[1.65] text-[#1e293b] max-w-[65ch]">
                    Fondé en 1981 à Goma, l'Institut Technique Industriel de Goma (ITIG Don Bosco) relève de la tutelle salésienne
                    ({{ $site->get('school_tutelle', 'Don Bosco • Vice-Province ACE Saint Joseph') }}).
                    Sa mission unit rigueur technique en atelier et formation humaine intégrale.
                </p>
            </div>

            <div class="lg:col-span-3 lg:border-l lg:border-[#e3e8f0] lg:pl-8 space-y-1.5">
                <p class="text-[11px] uppercase tracking-[0.14em] text-[#475569]">Fondation</p>
                <p class="font-display font-bold text-4xl tracking-[-0.03em] text-[#134e6f] tabular-nums">1981</p>
                <p class="text-xs text-[#475569]">Goma • Nord-Kivu</p>
            </div>
        </div>
    </section>

    <section class="border-b border-[#e3e8f0]">
        <div class="max-w-7xl mx-auto px-6 md:px-12 py-20 md:py-28">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                <div class="lg:col-span-4 lg:sticky lg:top-28 space-y-3">
                    <p class="text-xs uppercase tracking-[0.14em] text-[#2e7d32] font-medium tabular-nums">
                        01 / Fondements
                    </p>
                    <h2 class="type-section font-semibold text-[#134e6f]">
                        Devise &amp; Pédagogie
                    </h2>
                </div>

                <div class="lg:col-span-8 divide-y divide-[#e3e8f0] border-t border-b border-[#e3e8f0]">
                    <div class="py-10 space-y-4">
                        <p class="text-xs uppercase tracking-[0.14em] text-[#475569] font-medium">Devise de l'établissement</p>
                        <h3 class="font-display font-semibold text-2xl sm:text-3xl tracking-[-0.02em] text-[#134e6f]">
                            {{ $site->get('school_motto', 'Intègre • Travailleur • Instruit • Généreux') }}
                        </h3>
                        <p class="text-base leading-[1.65] text-[#475569] max-w-[60ch]">
                            Quatre repères quotidiens qui guident l'attitude de l'élève à l'atelier, en salle de classe et dans sa vie professionnelle future.
                        </p>
                    </div>

                    <div class="py-10 space-y-4">
                        <p class="text-xs uppercase tracking-[0.14em] text-[#475569] font-medium">Système Préventif</p>
                        <h3 class="font-display font-semibold text-2xl sm:text-3xl tracking-[-0.02em] text-[#134e6f]">
                            Raison, Religion, Affection
                        </h3>
                        <p class="text-base leading-[1.65] text-[#475569] max-w-[60ch]">
                            La pédagogie de Saint Jean Bosco privilégie la présence éducative, la confiance et la responsabilité :
                            « Vivre sous le regard de Dieu, le cœur et les mains ouverts. »
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if($keyFigures->isNotEmpty())
        <section class="border-b border-[#e3e8f0]">
            <div class="max-w-7xl mx-auto px-6 md:px-12 py-20 md:py-28" data-reveal>
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                    <div class="lg:col-span-4 lg:sticky lg:top-28 space-y-3">
                        <p class="text-xs uppercase tracking-[0.14em] text-[#475569] font-medium tabular-nums">
                            02 / Repères vérifiés
                        </p>
                        <h2 class="type-section font-semibold text-[#134e6f]">
                            Faits documentés
                        </h2>
                    </div>

                    <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 border-t border-l border-[#e3e8f0]">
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
            </div>
        </section>
    @endif

    @if($leadership->isNotEmpty())
        <section class="max-w-7xl mx-auto px-6 md:px-12 py-20 md:py-32" data-reveal>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                <div class="lg:col-span-4 lg:sticky lg:top-28 space-y-3">
                    <p class="text-xs uppercase tracking-[0.14em] text-[#475569] font-medium tabular-nums">
                        03 / Gouvernance
                    </p>
                    <h2 class="type-section font-semibold text-[#134e6f]">
                        Direction &amp; Équipe
                    </h2>
                </div>

                <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-10">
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
            </div>
        </section>
    @endif
@endsection
