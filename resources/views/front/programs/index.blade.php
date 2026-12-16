@extends('layouts.front')

@section('title', 'Filières & Ateliers — ITIG Don Bosco Goma')
@section('description', 'Découvrez les filières techniques de l\'ITIG Don Bosco à Goma : Mécanique générale, Mécanique automobile, Électricité, Électronique et préparation de Construction.')

@section('content')
    <section class="max-w-6xl mx-auto px-5 sm:px-8 pt-16 sm:pt-24 pb-14 border-b border-[#e3e8f0]">
        <p class="text-[11px] uppercase tracking-[0.2em] text-[#475569] font-medium">
            Formation technique industrielle
        </p>
        <h1 class="mt-4 font-display font-extrabold text-3xl sm:text-5xl tracking-tight text-[#134e6f] leading-[1.1]">
            Filières &amp; Ateliers
        </h1>
        <p class="mt-5 text-base sm:text-lg text-[#1e293b] max-w-2xl leading-relaxed">
            Des parcours ancrés dans la pratique d'atelier, la rigueur industrielle et l'accompagnement salésien à Goma.
        </p>
    </section>

    <section class="max-w-6xl mx-auto px-5 sm:px-8 py-12 sm:py-16">
        <div class="divide-y divide-[#e3e8f0] border-b border-[#e3e8f0]">
            @foreach($programs as $index => $program)
                @php
                    $number = $program->code ?: str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
                @endphp
                <article class="py-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    <div class="lg:col-span-5 space-y-3">
                        <div class="flex items-center gap-4">
                            <span class="font-display text-xs font-semibold tracking-widest text-[#475569] tabular-nums">
                                {{ $number }}
                            </span>
                            @if($program->isUpcoming())
                                <span class="inline-flex items-center px-2.5 py-0.5 text-[11px] font-medium uppercase tracking-[0.14em] text-[#2e7d32] border border-[#2e7d32]/30 rounded-full">
                                    Prochainement
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 text-[11px] font-medium uppercase tracking-[0.14em] text-[#134e6f] border border-[#134e6f]/25 rounded-full">
                                    Filière active
                                </span>
                            @endif
                        </div>

                        <h2 class="font-display font-bold text-2xl sm:text-3xl tracking-tight text-[#111827]">
                            <a href="{{ route('programs.show', $program->slug) }}" class="hover:text-[#134e6f] transition-colors">
                                {{ $program->name }}
                            </a>
                        </h2>
                    </div>

                    <div class="lg:col-span-7 space-y-5">
                        @if($program->summary)
                            <p class="text-base text-[#1e293b] leading-relaxed">
                                {{ $program->summary }}
                            </p>
                        @endif

                        @if($program->image_path)
                            <div class="border border-[#e3e8f0] bg-white p-1.5 max-w-md">
                                <img
                                    src="{{ asset('storage/' . $program->image_path) }}"
                                    alt="{{ $program->name }}"
                                    class="w-full aspect-[16/10] object-cover"
                                    loading="lazy"
                                >
                            </div>
                        @endif

                        <div class="flex flex-wrap items-center gap-6 pt-1">
                            <a href="{{ route('programs.show', $program->slug) }}"
                               class="inline-flex items-center gap-2 text-sm font-medium text-[#134e6f] hover:text-[#0e3b54]">
                                <span>Voir les détails</span>
                                <span aria-hidden="true">→</span>
                            </a>

                            @if(!$program->isUpcoming() && $site->bool('admissions_open', true))
                                <a href="{{ route('admissions.create', ['filiere' => $program->slug]) }}"
                                   class="text-sm text-[#2e7d32] font-medium hover:underline underline-offset-4">
                                    Pré-inscription dans cette filière
                                </a>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection
