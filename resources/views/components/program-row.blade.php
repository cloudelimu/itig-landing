@props([
    'program',
    'index' => 0,
    'admissionsOpen' => true,
])

@php
    $panelId = 'program-panel-' . $program->id;
    $number = $program->code ?: str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
@endphp

<div class="border-b border-[#e3e8f0]">
    <button
        type="button"
        data-program-trigger
        aria-expanded="false"
        aria-controls="{{ $panelId }}"
        class="program-trigger w-full min-h-[76px] py-6 sm:py-8 text-left flex items-center justify-between gap-6 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#134e6f]"
    >
        <div class="flex flex-wrap items-baseline gap-x-6 sm:gap-x-12 gap-y-2">
            <span class="font-display text-xs sm:text-sm font-semibold tracking-[-0.03em] text-[#475569] tabular-nums w-6">
                {{ $number }}
            </span>

            <span class="program-row-title font-display font-semibold text-[clamp(1.25rem,2.6vw,2.25rem)] leading-[1.15] tracking-[-0.02em] text-[#111827]">
                {{ $program->name }}
            </span>

            @if($program->isUpcoming())
                <span class="inline-flex items-center gap-1.5 text-[11px] font-medium uppercase tracking-[0.14em] text-[#2e7d32] border border-[#2e7d32]/30 px-2.5 py-1">
                    Prochainement
                </span>
            @endif
        </div>

        <span class="w-11 h-11 shrink-0 border border-[#e3e8f0] flex items-center justify-center text-[#134e6f]" aria-hidden="true">
            <x-icon name="plus-minus" class="w-4 h-4" />
        </span>
    </button>

    <div id="{{ $panelId }}" data-open="false" class="program-panel">
        <div class="program-panel-inner">
            <div class="pb-8 sm:pl-18 pr-2 max-w-[65ch] space-y-5">
                @if($program->summary)
                    <p class="text-base leading-[1.65] text-[#1e293b]">
                        {{ $program->summary }}
                    </p>
                @endif

                @if($program->objectives)
                    <p class="text-sm leading-[1.65] text-[#475569] border-l border-[#134e6f] pl-4">
                        {{ \Illuminate\Support\Str::limit(strip_tags($program->objectives), 220) }}
                    </p>
                @endif

                <div class="flex flex-wrap items-center gap-8 pt-2">
                    <a href="{{ route('programs.show', $program->slug) }}"
                       class="group inline-flex items-center gap-2 text-sm font-medium text-[#134e6f] hover:text-[#0e3b54] min-h-[44px]">
                        <span>Consulter la fiche filière</span>
                        <x-icon name="arrow-right" class="w-4 h-4 transition-transform duration-200 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:translate-x-1" />
                    </a>

                    @if(!$program->isUpcoming() && $admissionsOpen)
                        <a href="{{ route('admissions.create', ['filiere' => $program->slug]) }}"
                           class="inline-flex items-center gap-1.5 text-sm font-medium text-[#2e7d32] hover:underline underline-offset-4 min-h-[44px]">
                            <span>Demander une orientation</span>
                            <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
