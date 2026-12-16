@extends('layouts.front')

@section('title', $pageTitle . ' — ITIG Don Bosco Goma')

@section('content')
    <section class="max-w-3xl mx-auto px-6 md:px-8 pt-16 md:pt-24 pb-24">
        <p class="text-xs uppercase tracking-[0.14em] text-[#475569] font-medium">
            Informations légales
        </p>
        <h1 class="mt-4 type-section sm:text-4xl font-bold text-[#134e6f]">
            {{ $pageTitle }}
        </h1>

        <div class="mt-10 border-t border-[#e3e8f0] pt-8 text-base text-[#1e293b] leading-[1.7] whitespace-pre-line max-w-[65ch]">
            @if($site->filled($settingKey))
                {{ $site->get($settingKey) }}
            @else
                <p class="text-[#475569]">
                    {{ $site->get('school_name', 'Institut Technique Industriel de Goma') }} — {{ $site->get('school_tutelle', 'Don Bosco • Vice-Province ACE Saint Joseph') }}, Goma, République Démocratique du Congo.
                </p>
            @endif
        </div>
    </section>
@endsection
