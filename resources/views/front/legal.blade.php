@extends('layouts.front')

@section('title', $pageTitle . ' — ITIG Don Bosco Goma')

@section('content')
    <header class="page-intro">
        <div class="page-intro__inner">
            <h1 class="page-intro__title">{{ $pageTitle }}</h1>
            <p class="page-intro__lead">Informations légales de l'ITIG Don Bosco à Goma.</p>
        </div>
    </header>

    <section class="max-w-3xl mx-auto px-6 md:px-8 py-16 md:py-24">
        <div class="text-base text-[#1e293b] leading-[1.7] whitespace-pre-line max-w-[65ch]">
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
