@extends('layouts.admin')

@section('title', $slide->exists ? 'Modifier le slide' : 'Nouveau slide Hero')

@section('content')
    <form action="{{ $slide->exists ? route('admin.hero-slides.update', $slide) : route('admin.hero-slides.store') }}"
          method="POST" enctype="multipart/form-data" class="border border-[#e3e8f0] bg-white p-6 sm:p-8 space-y-6">
        @csrf
        @if($slide->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div class="sm:col-span-2">
                <label for="eyebrow" class="block text-sm font-medium mb-1.5">Surtitre (optionnel)</label>
                <input type="text" name="eyebrow" id="eyebrow" value="{{ old('eyebrow', $slide->eyebrow) }}"
                       class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">
            </div>
            <div>
                <label for="sort_order" class="block text-sm font-medium mb-1.5">Ordre d'affichage</label>
                <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $slide->sort_order) }}"
                       class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">
            </div>
        </div>

        <div>
            <label for="title" class="block text-sm font-medium mb-1.5">Titre principal *</label>
            <input type="text" name="title" id="title" value="{{ old('title', $slide->title) }}" required
                   class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">
        </div>

        <div>
            <label for="subtitle" class="block text-sm font-medium mb-1.5">Texte d'accompagnement</label>
            <textarea name="subtitle" id="subtitle" rows="3" class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">{{ old('subtitle', $slide->subtitle) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="cta_label" class="block text-sm font-medium mb-1.5">Libellé du bouton (optionnel)</label>
                <input type="text" name="cta_label" id="cta_label" value="{{ old('cta_label', $slide->cta_label) }}"
                       class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">
            </div>
            <div>
                <label for="cta_url" class="block text-sm font-medium mb-1.5">Lien du bouton (ex: /filieres)</label>
                <input type="text" name="cta_url" id="cta_url" value="{{ old('cta_url', $slide->cta_url) }}"
                       class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">
            </div>
        </div>

        <div class="space-y-3 border-t border-[#e3e8f0] pt-5">
            <label class="block text-sm font-medium">Photographie plein écran du slide</label>
            @if($slide->image_path)
                <div class="flex items-center gap-4">
                    <img src="{{ asset('storage/' . $slide->image_path) }}" alt="{{ $slide->image_alt ?: $slide->title }}" class="h-24 w-40 object-cover border border-[#e3e8f0]">
                    <label class="text-xs text-red-700 flex items-center gap-1.5">
                        <input type="checkbox" name="remove_image" value="1">
                        <span>Supprimer l'image</span>
                    </label>
                </div>
            @endif
            <input type="file" name="image_file" accept="image/*" class="block text-xs text-[#475569]">
            <input type="text" name="image_alt" placeholder="Texte alternatif descriptif (SEO)" value="{{ old('image_alt', $slide->image_alt) }}"
                   class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2 text-sm">
        </div>

        <label class="flex items-center gap-2 text-sm font-medium">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $slide->is_active))>
            <span>Activer ce slide sur la page d'accueil</span>
        </label>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit" class="bg-[#134e6f] hover:bg-[#0e3b54] text-white text-sm font-medium px-7 py-3 rounded-full">
                Enregistrer
            </button>
            <a href="{{ route('admin.hero-slides.index') }}" class="text-sm text-[#475569] hover:text-[#111827]">Annuler</a>
        </div>
    </form>
@endsection
