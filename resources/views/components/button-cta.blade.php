@props([
    'href' => null,
    'type' => 'button',
    'variant' => 'primary', // primary (#134e6f), light (white on #134e6f), outline
    'icon' => 'arrow-up-right',
])

@php
    $baseClasses = 'group inline-flex items-center justify-between gap-4 rounded-full pl-6 pr-2 py-2 min-h-[48px] text-sm font-medium transition-all duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] active:scale-[0.97]';

    $variantClasses = match ($variant) {
        'light' => 'bg-white text-[#134e6f] hover:bg-[#f8fafc]',
        'outline' => 'border border-[#e3e8f0] bg-white text-[#134e6f] hover:border-[#134e6f]',
        default => 'bg-[#134e6f] text-white hover:bg-[#0e3b54]',
    };

    $circleClasses = match ($variant) {
        'light' => 'bg-[#134e6f]/10 text-[#134e6f]',
        'outline' => 'bg-[#134e6f]/8 text-[#134e6f]',
        default => 'bg-white/15 text-white',
    };
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => "{$baseClasses} {$variantClasses}"]) }}>
        <span>{{ $slot }}</span>
        <span class="w-8 h-8 rounded-full {{ $circleClasses }} flex items-center justify-center shrink-0 transition-transform duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:scale-105" aria-hidden="true">
            <x-icon :name="$icon" class="w-4 h-4" />
        </span>
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => "{$baseClasses} {$variantClasses}"]) }}>
        <span>{{ $slot }}</span>
        <span class="w-8 h-8 rounded-full {{ $circleClasses }} flex items-center justify-center shrink-0 transition-transform duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:scale-105" aria-hidden="true">
            <x-icon :name="$icon" class="w-4 h-4" />
        </span>
    </button>
@endif
