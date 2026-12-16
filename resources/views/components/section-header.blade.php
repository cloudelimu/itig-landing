@props([
    'eyebrow',
    'title',
    'actionHref' => null,
    'actionLabel' => null,
    'dark' => false,
])

<div {{ $attributes->merge(['class' => 'flex flex-col sm:flex-row sm:items-end justify-between gap-6 pb-8 border-b ' . ($dark ? 'border-white/15' : 'border-[#e3e8f0]')]) }}>
    <div class="space-y-3">
        <span class="inline-flex items-center rounded-full px-3 py-1 text-[10px] uppercase tracking-[0.2em] font-medium {{ $dark ? 'bg-white/10 text-white/85' : 'bg-[#134e6f]/6 text-[#134e6f]' }}">
            {{ $eyebrow }}
        </span>
        <h2 class="type-section font-semibold {{ $dark ? 'text-white' : 'text-[#134e6f]' }}">
            {{ $title }}
        </h2>
    </div>

    @if($actionHref && $actionLabel)
        <a href="{{ $actionHref }}"
           class="group inline-flex items-center gap-2 text-sm font-medium {{ $dark ? 'text-white hover:text-white/80' : 'text-[#134e6f] hover:text-[#0e3b54]' }} transition-colors min-h-[44px] py-2">
            <span>{{ $actionLabel }}</span>
            <x-icon name="arrow-right" class="w-4 h-4 transition-transform duration-200 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:translate-x-1" />
        </a>
    @endif
</div>
