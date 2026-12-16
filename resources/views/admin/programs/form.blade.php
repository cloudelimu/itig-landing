@extends('layouts.admin')

@section('title', $program->exists ? 'Modifier : ' . $program->name : 'Nouvelle filière')

@section('content')
    <form action="{{ $program->exists ? route('admin.programs.update', $program) : route('admin.programs.store') }}"
          method="POST" enctype="multipart/form-data" class="border border-[#e3e8f0] bg-white p-6 sm:p-8 space-y-6">
        @csrf
        @if($program->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div class="sm:col-span-2">
                <label for="name" class="block text-sm font-medium mb-1.5">Intitulé de la filière *</label>
                <input type="text" name="name" id="name" value="{{ old('name', $program->name) }}" required
                       class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">
            </div>
            <div>
                <label for="status" class="block text-sm font-medium mb-1.5">Statut *</label>
                <select name="status" id="status" class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">
                    <option value="active" @selected(old('status', $program->status) === 'active')>Active (visible)</option>
                    <option value="upcoming" @selected(old('status', $program->status) === 'upcoming')>Prochainement (à venir)</option>
                    <option value="draft" @selected(old('status', $program->status) === 'draft')>Brouillon (masquée)</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div>
                <label for="slug" class="block text-sm font-medium mb-1.5">Slug URL</label>
                <input type="text" name="slug" id="slug" value="{{ old('slug', $program->slug) }}"
                       class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">
            </div>
            <div>
                <label for="code" class="block text-sm font-medium mb-1.5">Numéro / Code (ex: 01)</label>
                <input type="text" name="code" id="code" value="{{ old('code', $program->code) }}"
                       class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">
            </div>
            <div>
                <label for="sort_order" class="block text-sm font-medium mb-1.5">Ordre d'affichage</label>
                <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $program->sort_order) }}"
                       class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">
            </div>
        </div>

        <div>
            <label for="summary" class="block text-sm font-medium mb-1.5">Résumé court</label>
            <textarea name="summary" id="summary" rows="2" class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">{{ old('summary', $program->summary) }}</textarea>
        </div>

        <div>
            <label for="description" class="block text-sm font-medium mb-1.5">Présentation détaillée</label>
            <textarea name="description" id="description" rows="4" class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">{{ old('description', $program->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="objectives" class="block text-sm font-medium mb-1.5">Objectifs de formation</label>
                <textarea name="objectives" id="objectives" rows="4" class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">{{ old('objectives', $program->objectives) }}</textarea>
            </div>
            <div>
                <label for="workshop_equipment" class="block text-sm font-medium mb-1.5">Travaux d'atelier &amp; Équipements</label>
                <textarea name="workshop_equipment" id="workshop_equipment" rows="4" class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">{{ old('workshop_equipment', $program->workshop_equipment) }}</textarea>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="admission_requirements" class="block text-sm font-medium mb-1.5">Conditions d'accès</label>
                <textarea name="admission_requirements" id="admission_requirements" rows="3" class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">{{ old('admission_requirements', $program->admission_requirements) }}</textarea>
            </div>
            <div>
                <label for="career_prospects" class="block text-sm font-medium mb-1.5">Débouchés</label>
                <textarea name="career_prospects" id="career_prospects" rows="3" class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">{{ old('career_prospects', $program->career_prospects) }}</textarea>
            </div>
        </div>

        <div class="space-y-2 border-t border-[#e3e8f0] pt-5">
            <label class="block text-sm font-medium">Photographie authentique de la filière</label>
            @if($program->image_path)
                <div class="flex items-center gap-4">
                    <img src="{{ asset('storage/' . $program->image_path) }}" alt="{{ $program->name }}" class="h-24 w-36 object-cover border border-[#e3e8f0]">
                    <label class="text-xs text-red-700 flex items-center gap-1.5">
                        <input type="checkbox" name="remove_image" value="1">
                        <span>Supprimer la photo</span>
                    </label>
                </div>
            @endif
            <input type="file" name="image_file" accept="image/*" class="block text-xs text-[#475569]">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 border-t border-[#e3e8f0] pt-5">
            <div>
                <label for="seo_title" class="block text-sm font-medium mb-1.5">Titre SEO</label>
                <input type="text" name="seo_title" id="seo_title" value="{{ old('seo_title', $program->seo_title) }}"
                       class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">
            </div>
            <div>
                <label for="seo_description" class="block text-sm font-medium mb-1.5">Meta description SEO</label>
                <input type="text" name="seo_description" id="seo_description" value="{{ old('seo_description', $program->seo_description) }}"
                       class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">
            </div>
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit" class="bg-[#134e6f] hover:bg-[#0e3b54] text-white text-sm font-medium px-7 py-3 rounded-full">
                Enregistrer
            </button>
            <a href="{{ route('admin.programs.index') }}" class="text-sm text-[#475569] hover:text-[#111827]">Annuler</a>
        </div>
    </form>
@endsection
