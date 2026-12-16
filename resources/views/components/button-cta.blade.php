@props([
    'href' => null,
    'type' => 'button',
    'variant' => 'primary', // primary (#134e6f), outline
    'icon' => 'arrow-up-right',
])

@php
    $baseClasses = 'group inline-flex items-center justify-center gap-3 px-6 min-h-[48px] text-sm font-medium transition-all duration-200 ease-[cubic-bezier(0.22,1,0.36,1)] active:scale-[0.985]';

    $variantClasses = match ($variant) {
        'outline' => 'border border-[#e3e8f0] bg-white text-[#134e6f] hover:border-[#134e6f]',
        default => 'bg-[#134e6f] text-white hover:bg-[#0e3b54]',
    };
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => "{$baseClasses} {$variantClasses}"]) }}>
        <span>{{ $slot }}</span>
        <x-icon :name="$icon" class="w-4 h-4 transition-transform duration-200 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:translate-x-0.5 {{ $icon === 'arrow-up-right' ? 'group-hover:-translate-y-0.5' : '' }}" />
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => "{$baseClasses} {$variantClasses}"]) }}>
        <span>{{ $slot }}</span>
        <x-icon :name="$icon" class="w-4 h-4 transition-transform duration-200 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:translate-x-0.5 {{ $icon === 'arrow-up-right' ? 'group-hover:-translate-y-0.5' : '' }}" />
    </button>
@endif
