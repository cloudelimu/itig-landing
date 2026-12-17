<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Administration') — ITIG Don Bosco Goma</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600&family=Montserrat:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f8fafc] text-[#111827] antialiased min-h-[100dvh] flex flex-col lg:flex-row">
    {{-- Sidebar --}}
    <aside class="w-full lg:w-64 shrink-0 border-b lg:border-b-0 lg:border-r border-[#e3e8f0] bg-white flex flex-col justify-between">
        <div>
            <div class="px-6 py-5 border-b border-[#e3e8f0] flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="Logo ITIG" class="h-8 w-8 object-contain">
                <div>
                    <p class="font-display font-bold text-sm text-[#134e6f] leading-none">ITIG GOMA</p>
                    <p class="text-[11px] text-[#475569] mt-1">Back-Office</p>
                </div>
            </div>

            <nav aria-label="Menu administration" class="p-4 space-y-1 text-sm">
                @php
                    $navItems = [
                        ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'label' => 'Tableau de bord'],
                        ['route' => 'admin.hero-slides.index', 'match' => 'admin.hero-slides.*', 'label' => 'Slides Hero'],
                        ['route' => 'admin.settings.edit', 'match' => 'admin.settings.*', 'label' => 'Paramètres & SEO'],
                        ['route' => 'admin.programs.index', 'match' => 'admin.programs.*', 'label' => 'Filières'],
                        ['route' => 'admin.posts.index', 'match' => 'admin.posts.*', 'label' => 'Actus & Réalisations'],
                        ['route' => 'admin.facts.index', 'match' => 'admin.facts.*', 'label' => 'Repères & Direction'],
                        ['route' => 'admin.admissions.index', 'match' => 'admin.admissions.*', 'label' => 'Admissions'],
                        ['route' => 'admin.messages.index', 'match' => 'admin.messages.*', 'label' => 'Messages'],
                        ['route' => 'admin.media.index', 'match' => 'admin.media.*', 'label' => 'Médiathèque'],
                    ];
                @endphp

                @foreach($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       class="block px-3.5 py-2.5 rounded-lg font-medium transition-colors {{ request()->routeIs($item['match']) ? 'bg-[#134e6f] text-white' : 'text-[#1e293b] hover:bg-[#f8fafc] hover:text-[#134e6f]' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach

                @if(auth()->user()?->isSuperAdmin())
                    <a href="{{ route('admin.users.index') }}"
                       class="block px-3.5 py-2.5 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-[#134e6f] text-white' : 'text-[#1e293b] hover:bg-[#f8fafc] hover:text-[#134e6f]' }}">
                        Équipe Admin
                    </a>
                @endif
            </nav>
        </div>

        <div class="p-4 border-t border-[#e3e8f0] space-y-3">
            <div class="px-2">
                <p class="text-xs font-medium text-[#111827] truncate">{{ auth()->user()?->name }}</p>
                <p class="text-[11px] text-[#475569]">{{ auth()->user()?->role }}</p>
            </div>
            <div class="flex items-center justify-between gap-2">
                <a href="{{ route('home') }}" target="_blank" class="text-xs text-[#134e6f] hover:underline px-2 py-1">
                    Voir le site ↗
                </a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs text-red-700 hover:underline px-2 py-1">
                        Déconnexion
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="flex-1 min-w-0">
        <header class="border-b border-[#e3e8f0] bg-white px-6 sm:px-10 py-5 flex items-center justify-between gap-4">
            <h1 class="font-display font-bold text-xl text-[#134e6f]">
                @yield('title', 'Administration')
            </h1>
            <div class="text-xs text-[#475569]">
                @yield('header_actions')
            </div>
        </header>

        <main class="p-6 sm:p-10 max-w-6xl">
            @if(session('success'))
                <div class="mb-6 border border-[#2e7d32]/30 bg-[#2e7d32]/5 px-4 py-3 text-sm text-[#2e7d32] font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700 space-y-1">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
