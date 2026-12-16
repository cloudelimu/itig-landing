@extends('layouts.front')

@section('title', 'Admissions & Pré-inscription — ITIG Don Bosco Goma')
@section('description', 'Informations d\'admission et formulaire de pré-inscription ou d\'orientation à l\'Institut Technique Industriel de Goma (ITIG Don Bosco).')

@section('content')
    <section class="max-w-7xl mx-auto px-6 md:px-12 pt-14 md:pt-24 pb-14 border-b border-[#e3e8f0]">
        <span class="inline-flex items-center gap-2 rounded-full bg-[#2e7d32]/10 text-[#2e7d32] px-3.5 py-1 text-[10px] uppercase tracking-[0.2em] font-medium">
            Secrétariat des admissions
        </span>
        <h1 class="mt-6 type-hero font-bold text-[#134e6f]">
            Admissions &amp; Pré-inscription
        </h1>
        <p class="mt-6 text-base sm:text-lg leading-[1.65] text-[#1e293b] max-w-[62ch]">
            Déposez une demande d'orientation ou de pré-inscription auprès de l'ITIG Don Bosco à Goma.
        </p>
    </section>

    <section class="max-w-7xl mx-auto px-6 md:px-12 py-16 md:py-24 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16">
        <div class="lg:col-span-5 space-y-8">
            @if($site->filled('admissions_status_note'))
                <div class="rounded-[1.5rem] border border-[#e3e8f0] bg-white p-8 space-y-3">
                    <h2 class="font-display font-semibold text-base text-[#134e6f]">Consignes &amp; Période</h2>
                    <div class="text-sm text-[#475569] leading-[1.65] whitespace-pre-line">{{ $site->get('admissions_status_note') }}</div>
                </div>
            @endif

            @if($site->filled('admissions_required_docs'))
                <div class="rounded-[1.5rem] border border-[#e3e8f0] bg-white p-8 space-y-4">
                    <h2 class="font-display font-semibold text-base text-[#134e6f]">Pièces à fournir</h2>
                    <ul class="space-y-3 text-sm text-[#475569]">
                        @foreach(preg_split('/\r\n|\r|\n/', trim($site->get('admissions_required_docs'))) as $doc)
                            @if(trim($doc) !== '')
                                <li class="flex items-start gap-2.5">
                                    <x-icon name="check" class="w-4 h-4 text-[#2e7d32] shrink-0 mt-0.5" />
                                    <span>{{ trim($doc) }}</span>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(!$site->filled('admissions_status_note') && !$site->filled('admissions_required_docs'))
                <div class="rounded-[1.5rem] bg-[#134e6f] text-white p-8 space-y-3">
                    <span class="inline-flex items-center rounded-full bg-white/10 px-3 py-1 text-[10px] uppercase tracking-[0.2em] text-white/90 font-medium">Orientation</span>
                    <h2 class="font-display font-semibold text-xl">Secrétariat ITIG Don Bosco</h2>
                    <p class="text-sm text-white/80 leading-[1.65]">
                        Complétez le formulaire ci-contre avec des coordonnées exactes afin que le secrétariat de l'ITIG puisse vous répondre et vous indiquer la suite de la procédure.
                    </p>
                </div>
            @endif
        </div>

        <div class="lg:col-span-7 rounded-[1.5rem] border border-[#e3e8f0] bg-white p-7 sm:p-10">
            @if(session('success'))
                <div class="mb-8 rounded-xl border border-[#2e7d32]/30 bg-[#2e7d32]/5 p-4 flex items-start gap-3 text-sm text-[#2e7d32] font-medium">
                    <x-icon name="check" class="w-4 h-4 shrink-0 mt-0.5" />
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->has('form'))
                <div class="mb-6 rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-700">
                    {{ $errors->first('form') }}
                </div>
            @endif

            <form action="{{ route('admissions.store') }}" method="POST" class="space-y-6">
                @csrf
                <div class="hidden" aria-hidden="true">
                    <label for="website_url">Ne pas remplir</label>
                    <input type="text" name="website_url" id="website_url" tabindex="-1" autocomplete="off">
                </div>

                @php
                    $selectedSlug = request('filiere');
                @endphp

                <div>
                    <label for="program_id" class="block text-sm font-medium text-[#111827] mb-2">Filière souhaitée</label>
                    <select name="program_id" id="program_id" class="w-full min-h-[46px] rounded-xl border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm text-[#111827] focus:border-[#134e6f] focus:bg-white focus:outline-none">
                        <option value="">— Orientation générale / À préciser —</option>
                        @foreach($programs as $program)
                            <option value="{{ $program->id }}" @selected(old('program_id') == $program->id || $selectedSlug === $program->slug)>
                                {{ $program->name }} {{ $program->isUpcoming() ? '(Ouverture prochaine)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="full_name" class="block text-sm font-medium text-[#111827] mb-2">Nom complet du candidat *</label>
                        <input type="text" name="full_name" id="full_name" value="{{ old('full_name') }}" required
                               class="w-full min-h-[46px] rounded-xl border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm text-[#111827] focus:border-[#134e6f] focus:bg-white focus:outline-none">
                        @error('full_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-[#111827] mb-2">Téléphone *</label>
                        <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" required
                               class="w-full min-h-[46px] rounded-xl border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm text-[#111827] focus:border-[#134e6f] focus:bg-white focus:outline-none">
                        @error('phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <label for="gender" class="block text-sm font-medium text-[#111827] mb-2">Sexe</label>
                        <select name="gender" id="gender" class="w-full min-h-[46px] rounded-xl border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm text-[#111827] focus:border-[#134e6f] focus:bg-white focus:outline-none">
                            <option value="">—</option>
                            <option value="M" @selected(old('gender') === 'M')>Masculin</option>
                            <option value="F" @selected(old('gender') === 'F')>Féminin</option>
                        </select>
                    </div>

                    <div>
                        <label for="birth_date" class="block text-sm font-medium text-[#111827] mb-2">Date de naissance</label>
                        <input type="date" name="birth_date" id="birth_date" value="{{ old('birth_date') }}"
                               class="w-full min-h-[46px] rounded-xl border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm text-[#111827] focus:border-[#134e6f] focus:bg-white focus:outline-none">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-[#111827] mb-2">E-mail</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                               class="w-full min-h-[46px] rounded-xl border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm text-[#111827] focus:border-[#134e6f] focus:bg-white focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="parent_name" class="block text-sm font-medium text-[#111827] mb-2">Nom du parent / tuteur</label>
                        <input type="text" name="parent_name" id="parent_name" value="{{ old('parent_name') }}"
                               class="w-full min-h-[46px] rounded-xl border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm text-[#111827] focus:border-[#134e6f] focus:bg-white focus:outline-none">
                    </div>

                    <div>
                        <label for="parent_phone" class="block text-sm font-medium text-[#111827] mb-2">Téléphone du parent / tuteur</label>
                        <input type="tel" name="parent_phone" id="parent_phone" value="{{ old('parent_phone') }}"
                               class="w-full min-h-[46px] rounded-xl border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm text-[#111827] focus:border-[#134e6f] focus:bg-white focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="previous_school" class="block text-sm font-medium text-[#111827] mb-2">École de provenance</label>
                        <input type="text" name="previous_school" id="previous_school" value="{{ old('previous_school') }}"
                               class="w-full min-h-[46px] rounded-xl border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm text-[#111827] focus:border-[#134e6f] focus:bg-white focus:outline-none">
                    </div>

                    <div>
                        <label for="current_level" class="block text-sm font-medium text-[#111827] mb-2">Classe / Niveau actuel</label>
                        <input type="text" name="current_level" id="current_level" value="{{ old('current_level') }}"
                               class="w-full min-h-[46px] rounded-xl border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm text-[#111827] focus:border-[#134e6f] focus:bg-white focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="message" class="block text-sm font-medium text-[#111827] mb-2">Précisions complémentaires</label>
                    <textarea name="message" id="message" rows="4"
                              class="w-full rounded-xl border border-[#e3e8f0] bg-[#f8fafc] px-4 py-3 text-sm text-[#111827] focus:border-[#134e6f] focus:bg-white focus:outline-none">{{ old('message') }}</textarea>
                </div>

                <x-button-cta type="submit" variant="primary" icon="arrow-up-right">
                    Envoyer la demande
                </x-button-cta>
            </form>
        </div>
    </section>
@endsection
