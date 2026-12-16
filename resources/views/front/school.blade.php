@extends('layouts.front')

@section('title', 'L\'École & L\'Esprit Salésien — ITIG Don Bosco Goma')
@section('description', 'Histoire de l\'Institut Technique Industriel de Goma depuis 1981, pédagogie salésienne de Don Bosco et équipe de direction.')

@section('content')
    <section class="max-w-6xl mx-auto px-5 sm:px-8 pt-16 sm:pt-24 pb-16 border-b border-[#e3e8f0]">
        <p class="text-[11px] uppercase tracking-[0.2em] text-[#475569] font-medium">
            Institution salésienne • Depuis 1981
        </p>
        <h1 class="mt-4 font-display font-extrabold text-3xl sm:text-5xl tracking-tight text-[#134e6f] max-w-4xl leading-[1.1]">
            L'École &amp; L'Esprit Salésien
        </h1>
        <p class="mt-6 text-base sm:text-lg text-[#1e293b] leading-relaxed max-w-3xl">
            Fondé en 1981 à Goma, l'Institut Technique Industriel de Goma (ITIG Don Bosco) relève de la tutelle salésienne
            ({{ $site->get('school_tutelle', 'Don Bosco • Vice-Province ACE Saint Joseph') }}).
            Sa mission unit rigueur technique en atelier et formation humaine intégrale.
        </p>
    </section>

    <section class="max-w-6xl mx-auto px-5 sm:px-8 py-16 sm:py-24 grid grid-cols-1 md:grid-cols-2 gap-12 border-b border-[#e3e8f0]">
        <div class="space-y-4">
            <p class="text-[11px] uppercase tracking-[0.2em] text-[#2e7d32] font-medium">Devise</p>
            <h2 class="font-display font-bold text-2xl text-[#134e6f]">
                {{ $site->get('school_motto', 'Intègre • Travailleur • Instruit • Généreux') }}
            </h2>
            <p class="text-sm sm:text-base text-[#475569] leading-relaxed">
                Quatre repères quotidiens qui guident l'attitude de l'élève à l'atelier, en salle de classe et dans sa vie professionnelle future.
            </p>
        </div>

        <div class="space-y-4">
            <p class="text-[11px] uppercase tracking-[0.2em] text-[#2e7d32] font-medium">Système Préventif</p>
            <h2 class="font-display font-bold text-2xl text-[#134e6f]">
                Raison, Religion, Affection
            </h2>
            <p class="text-sm sm:text-base text-[#475569] leading-relaxed">
                La pédagogie de Saint Jean Bosco privilégie la présence éducative, la confiance et la responsabilité :
                « Vivre sous le regard de Dieu, le cœur et les mains ouverts. »
            </p>
        </div>
    </section>

    @if($keyFigures->isNotEmpty())
        <section class="max-w-6xl mx-auto px-5 sm:px-8 py-16 sm:py-20 border-b border-[#e3e8f0]">
            <h2 class="font-display font-bold text-xl text-[#134e6f] mb-8">Repères vérifiés</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 border-t border-l border-[#e3e8f0]">
                @foreach($keyFigures as $figure)
                    <div class="p-6 border-r border-b border-[#e3e8f0] bg-white">
                        <p class="font-display font-extrabold text-3xl text-[#134e6f] tabular-nums">{{ $figure->value }}</p>
                        <p class="mt-2 text-sm font-medium text-[#111827]">{{ $figure->label }}</p>
                        @if($figure->context)
                            <p class="mt-1 text-xs text-[#475569]">{{ $figure->context }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if($leadership->isNotEmpty())
        <section class="max-w-6xl mx-auto px-5 sm:px-8 py-16 sm:py-24">
            <div class="space-y-2 mb-10">
                <p class="text-[11px] uppercase tracking-[0.2em] text-[#475569] font-medium">Gouvernance</p>
                <h2 class="font-display font-bold text-2xl sm:text-3xl text-[#134e6f]">Direction &amp; Équipe</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($leadership as $member)
                    <div class="border border-[#e3e8f0] bg-white p-6 space-y-4">
                        @if($member->photo_path)
                            <div class="aspect-[4/3] overflow-hidden bg-[#f8fafc] border border-[#e3e8f0]">
                                <img
                                    src="{{ asset('storage/' . $member->photo_path) }}"
                                    alt="{{ $member->name }}"
                                    class="w-full h-full object-cover"
                                    loading="lazy"
                                >
                            </div>
                        @endif
                        <div>
                            <h3 class="font-display font-bold text-lg text-[#111827]">{{ $member->name }}</h3>
                            <p class="text-sm text-[#134e6f] font-medium">{{ $member->role_title }}</p>
                        </div>
                        @if($member->quote)
                            <p class="text-sm text-[#475569] leading-relaxed">« {{ $member->quote }} »</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection
