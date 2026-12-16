@extends('layouts.front')

@section('title', 'Filières & Ateliers — ITIG Don Bosco Goma')
@section('description', 'Découvrez les filières techniques de l\'ITIG Don Bosco à Goma : Mécanique générale, Mécanique automobile, Électricité, Électronique et préparation de Construction.')

@section('content')
    <section class="max-w-7xl mx-auto px-6 md:px-12 pt-14 md:pt-24 pb-16 border-b border-[#e3e8f0]">
        <span class="inline-flex items-center gap-2 rounded-full border border-[#e3e8f0] bg-white px-3.5 py-1 text-[10px] uppercase tracking-[0.2em] text-[#475569] font-medium">
            Formation technique industrielle
        </span>
        <h1 class="mt-6 type-hero font-bold text-[#134e6f]">
            Filières &amp; Ateliers
        </h1>
        <p class="mt-6 text-base sm:text-lg leading-[1.65] text-[#1e293b] max-w-[62ch]">
            Des parcours ancrés dans la pratique d'atelier, la rigueur industrielle et l'accompagnement salésien à Goma.
        </p>
    </section>

    <section class="max-w-7xl mx-auto px-6 md:px-12 py-12 md:py-20">
        <div class="divide-y divide-[#e3e8f0] border-b border-[#e3e8f0]">
            @foreach($programs as $index => $program)
                @php
                    $number = $program->code ?: str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
                @endphp
                <article class="py-12 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                    <div class="lg:col-span-5 space-y-4">
                        <div class="flex items-center gap-4">
                            <span class="font-display text-xs font-semibold tracking-[-0.03em] text-[#475569] tabular-nums">
                                {{ $number }}
                            </span>
                            @if($program->isUpcoming())
                                <span class="rounded-full px-3 py-1 text-[10px] font-medium uppercase tracking-[0.18em] text-[#2e7d32] bg-[#2e7d32]/8 border border-[#2e7d32]/25">
                                    Prochainement
                                </span>
                            @else
                                <span class="rounded-full px-3 py-1 text-[10px] font-medium uppercase tracking-[0.18em] text-[#134e6f] bg-[#134e6f]/6 border border-[#134e6f]/20">
                                    Filière active
                                </span>
                            @endif
                        </div>

                        <h2 class="type-section font-semibold text-[#111827]">
                            <a href="{{ route('programs.show', $program->slug) }}" class="hover:text-[#134e6f] transition-colors">
                                {{ $program->name }}
                            </a>
                        </h2>
                    </div>

                    <div class="lg:col-span-7 space-y-6">
                        @if($program->summary)
                            <p class="text-base leading-[1.65] text-[#1e293b] max-w-[62ch]">
                                {{ $program->summary }}
                            </p>
                        @endif

                        @if($program->image_path)
                            <a href="{{ route('programs.show', $program->slug) }}" class="group block max-w-lg">
                                <x-editorial-frame
                                    :src="asset('storage/' . $program->image_path)"
                                    :alt="$program->name"
                                    aspect="aspect-[16/10]"
                                    :interactive="true"
                                    class="rounded-[1rem]"
                                />
                            </a>
                        @endif

                        <div class="flex flex-wrap items-center gap-6 pt-1">
                            <x-button-cta :href="route('programs.show', $program->slug)" variant="outline" icon="arrow-right">
                                Voir la fiche complète
                            </x-button-cta>

                            @if(!$program->isUpcoming() && $site->bool('admissions_open', true))
                                <a href="{{ route('admissions.create', ['filiere' => $program->slug]) }}"
                                   class="inline-flex items-center gap-1.5 text-sm text-[#2e7d32] font-medium hover:underline underline-offset-4 min-h-[44px]">
                                    <span>Pré-inscription</span>
                                    <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
                                </a>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection
