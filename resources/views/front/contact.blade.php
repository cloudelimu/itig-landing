@extends('layouts.front')

@section('title', 'Contact & Localisation à Goma — ITIG Don Bosco')
@section('description', 'Contacter l\'Institut Technique Industriel de Goma (ITIG Don Bosco) et consulter les informations officielles de localisation.')

@section('content')
    <section class="max-w-7xl mx-auto px-6 md:px-12 pt-16 md:pt-24 pb-14 border-b border-[#e3e8f0]">
        <p class="text-xs uppercase tracking-[0.14em] text-[#475569] font-medium">
            Goma • Nord-Kivu
        </p>
        <h1 class="mt-4 type-hero font-bold text-[#134e6f]">
            Contact &amp; Localisation
        </h1>
        <p class="mt-6 text-base sm:text-lg leading-[1.65] text-[#1e293b] max-w-[62ch]">
            Écrivez directement à l'administration de l'ITIG Don Bosco pour toute question administrative, pédagogique ou technique.
        </p>
    </section>

    <section class="max-w-7xl mx-auto px-6 md:px-12 py-16 md:py-24 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16">
        <div class="lg:col-span-5 space-y-6">
            <div class="border border-[#e3e8f0] bg-white p-8 space-y-6">
                <h2 class="font-display font-semibold text-lg text-[#134e6f]">Coordonnées officielles</h2>

                <dl class="space-y-5 text-sm">
                    @if($site->filled('contact_address'))
                        <div class="flex items-start gap-3">
                            <x-icon name="map-pin" class="w-4 h-4 text-[#134e6f] shrink-0 mt-0.5" />
                            <div>
                                <dt class="text-xs uppercase tracking-[0.12em] text-[#475569]">Adresse</dt>
                                <dd class="mt-1 text-[#111827]">{{ $site->get('contact_address') }}</dd>
                            </div>
                        </div>
                    @endif

                    @if($site->filled('contact_phone'))
                        <div class="flex items-start gap-3">
                            <x-icon name="phone" class="w-4 h-4 text-[#134e6f] shrink-0 mt-0.5" />
                            <div>
                                <dt class="text-xs uppercase tracking-[0.12em] text-[#475569]">Téléphone</dt>
                                <dd class="mt-1 text-[#111827]">
                                    <a href="tel:{{ preg_replace('/\s+/', '', $site->get('contact_phone')) }}" class="hover:text-[#134e6f]">
                                        {{ $site->get('contact_phone') }}
                                    </a>
                                </dd>
                            </div>
                        </div>
                    @endif

                    @if($site->filled('contact_email'))
                        <div class="flex items-start gap-3">
                            <x-icon name="mail" class="w-4 h-4 text-[#134e6f] shrink-0 mt-0.5" />
                            <div>
                                <dt class="text-xs uppercase tracking-[0.12em] text-[#475569]">E-mail</dt>
                                <dd class="mt-1 text-[#111827]">
                                    <a href="mailto:{{ $site->get('contact_email') }}" class="hover:text-[#134e6f]">
                                        {{ $site->get('contact_email') }}
                                    </a>
                                </dd>
                            </div>
                        </div>
                    @endif

                    @if($site->filled('contact_hours'))
                        <div class="flex items-start gap-3">
                            <x-icon name="clock" class="w-4 h-4 text-[#134e6f] shrink-0 mt-0.5" />
                            <div>
                                <dt class="text-xs uppercase tracking-[0.12em] text-[#475569]">Horaires</dt>
                                <dd class="mt-1 text-[#111827]">{{ $site->get('contact_hours') }}</dd>
                            </div>
                        </div>
                    @endif

                    @if($site->filled('contact_location_note'))
                        <div class="pt-4 border-t border-[#e3e8f0]">
                            <dt class="text-xs uppercase tracking-[0.12em] text-[#475569]">Repères à Goma</dt>
                            <dd class="mt-2 text-[#475569] leading-[1.65] whitespace-pre-line">{{ $site->get('contact_location_note') }}</dd>
                        </div>
                    @endif

                    @if(!$site->filled('contact_address') && !$site->filled('contact_phone') && !$site->filled('contact_email') && !$site->filled('contact_hours'))
                        <p class="text-[#475569] leading-[1.65]">
                            Institut Technique Industriel de Goma (ITIG Don Bosco), Goma — Nord-Kivu, République Démocratique du Congo.
                        </p>
                    @endif
                </dl>
            </div>
        </div>

        <div class="lg:col-span-7 border border-[#e3e8f0] bg-white p-7 sm:p-10">
            @if(session('success'))
                <div class="mb-8 border border-[#2e7d32]/30 bg-[#2e7d32]/5 p-4 flex items-start gap-3 text-sm text-[#2e7d32] font-medium">
                    <x-icon name="check" class="w-4 h-4 shrink-0 mt-0.5" />
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->has('form'))
                <div class="mb-6 border border-red-300 bg-red-50 p-4 text-sm text-red-700">
                    {{ $errors->first('form') }}
                </div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                @csrf
                <div class="hidden" aria-hidden="true">
                    <label for="website_url">Ne pas remplir</label>
                    <input type="text" name="website_url" id="website_url" tabindex="-1" autocomplete="off">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="full_name" class="block text-sm font-medium text-[#111827] mb-2">Nom complet *</label>
                        <input type="text" name="full_name" id="full_name" value="{{ old('full_name') }}" required
                               class="w-full min-h-[46px] border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm text-[#111827] focus:border-[#134e6f] focus:bg-white focus:outline-none">
                        @error('full_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-[#111827] mb-2">E-mail *</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required
                               class="w-full min-h-[46px] border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm text-[#111827] focus:border-[#134e6f] focus:bg-white focus:outline-none">
                        @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="phone" class="block text-sm font-medium text-[#111827] mb-2">Téléphone</label>
                        <input type="tel" name="phone" id="phone" value="{{ old('phone') }}"
                               class="w-full min-h-[46px] border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm text-[#111827] focus:border-[#134e6f] focus:bg-white focus:outline-none">
                    </div>

                    <div>
                        <label for="subject" class="block text-sm font-medium text-[#111827] mb-2">Objet *</label>
                        <input type="text" name="subject" id="subject" value="{{ old('subject') }}" required
                               class="w-full min-h-[46px] border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm text-[#111827] focus:border-[#134e6f] focus:bg-white focus:outline-none">
                        @error('subject') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="message" class="block text-sm font-medium text-[#111827] mb-2">Message *</label>
                    <textarea name="message" id="message" rows="5" required
                              class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-3 text-sm text-[#111827] focus:border-[#134e6f] focus:bg-white focus:outline-none">{{ old('message') }}</textarea>
                    @error('message') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2.5 bg-[#134e6f] hover:bg-[#0e3b54] text-white text-sm font-medium px-8 min-h-[48px] transition-colors active:scale-[0.985]">
                    <span>Envoyer le message</span>
                    <x-icon name="arrow-up-right" class="w-4 h-4" />
                </button>
            </form>
        </div>
    </section>
@endsection
