@extends('layouts.front')

@section('title', $pageTitle . ' — ITIG Don Bosco Goma')

@section('content')
    <section class="max-w-4xl mx-auto px-5 sm:px-8 pt-16 sm:pt-24 pb-20">
        <p class="text-[11px] uppercase tracking-[0.2em] text-[#475569] font-medium">
            Informations légales
        </p>
        <h1 class="mt-4 font-display font-extrabold text-3xl sm:text-4xl tracking-tight text-[#134e6f]">
            {{ $pageTitle }}
        </h1>

        <div class="mt-10 border-t border-[#e3e8f0] pt-8 text-base text-[#1e293b] leading-relaxed whitespace-pre-line">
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
