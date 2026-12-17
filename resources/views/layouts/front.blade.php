<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $rawTitle = trim($__env->yieldContent('title')) ?: $site->get('seo_default_title', 'ITIG Don Bosco Goma — Institut Technique Industriel de Goma');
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

    {{-- Full-width Architectural Header on #f8fafc with 1px solid #e3e8f0 + 2px reading progress hairline --}}
    <header class="sticky top-0 z-40 bg-[#f8fafc]/95 backdrop-blur-md border-b border-[#e3e8f0] relative">
        <div id="scroll-progress-bar" class="scroll-progress-bar absolute bottom-0 left-0 right-0 h-[2px] bg-[#134e6f] pointer-events-none" aria-hidden="true"></div>
        <div class="max-w-7xl mx-auto px-6 md:px-12 h-20 flex items-center justify-between gap-6">
            <a href="{{ route('home') }}" class="flex items-center gap-3.5 shrink-0 min-h-[44px]">
                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="Logo {{ $site->get('school_short_name', 'ITIG GOMA') }}"
                    class="h-10 w-10 object-contain"
                    width="40"
                    height="40"
                >
                <div class="flex flex-col leading-none">
                    <span class="font-display font-bold tracking-[-0.02em] text-[#134e6f] text-base sm:text-lg">
                        {{ $site->get('school_short_name', 'ITIG GOMA') }}
                    </span>
                    <span class="text-[11px] uppercase tracking-[0.14em] text-[#475569] mt-1">
                        Don Bosco • 1981
                    </span>
                </div>
            </a>

            <nav aria-label="Navigation principale" class="hidden md:flex items-center gap-10 text-sm font-medium text-[#1e293b]">
                <a href="{{ route('school') }}"
                   data-active="{{ request()->routeIs('school') ? 'true' : 'false' }}"
                   class="nav-link-line py-2 {{ request()->routeIs('school') ? 'text-[#134e6f]' : 'hover:text-[#134e6f]' }} transition-colors duration-200">
                    École
                </a>
                <a href="{{ route('programs.index') }}"
                   data-active="{{ request()->routeIs('programs.*') ? 'true' : 'false' }}"
                   class="nav-link-line py-2 {{ request()->routeIs('programs.*') ? 'text-[#134e6f]' : 'hover:text-[#134e6f]' }} transition-colors duration-200">
                    Filières
                </a>
                <a href="{{ route('posts.index') }}"
                   data-active="{{ request()->routeIs('posts.*') ? 'true' : 'false' }}"
                   class="nav-link-line py-2 {{ request()->routeIs('posts.*') ? 'text-[#134e6f]' : 'hover:text-[#134e6f]' }} transition-colors duration-200">
                    Réel &amp; Actus
                </a>
                <a href="{{ route('contact.create') }}"
                   data-active="{{ request()->routeIs('contact.*') ? 'true' : 'false' }}"
                   class="nav-link-line py-2 {{ request()->routeIs('contact.*') ? 'text-[#134e6f]' : 'hover:text-[#134e6f]' }} transition-colors duration-200">
                    Contact
                </a>
            </nav>

            <div class="flex items-center gap-3">
                @if($site->bool('admissions_open', true))
                    <a href="{{ route('admissions.create') }}"
                       class="hidden sm:inline-flex items-center gap-2.5 bg-[#134e6f] hover:bg-[#0e3b54] text-white text-sm font-medium px-5 min-h-[44px] transition-colors duration-200 active:scale-[0.985]">
                        <span>{{ $site->get('admissions_cta_label', 'Admissions') }}</span>
                        <x-icon name="arrow-up-right" class="w-4 h-4 opacity-85" />
                    </a>
                @endif

                <button
                    type="button"
                    id="mobile-menu-toggle"
                    aria-expanded="false"
                    aria-controls="mobile-nav-drawer"
                    aria-label="Ouvrir le menu"
                    class="ham-btn md:hidden inline-flex flex-col items-center justify-center gap-[5px] w-11 h-11 border border-[#e3e8f0] text-[#134e6f] hover:border-[#134e6f] transition-colors"
                >
                    <span class="ham-line ham-top block w-4 h-[1.5px] bg-current"></span>
                    <span class="ham-line ham-bottom block w-4 h-[1.5px] bg-current"></span>
                </button>
            </div>
        </div>

        {{-- Sober Mobile Drawer on #f8fafc --}}
        <div id="mobile-nav-drawer" data-open="false" aria-hidden="true" class="mobile-drawer md:hidden border-t border-[#e3e8f0] bg-[#f8fafc]">
            <div class="mobile-drawer-inner">
                <nav aria-label="Navigation mobile" class="max-w-7xl mx-auto px-6 py-6 flex flex-col divide-y divide-[#e3e8f0] text-base font-medium text-[#1e293b]">
                    <a href="{{ route('school') }}" class="py-3.5 min-h-[44px] flex items-center justify-between {{ request()->routeIs('school') ? 'text-[#134e6f]' : '' }}">
                        <span>École</span>
                        <x-icon name="chevron-right" class="w-4 h-4 text-[#475569]" />
                    </a>
                    <a href="{{ route('programs.index') }}" class="py-3.5 min-h-[44px] flex items-center justify-between {{ request()->routeIs('programs.*') ? 'text-[#134e6f]' : '' }}">
                        <span>Filières</span>
                        <x-icon name="chevron-right" class="w-4 h-4 text-[#475569]" />
                    </a>
                    <a href="{{ route('posts.index') }}" class="py-3.5 min-h-[44px] flex items-center justify-between {{ request()->routeIs('posts.*') ? 'text-[#134e6f]' : '' }}">
                        <span>Réel &amp; Actus</span>
                        <x-icon name="chevron-right" class="w-4 h-4 text-[#475569]" />
                    </a>
                    <a href="{{ route('contact.create') }}" class="py-3.5 min-h-[44px] flex items-center justify-between {{ request()->routeIs('contact.*') ? 'text-[#134e6f]' : '' }}">
                        <span>Contact</span>
                        <x-icon name="chevron-right" class="w-4 h-4 text-[#475569]" />
                    </a>
                    @if($site->bool('admissions_open', true))
                        <div class="pt-5 border-t border-[#e3e8f0]">
                            <a href="{{ route('admissions.create') }}" class="inline-flex w-full items-center justify-center gap-2 bg-[#134e6f] text-white px-5 min-h-[46px] text-sm font-medium active:scale-[0.985]">
                                <span>{{ $site->get('admissions_cta_label', 'Admissions') }}</span>
                                <x-icon name="arrow-up-right" class="w-4 h-4" />
                            </a>
                        </div>
                    @endif
                </nav>
            </div>
        </div>
    </header>

    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    {{-- Minimalist Architectural Footer --}}
    <footer class="border-t border-[#e3e8f0] bg-[#f8fafc]">
        <div class="max-w-7xl mx-auto px-6 md:px-12 py-16 md:py-20 grid grid-cols-1 md:grid-cols-12 gap-12">
            <div class="md:col-span-5 space-y-5">
                <div class="flex items-center gap-3.5">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo ITIG" class="h-9 w-9 object-contain" width="36" height="36">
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
                <p class="text-xs uppercase tracking-[0.14em] text-[#475569] font-medium">Goma • Nord-Kivu</p>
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
                        <li>Institut Technique Industriel de Goma — Depuis 1981.</li>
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
