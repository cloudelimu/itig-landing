<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $rawTitle = trim($__env->yieldContent('title')) ?: $site->get('seo_default_title', 'ITIG Don Bosco — Institut Technique Industriel de Goma');
        $rawDescription = trim($__env->yieldContent('description')) ?: $site->get('seo_default_description', 'Institut Technique Industriel de Goma (ITIG Don Bosco), fondé en 1981.');
        $metaTitle = strip_tags(html_entity_decode($rawTitle, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $metaDescription = strip_tags(html_entity_decode($rawDescription, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $safeAttrTitle = str_replace('"', '&quot;', $metaTitle);
        $safeAttrDescription = str_replace('"', '&quot;', $metaDescription);
        $metaImage = trim($__env->yieldContent('og_image')) ?: ($site->filled('hero_image_path') ? asset('storage/' . $site->get('hero_image_path')) : asset('images/logo.png'));
        $canonicalUrl = trim($__env->yieldContent('canonical')) ?: url()->current();
    @endphp

    <title>{!! str_replace(['<', '>'], '', $metaTitle) !!}</title>
    <meta name="description" content="{!! $safeAttrDescription !!}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    {{-- OpenGraph & Twitter --}}
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:locale" content="fr_CD">
    <meta property="og:site_name" content="{{ $site->get('school_name', 'Institut Technique Industriel de Goma') }}">
    <meta property="og:title" content="{!! $safeAttrTitle !!}">
    <meta property="og:description" content="{!! $safeAttrDescription !!}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $metaImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{!! $safeAttrTitle !!}">
    <meta name="twitter:description" content="{!! $safeAttrDescription !!}">
    <meta name="twitter:image" content="{{ $metaImage }}">

    {{-- Fonts: Montserrat (500, 600, 700) + Geist (400, 500, 600) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600&family=Montserrat:wght@500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Structured Data (EducationalOrganization) --}}
    @php
        $schemaOrg = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'EducationalOrganization',
            'name' => $site->get('school_name', 'Institut Technique Industriel de Goma'),
            'alternateName' => 'ITIG Don Bosco',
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

    {{-- Floating Glassmorphism Navbar (fixed top-4 for fullscreen Hero integration) --}}
    <div class="fixed top-4 left-0 right-0 z-40 px-4 md:px-8 pointer-events-none">
        <header class="pointer-events-auto max-w-6xl mx-auto rounded-full backdrop-blur-2xl bg-[#f8fafc]/82 border border-[#e3e8f0] shadow-[0_8px_32px_rgba(19,78,111,0.08)] px-4 sm:px-6 h-16 flex items-center justify-between gap-4 relative overflow-hidden">
            <div id="scroll-progress-bar" class="scroll-progress-bar absolute bottom-0 left-6 right-6 h-[1.5px] bg-[#134e6f]/60 pointer-events-none" aria-hidden="true"></div>

            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0 min-h-[44px]">
                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="Logo ITIG Don Bosco"
                    class="h-9 w-9 object-contain"
                    width="36"
                    height="36"
                >
                <span class="font-display font-bold tracking-[-0.02em] text-[#134e6f] text-sm sm:text-base whitespace-nowrap">
                    ITIG Don Bosco
                </span>
            </a>

            <nav aria-label="Navigation principale" class="hidden md:flex items-center gap-8 text-sm font-medium text-[#1e293b]">
                <a href="{{ route('school') }}"
                   data-active="{{ request()->routeIs('school') ? 'true' : 'false' }}"
                   class="nav-link-line py-1.5 {{ request()->routeIs('school') ? 'text-[#134e6f]' : 'hover:text-[#134e6f]' }} transition-colors duration-200">
                    École
                </a>
                <a href="{{ route('programs.index') }}"
                   data-active="{{ request()->routeIs('programs.*') ? 'true' : 'false' }}"
                   class="nav-link-line py-1.5 {{ request()->routeIs('programs.*') ? 'text-[#134e6f]' : 'hover:text-[#134e6f]' }} transition-colors duration-200">
                    Filières
                </a>
                <a href="{{ route('posts.index') }}"
                   data-active="{{ request()->routeIs('posts.*') ? 'true' : 'false' }}"
                   class="nav-link-line py-1.5 {{ request()->routeIs('posts.*') ? 'text-[#134e6f]' : 'hover:text-[#134e6f]' }} transition-colors duration-200">
                    Réel &amp; Actus
                </a>
                <a href="{{ route('contact.create') }}"
                   data-active="{{ request()->routeIs('contact.*') ? 'true' : 'false' }}"
                   class="nav-link-line py-1.5 {{ request()->routeIs('contact.*') ? 'text-[#134e6f]' : 'hover:text-[#134e6f]' }} transition-colors duration-200">
                    Contact
                </a>
            </nav>

            <div class="flex items-center gap-2">
                @if($site->bool('admissions_open', true))
                    <a href="{{ route('admissions.create') }}"
                       class="hidden sm:inline-flex items-center gap-2.5 rounded-full bg-[#134e6f] hover:bg-[#0e3b54] text-white text-xs sm:text-sm font-medium pl-4 pr-1.5 py-1.5 min-h-[40px] transition-all duration-200 active:scale-[0.97] group">
                        <span>{{ $site->get('admissions_cta_label', 'Admissions') }}</span>
                        <span class="w-7 h-7 rounded-full bg-white/15 flex items-center justify-center transition-transform duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:translate-x-0.5 group-hover:-translate-y-0.5" aria-hidden="true">
                            <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
                        </span>
                    </a>
                @endif

                <button
                    type="button"
                    id="mobile-menu-toggle"
                    aria-expanded="false"
                    aria-controls="mobile-nav-overlay"
                    aria-label="Ouvrir le menu"
                    class="ham-btn md:hidden relative inline-flex flex-col items-center justify-center gap-[5px] w-11 h-11 rounded-full border border-[#e3e8f0] bg-white text-[#134e6f]"
                >
                    <span class="ham-line ham-top block w-4 h-[1.5px] bg-current rounded-full"></span>
                    <span class="ham-line ham-bottom block w-4 h-[1.5px] bg-current rounded-full"></span>
                </button>
            </div>
        </header>
    </div>

    {{-- Fullscreen Mobile Glass Overlay (#134e6f/95 with staggered reveal) --}}
    <div id="mobile-nav-overlay" data-open="false" aria-hidden="true"
         class="mobile-overlay fixed inset-0 z-30 md:hidden bg-[#134e6f]/95 backdrop-blur-3xl text-white flex flex-col justify-between px-8 pt-28 pb-12">
        <nav aria-label="Navigation mobile" class="flex flex-col gap-2">
            @php
                $mobileLinks = [
                    ['route' => 'home', 'label' => 'Accueil', 'delay' => '60ms'],
                    ['route' => 'school', 'label' => "L'École & L'Esprit Salésien", 'delay' => '110ms'],
                    ['route' => 'programs.index', 'label' => 'Filières & Ateliers', 'delay' => '160ms'],
                    ['route' => 'posts.index', 'label' => 'Réel & Actualités', 'delay' => '210ms'],
                    ['route' => 'contact.create', 'label' => 'Contact', 'delay' => '260ms'],
                ];
            @endphp

            @foreach($mobileLinks as $item)
                <a href="{{ route($item['route']) }}"
                   style="transition-delay: {{ $item['delay'] }}"
                   class="mobile-overlay-item font-display font-bold text-2xl sm:text-3xl tracking-[-0.02em] py-3.5 border-b border-white/15 flex items-center justify-between">
                    <span>{{ $item['label'] }}</span>
                    <x-icon name="arrow-right" class="w-5 h-5 opacity-60" />
                </a>
            @endforeach
        </nav>

        <div class="mobile-overlay-item space-y-5" style="transition-delay: 310ms">
            @if($site->bool('admissions_open', true))
                <x-button-cta :href="route('admissions.create')" variant="light" class="w-full">
                    {{ $site->get('admissions_cta_label', 'Admissions') }} &amp; Pré-inscription
                </x-button-cta>
            @endif
            <p class="text-xs uppercase tracking-[0.16em] text-white/65">
                ITIG Don Bosco • Goma
            </p>
        </div>
    </div>

    {{-- Top padding for inner pages; Home fullscreen Hero starts at y=0 --}}
    <main id="main-content" class="flex-1 {{ request()->routeIs('home') ? '' : 'pt-24' }}">
        @yield('content')
    </main>

    {{-- Minimalist Architectural Footer --}}
    <footer class="border-t border-[#e3e8f0] bg-[#f8fafc]">
        <div class="max-w-7xl mx-auto px-6 md:px-12 py-16 md:py-20 grid grid-cols-1 md:grid-cols-12 gap-12">
            <div class="md:col-span-5 space-y-5">
                <div class="flex items-center gap-3.5">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo ITIG Don Bosco" class="h-9 w-9 object-contain" width="36" height="36">
                    <div>
                        <p class="font-display font-bold text-[#134e6f] text-sm tracking-[-0.01em]">
                            {{ $site->get('school_name', 'Institut Technique Industriel de Goma') }}
                        </p>
                        <p class="text-xs text-[#475569] mt-0.5">
                            {{ $site->get('school_tutelle', 'Don Bosco • Vice-Province ACE Saint Joseph') }}
                        </p>
                    </div>
                </div>
                <p class="text-sm text-[#475569] leading-[1.65] max-w-[42ch]">
                    {{ $site->get('school_motto', 'Intègre • Travailleur • Instruit • Généreux') }}
                </p>
            </div>

            <div class="md:col-span-3 space-y-4">
                <p class="text-xs uppercase tracking-[0.14em] text-[#475569] font-medium">Navigation</p>
                <ul class="space-y-2.5 text-sm text-[#1e293b]">
                    <li><a href="{{ route('school') }}" class="hover:text-[#134e6f] transition-colors inline-block py-0.5">L'École &amp; l'Esprit Salésien</a></li>
                    <li><a href="{{ route('programs.index') }}" class="hover:text-[#134e6f] transition-colors inline-block py-0.5">Filières &amp; Ateliers</a></li>
                    <li><a href="{{ route('posts.index') }}" class="hover:text-[#134e6f] transition-colors inline-block py-0.5">Réel &amp; Actualités</a></li>
                    @if($site->bool('admissions_open', true))
                        <li><a href="{{ route('admissions.create') }}" class="hover:text-[#134e6f] transition-colors inline-block py-0.5">Admissions</a></li>
                    @endif
                    <li><a href="{{ route('contact.create') }}" class="hover:text-[#134e6f] transition-colors inline-block py-0.5">Contact</a></li>
                </ul>
            </div>

            <div class="md:col-span-4 space-y-4">
                <p class="text-xs uppercase tracking-[0.14em] text-[#475569] font-medium">Localisation</p>
                <ul class="space-y-2.5 text-sm text-[#475569]">
                    @if($site->filled('contact_address'))
                        <li class="flex items-start gap-2.5">
                            <x-icon name="map-pin" class="w-4 h-4 text-[#134e6f] shrink-0 mt-0.5" />
                            <span>{{ $site->get('contact_address') }}</span>
                        </li>
                    @endif
                    @if($site->filled('contact_phone'))
                        <li class="flex items-center gap-2.5">
                            <x-icon name="phone" class="w-4 h-4 text-[#134e6f] shrink-0" />
                            <a href="tel:{{ preg_replace('/\s+/', '', $site->get('contact_phone')) }}" class="text-[#1e293b] hover:text-[#134e6f]">{{ $site->get('contact_phone') }}</a>
                        </li>
                    @endif
                    @if($site->filled('contact_email'))
                        <li class="flex items-center gap-2.5">
                            <x-icon name="mail" class="w-4 h-4 text-[#134e6f] shrink-0" />
                            <a href="mailto:{{ $site->get('contact_email') }}" class="text-[#1e293b] hover:text-[#134e6f]">{{ $site->get('contact_email') }}</a>
                        </li>
                    @endif
                    @if($site->filled('contact_hours'))
                        <li class="flex items-center gap-2.5">
                            <x-icon name="clock" class="w-4 h-4 text-[#134e6f] shrink-0" />
                            <span>{{ $site->get('contact_hours') }}</span>
                        </li>
                    @endif
                    @if(!$site->filled('contact_address') && !$site->filled('contact_phone') && !$site->filled('contact_email'))
                        <li>Commune de Karisimbi, Goma, Nord-Kivu, RDC.</li>
                    @endif
                </ul>
            </div>
        </div>

        <div class="border-t border-[#e3e8f0]">
            <div class="max-w-7xl mx-auto px-6 md:px-12 py-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-xs text-[#475569]">
                <p>&copy; {{ date('Y') }} {{ $site->get('school_name', 'Institut Technique Industriel de Goma') }}.</p>
                <div class="flex items-center gap-6">
                    <a href="{{ route('legal') }}" class="hover:text-[#134e6f] transition-colors py-1">Mentions légales</a>
                    <a href="{{ route('privacy') }}" class="hover:text-[#134e6f] transition-colors py-1">Confidentialité</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
