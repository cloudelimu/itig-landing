@extends('layouts.admin')

@section('title', 'Paramètres & SEO')

@section('content')
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

        @php
            $groupLabels = [
                'general' => 'Identité de l\'établissement',
                'hero' => 'Page d\'accueil (Acte I & Photo d\'atelier)',
                'admissions' => 'Admissions & Orientation',
                'contact' => 'Coordonnées officielles à Goma',
                'seo' => 'Référencement (SEO)',
                'legal' => 'Pages légales',
            ];
        @endphp

        @foreach($groupLabels as $groupKey => $groupTitle)
            @if(isset($groups[$groupKey]))
                <section class="border border-[#e3e8f0] bg-white p-6 sm:p-8 space-y-5">
                    <h2 class="font-display font-bold text-base text-[#134e6f] border-b border-[#e3e8f0] pb-3">
                        {{ $groupTitle }}
                    </h2>

                    <div class="space-y-5">
                        @foreach($groups[$groupKey] as $setting)
                            @if($setting->type === 'boolean')
                                <label class="flex items-center gap-3 text-sm font-medium text-[#111827]">
                                    <input type="checkbox" name="settings[{{ $setting->key }}]" value="1"
                                           @checked(filter_var($setting->value, FILTER_VALIDATE_BOOLEAN))
                                           class="border-[#e3e8f0]">
                                    <span>{{ $setting->label ?? $setting->key }}</span>
                                </label>
                            @elseif($setting->type === 'image')
                                <div class="space-y-3">
                                    <label class="block text-sm font-medium text-[#111827]">{{ $setting->label ?? $setting->key }}</label>
                                    @if($setting->value)
                                        <div class="flex items-start gap-4">
                                            <img src="{{ asset('storage/' . $setting->value) }}" alt="Aperçu" class="h-28 w-44 object-cover border border-[#e3e8f0]">
                                            <label class="inline-flex items-center gap-2 text-xs text-red-700">
                                                <input type="checkbox" name="remove_{{ $setting->key }}" value="1">
                                                <span>Supprimer cette photo</span>
                                            </label>
                                        </div>
                                    @endif
                                    <input type="file" name="hero_image_file" accept="image/*" class="block text-xs text-[#475569]">
                                </div>
                            @elseif($setting->type === 'textarea')
                                <div>
                                    <label for="setting_{{ $setting->key }}" class="block text-sm font-medium text-[#111827] mb-1.5">
                                        {{ $setting->label ?? $setting->key }}
                                    </label>
                                    <textarea name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}" rows="3"
                                              class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm focus:border-[#134e6f] focus:bg-white focus:outline-none">{{ $setting->value }}</textarea>
                                </div>
                            @else
                                <div>
                                    <label for="setting_{{ $setting->key }}" class="block text-sm font-medium text-[#111827] mb-1.5">
                                        {{ $setting->label ?? $setting->key }}
                                    </label>
                                    <input type="text" name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}" value="{{ $setting->value }}"
                                           class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm focus:border-[#134e6f] focus:bg-white focus:outline-none">
                                </div>
                            @endif
                        @endforeach
                    </div>
                </section>
            @endif
        @endforeach

        <div>
            <button type="submit" class="bg-[#134e6f] hover:bg-[#0e3b54] text-white text-sm font-medium px-7 py-3 rounded-full transition-colors">
                Enregistrer tous les paramètres
            </button>
        </div>
    </form>
@endsection
