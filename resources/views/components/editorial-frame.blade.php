@props([
    'src',
    'alt',
    'aspect' => 'aspect-[16/9]',
    'eager' => false,
    'interactive' => false,
    'width' => null,
    'height' => null,
])

{{-- Pure single-hairline frame (1px solid #e3e8f0) — zero double-bezel --}}
<div {{ $attributes->merge(['class' => "border border-[#e3e8f0] overflow-hidden bg-[#f8fafc] {$aspect}"]) }}>
    <img
        src="{{ $src }}"
        alt="{{ $alt }}"
        @if($width) width="{{ $width }}" @endif
        @if($height) height="{{ $height }}" @endif
        loading="{{ $eager ? 'eager' : 'lazy' }}"
        decoding="{{ $eager ? 'sync' : 'async' }}"
        @if($eager) fetchpriority="high" @endif
        class="w-full h-full object-cover {{ $interactive ? 'editorial-zoom' : '' }}"
    >
</div>
