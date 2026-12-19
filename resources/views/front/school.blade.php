@extends('layouts.front')

@section('title', "L'École & L'Esprit Salésien — ITIG Don Bosco Goma")
@section('description', "Histoire de l'Institut Technique Industriel de Goma depuis 1981, pédagogie salésienne de Don Bosco et équipe de direction.")

@section('content')
    <section class="page-intro">
        <div class="page-intro__inner page-intro__grid">
            <div class="page-intro__main">
                <h1 class="page-intro__title">
                    L'École &amp; l'esprit salésien
                </h1>
                <p class="page-intro__lead">
                    Fondé en 1981 à Goma, l'Institut Technique Industriel de Goma (ITIG Don Bosco) relève de la tutelle salésienne
                    ({{ $site->get('school_tutelle', 'Don Bosco • Vice-Province ACE Saint Joseph') }}).
                    Sa mission unit rigueur technique en atelier et formation humaine intégrale.
                </p>
            </div>

            <div class="page-intro__aside">
                <p class="page-intro__aside-label">Fondation à Goma</p>
                <span class="page-intro__aside-value tabular-nums">1981</span>
                <p class="page-intro__aside-label mt-2">Institut Technique Industriel</p>
            </div>
        </div>
    </section>

    <section class="border-b border-[#e3e8f0]">
        <div class="max-w-7xl mx-auto px-6 md:px-12 py-20 md:py-28">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                <div class="lg:col-span-4 lg:sticky lg:top-28 space-y-3">
                    <p class="text-base font-medium text-[#2e7d32]">
                        Fondements
                    </p>
                    <h2 class="type-section font-semibold text-[#134e6f]">
                        Devise &amp; Pédagogie
                    </h2>
                </div>

                <div class="lg:col-span-8 divide-y divide-[#e3e8f0] border-t border-b border-[#e3e8f0]">
                    <div class="py-10 space-y-4">
                        <p class="text-base font-medium text-[#475569]">Devise de l'établissement</p>
                        <h3 class="font-display font-semibold text-2xl sm:text-3xl tracking-[-0.02em] text-[#134e6f]">
                            {{ $site->get('school_motto', 'Intègre • Travailleur • Instruit • Généreux') }}
                        </h3>
                        <p class="text-base leading-[1.65] text-[#475569] max-w-[60ch]">
                            Quatre repères quotidiens qui guident l'attitude de l'élève à l'atelier, en salle de classe et dans sa vie professionnelle future.
                        </p>
                    </div>

                    <div class="py-10 space-y-4">
                        <p class="text-base font-medium text-[#475569]">Système Préventif</p>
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
                        <p class="text-base font-medium text-[#475569]">
                            Repères vérifiés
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
                                    <p class="text-sm text-[#475569]">{{ $figure->context }}</p>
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
                    <p class="text-base font-medium text-[#475569]">
                        Gouvernance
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
                                <p class="text-sm text-[#134e6f] font-medium mt-1">{{ $member->role_title }}</p>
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
