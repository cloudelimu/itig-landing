@props([
    'program',
    'index' => 0,
    'admissionsOpen' => true,
])

@php
    $panelId = 'program-panel-' . $program->id;
    $number = $program->code ?: str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
@endphp

<div class="program-row-wrap border-b border-[#e3e8f0]" data-expanded="false">
    <span class="program-row-accent" aria-hidden="true"></span>

    <button
        type="button"
        data-program-trigger
        aria-expanded="false"
        aria-controls="{{ $panelId }}"
        class="program-trigger w-full min-h-[84px] py-7 sm:py-8 pl-4 sm:pl-6 pr-2 text-left flex items-center justify-between gap-6 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#134e6f]"
    >
        <div class="flex flex-wrap items-baseline gap-x-6 sm:gap-x-10 gap-y-2">
            <span class="font-display text-xs sm:text-sm font-semibold tracking-[-0.03em] text-[#475569] tabular-nums w-6">
                {{ $number }}
            </span>

            <span class="program-row-title font-display font-semibold text-[clamp(1.35rem,2.8vw,2.45rem)] leading-[1.12] tracking-[-0.025em] text-[#111827]">
                {{ $program->name }}
            </span>

            @if($program->isUpcoming())
                <span class="text-[11px] font-medium uppercase tracking-[0.14em] text-[#2e7d32] border border-[#2e7d32]/30 px-2.5 py-0.5">
                    Prochainement
                </span>
            @endif
        </div>

        <span class="w-11 h-11 shrink-0 border border-[#e3e8f0] bg-white flex items-center justify-center text-[#134e6f]" aria-hidden="true">
            <x-icon name="plus-minus" class="w-4 h-4" />
        </span>
    </button>

    <div id="{{ $panelId }}" data-open="false" class="program-panel">
        <div class="program-panel-inner">
            <div class="pb-8 pl-4 sm:pl-22 pr-4 max-w-[65ch] space-y-5">
                @if($program->summary)
                    <p class="text-base leading-[1.65] text-[#1e293b]">
                        {{ $program->summary }}
                    </p>
                @endif

                @if($program->objectives)
                    <p class="text-sm leading-[1.65] text-[#475569] border-l-2 border-[#134e6f] pl-4">
                        {{ \Illuminate\Support\Str::limit(strip_tags($program->objectives), 220) }}
                    </p>
                @endif

                <div class="flex flex-wrap items-center gap-6 pt-2">
                    <x-button-cta :href="route('programs.show', $program->slug)" variant="outline" icon="arrow-right">
                        Consulter la fiche filière
                    </x-button-cta>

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
