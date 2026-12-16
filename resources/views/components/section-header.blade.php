@props([
    'eyebrow',
    'title',
    'actionHref' => null,
    'actionLabel' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col sm:flex-row sm:items-end justify-between gap-6 pb-8 border-b border-[#e3e8f0]']) }}>
    <div class="space-y-3">
        <p class="text-xs uppercase tracking-[0.14em] text-[#475569] font-medium">
            {{ $eyebrow }}
        </p>
        <h2 class="type-section font-semibold text-[#134e6f]">
            {{ $title }}
        </h2>
    </div>

    @if($actionHref && $actionLabel)
        <a href="{{ $actionHref }}"
           class="group inline-flex items-center gap-2 text-sm font-medium text-[#134e6f] hover:text-[#0e3b54] transition-colors min-h-[44px] py-2">
            <span>{{ $actionLabel }}</span>
            <x-icon name="arrow-right" class="w-4 h-4 transition-transform duration-200 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:translate-x-1" />
        </a>
    @endif
</div>
