<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $metaTitle = trim($__env->yieldContent('title')) ?: $site->get('seo_default_title', 'ITIG Don Bosco Goma — Institut Technique Industriel de Goma');
        $metaDescription = trim($__env->yieldContent('description')) ?: $site->get('seo_default_description', 'Institut Technique Industriel de Goma (ITIG Don Bosco), fondé en 1981.');
        $metaImage = trim($__env->yieldContent('og_image')) ?: ($site->filled('hero_image_path') ? asset('storage/' . $site->get('hero_image_path')) : asset('images/logo.png'));
        $canonicalUrl = trim($__env->yieldContent('canonical')) ?: url()->current();
    @endphp

    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    {{-- OpenGraph & Twitter --}}
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:locale" content="fr_CD">
    <meta property="og:site_name" content="{{ $site->get('school_name', 'Institut Technique Industriel de Goma') }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $metaImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $metaImage }}">

    {{-- Fonts: Montserrat (Display) + Geist (Body) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600&family=Montserrat:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Structured Data (EducationalOrganization) --}}
    @php
        $schemaOrg = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'EducationalOrganization',
            'name' => $site->get('school_name', 'Institut Technique Industriel de Goma'),
            'alternateName' => 'ITIG Don Bosco Goma',
            'url' => config('app.url'),
            'logo' => asset('images/logo.png'),
            'foundingDate' => '1981',
            'address' => $site->filled('contact_address') ? [
                '@type' => 'PostalAddress',
                'streetAddress' => $site->get('contact_address'),
                'addressLocality' => 'Goma',
                'addressRegion' => 'Nord-Kivu',
                'addressCountry' => 'CD',
            ] : [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Goma',
                'addressRegion' => 'Nord-Kivu',
                'addressCountry' => 'CD',
            ],
            'telephone' => $site->get('contact_phone'),
            'email' => $site->get('contact_email'),
        ]);
    @endphp
    <script type="application/ld+json">{!! json_encode($schemaOrg, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    @stack('head')
</head>
<body class="bg-[#f8fafc] text-[#111827] antialiased min-h-[100dvh] flex flex-col">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:bg-[#134e6f] focus:text-white focus:px-4 focus:py-2 focus:text-sm focus:font-medium">
        Aller au contenu principal
    </a>

    {{-- Minimalist Header (max 4 nav links + 1 conditional CTA, zero admin link) --}}
    <header class="sticky top-0 z-40 bg-[#f8fafc]/92 backdrop-blur-md border-b border-[#e3e8f0]">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 h-18 flex items-center justify-between gap-6">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0">
                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="Logo {{ $site->get('school_short_name', 'ITIG GOMA') }}"
                    class="h-10 w-10 object-contain transition-transform duration-300 ease-[cubic-bezier(0.23,1,0.32,1)] group-hover:scale-[1.03]"
                    width="40"
                    height="40"
                >
                <div class="flex flex-col leading-none">
                    <span class="font-display font-bold tracking-tight text-[#134e6f] text-base sm:text-lg">
                        {{ $site->get('school_short_name', 'ITIG GOMA') }}
                    </span>
                    <span class="text-[11px] uppercase tracking-[0.16em] text-[#475569] mt-0.5">
                        Don Bosco • 1981
                    </span>
                </div>
            </a>

            <nav aria-label="Navigation principale" class="hidden md:flex items-center gap-8 text-sm font-medium text-[#1e293b]">
                <a href="{{ route('school') }}"
                   class="py-1 border-b {{ request()->routeIs('school') ? 'border-[#134e6f] text-[#134e6f]' : 'border-transparent hover:text-[#134e6f]' }} transition-colors duration-200">
                    École
                </a>
                <a href="{{ route('programs.index') }}"
                   class="py-1 border-b {{ request()->routeIs('programs.*') ? 'border-[#134e6f] text-[#134e6f]' : 'border-transparent hover:text-[#134e6f]' }} transition-colors duration-200">
                    Filières
                </a>
                <a href="{{ route('posts.index') }}"
                   class="py-1 border-b {{ request()->routeIs('posts.*') ? 'border-[#134e6f] text-[#134e6f]' : 'border-transparent hover:text-[#134e6f]' }} transition-colors duration-200">
                    Réel &amp; Actus
                </a>
                <a href="{{ route('contact.create') }}"
                   class="py-1 border-b {{ request()->routeIs('contact.*') ? 'border-[#134e6f] text-[#134e6f]' : 'border-transparent hover:text-[#134e6f]' }} transition-colors duration-200">
                    Contact
                </a>
            </nav>

            <div class="flex items-center gap-3">
                @if($site->bool('admissions_open', true))
                    <a href="{{ route('admissions.create') }}"
                       class="hidden sm:inline-flex items-center gap-2 bg-[#134e6f] hover:bg-[#0e3b54] text-white text-sm font-medium px-4 py-2 rounded-full transition-all duration-200 active:scale-[0.97]">
                        <span>{{ $site->get('admissions_cta_label', 'Admissions') }}</span>
                        <span aria-hidden="true" class="text-xs opacity-80">↗</span>
                    </a>
                @endif

                <button
                    type="button"
                    id="mobile-menu-toggle"
                    aria-expanded="false"
                    aria-controls="mobile-nav-drawer"
                    aria-label="Ouvrir le menu"
                    class="md:hidden inline-flex items-center justify-center w-10 h-10 border border-[#e3e8f0] rounded-full text-[#134e6f] hover:bg-white transition-colors"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Navigation Drawer --}}
        <div id="mobile-nav-drawer" class="hidden md:hidden border-t border-[#e3e8f0] bg-[#f8fafc]">
            <nav aria-label="Navigation mobile" class="max-w-6xl mx-auto px-5 py-6 flex flex-col gap-4 text-base font-medium text-[#1e293b]">
                <a href="{{ route('school') }}" class="py-2 border-b border-[#e3e8f0] {{ request()->routeIs('school') ? 'text-[#134e6f]' : '' }}">École</a>
                <a href="{{ route('programs.index') }}" class="py-2 border-b border-[#e3e8f0] {{ request()->routeIs('programs.*') ? 'text-[#134e6f]' : '' }}">Filières</a>
                <a href="{{ route('posts.index') }}" class="py-2 border-b border-[#e3e8f0] {{ request()->routeIs('posts.*') ? 'text-[#134e6f]' : '' }}">Réel &amp; Actus</a>
                <a href="{{ route('contact.create') }}" class="py-2 border-b border-[#e3e8f0] {{ request()->routeIs('contact.*') ? 'text-[#134e6f]' : '' }}">Contact</a>
                @if($site->bool('admissions_open', true))
                    <a href="{{ route('admissions.create') }}" class="mt-2 inline-flex items-center justify-center gap-2 bg-[#134e6f] text-white px-5 py-3 rounded-full text-sm font-medium">
                        {{ $site->get('admissions_cta_label', 'Admissions') }} ↗
                    </a>
                @endif
            </nav>
        </div>
    </header>

    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    {{-- Minimalist Footer --}}
    <footer class="border-t border-[#e3e8f0] bg-[#f8fafc] mt-24">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 py-14 grid grid-cols-1 md:grid-cols-12 gap-10">
            <div class="md:col-span-5 space-y-4">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo ITIG" class="h-9 w-9 object-contain" width="36" height="36">
                    <div>
                        <p class="font-display font-bold text-[#134e6f] text-sm tracking-tight">
                            {{ $site->get('school_name', 'Institut Technique Industriel de Goma') }}
                        </p>
                        <p class="text-xs text-[#475569]">
                            {{ $site->get('school_tutelle', 'Don Bosco • Vice-Province ACE Saint Joseph') }}
                        </p>
                    </div>
                </div>
                <p class="text-sm text-[#475569] leading-relaxed max-w-sm">
                    {{ $site->get('school_motto', 'Intègre • Travailleur • Instruit • Généreux') }}
                </p>
            </div>

            <div class="md:col-span-3 space-y-3">
                <p class="text-xs uppercase tracking-[0.16em] text-[#475569] font-medium">Navigation</p>
                <ul class="space-y-2 text-sm text-[#1e293b]">
                    <li><a href="{{ route('school') }}" class="hover:text-[#134e6f] transition-colors">L'École &amp; l'Esprit Salésien</a></li>
                    <li><a href="{{ route('programs.index') }}" class="hover:text-[#134e6f] transition-colors">Filières &amp; Ateliers</a></li>
                    <li><a href="{{ route('posts.index') }}" class="hover:text-[#134e6f] transition-colors">Réel &amp; Actualités</a></li>
                    @if($site->bool('admissions_open', true))
                        <li><a href="{{ route('admissions.create') }}" class="hover:text-[#134e6f] transition-colors">Admissions</a></li>
                    @endif
                    <li><a href="{{ route('contact.create') }}" class="hover:text-[#134e6f] transition-colors">Contact</a></li>
                </ul>
            </div>

            <div class="md:col-span-4 space-y-3">
                <p class="text-xs uppercase tracking-[0.16em] text-[#475569] font-medium">Goma • Nord-Kivu</p>
                <ul class="space-y-2 text-sm text-[#475569]">
                    @if($site->filled('contact_address'))
                        <li>{{ $site->get('contact_address') }}</li>
                    @endif
                    @if($site->filled('contact_phone'))
                        <li>Tél : <a href="tel:{{ preg_replace('/\s+/', '', $site->get('contact_phone')) }}" class="text-[#1e293b] hover:text-[#134e6f]">{{ $site->get('contact_phone') }}</a></li>
                    @endif
                    @if($site->filled('contact_email'))
                        <li>E-mail : <a href="mailto:{{ $site->get('contact_email') }}" class="text-[#1e293b] hover:text-[#134e6f]">{{ $site->get('contact_email') }}</a></li>
                    @endif
                    @if($site->filled('contact_hours'))
                        <li>Horaires : {{ $site->get('contact_hours') }}</li>
                    @endif
                    @if(!$site->filled('contact_address') && !$site->filled('contact_phone') && !$site->filled('contact_email'))
                        <li>Institut Technique Industriel de Goma — Depuis 1981.</li>
                    @endif
                </ul>
            </div>
        </div>

        <div class="border-t border-[#e3e8f0]">
            <div class="max-w-6xl mx-auto px-5 sm:px-8 py-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs text-[#475569]">
                <p>&copy; {{ date('Y') }} {{ $site->get('school_name', 'Institut Technique Industriel de Goma') }}. Tous droits réservés.</p>
                <div class="flex items-center gap-5">
                    <a href="{{ route('legal') }}" class="hover:text-[#134e6f] transition-colors">Mentions légales</a>
                    <a href="{{ route('privacy') }}" class="hover:text-[#134e6f] transition-colors">Confidentialité</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
