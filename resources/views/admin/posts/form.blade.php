@extends('layouts.admin')

@section('title', $post->exists ? 'Modifier la publication' : 'Nouvelle publication')

@section('content')
    <form action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}"
          method="POST" enctype="multipart/form-data" class="border border-[#e3e8f0] bg-white p-6 sm:p-8 space-y-6">
        @csrf
        @if($post->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div class="sm:col-span-2">
                <label for="title" class="block text-sm font-medium mb-1.5">Titre *</label>
                <input type="text" name="title" id="title" value="{{ old('title', $post->title) }}" required
                       class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">
            </div>
            <div>
                <label for="type" class="block text-sm font-medium mb-1.5">Type *</label>
                <select name="type" id="type" class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">
                    <option value="news" @selected(old('type', $post->type) === 'news')>Actualité</option>
                    <option value="atelier_work" @selected(old('type', $post->type) === 'atelier_work')>Œuvre d'atelier / Réalisation</option>
                    <option value="event" @selected(old('type', $post->type) === 'event')>Événement</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div>
                <label for="program_id" class="block text-sm font-medium mb-1.5">Filière associée</label>
                <select name="program_id" id="program_id" class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">
                    <option value="">— Aucune —</option>
                    @foreach($programs as $program)
                        <option value="{{ $program->id }}" @selected(old('program_id', $post->program_id) == $program->id)>{{ $program->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="category" class="block text-sm font-medium mb-1.5">Catégorie</label>
                <input type="text" name="category" id="category" value="{{ old('category', $post->category) }}"
                       class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">
            </div>
            <div>
                <label for="published_at" class="block text-sm font-medium mb-1.5">Date de publication</label>
                <input type="datetime-local" name="published_at" id="published_at"
                       value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}"
                       class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">
            </div>
        </div>

        <div>
            <label for="context_note" class="block text-sm font-medium mb-1.5">Contexte / Note courte (ex: Atelier Mécanique • Promotion 2026)</label>
            <input type="text" name="context_note" id="context_note" value="{{ old('context_note', $post->context_note) }}"
                   class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">
        </div>

        <div>
            <label for="excerpt" class="block text-sm font-medium mb-1.5">Accroche / Résumé</label>
            <textarea name="excerpt" id="excerpt" rows="2" class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">{{ old('excerpt', $post->excerpt) }}</textarea>
        </div>

        <div>
            <label for="body" class="block text-sm font-medium mb-1.5">Contenu complet</label>
            <textarea name="body" id="body" rows="8" class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">{{ old('body', $post->body) }}</textarea>
        </div>

        <div class="space-y-2 border-t border-[#e3e8f0] pt-5">
            <label class="block text-sm font-medium">Photographie réelle</label>
            @if($post->image_path)
                <div class="flex items-center gap-4">
                    <img src="{{ asset('storage/' . $post->image_path) }}" alt="{{ $post->title }}" class="h-24 w-36 object-cover border border-[#e3e8f0]">
                    <label class="text-xs text-red-700 flex items-center gap-1.5">
                        <input type="checkbox" name="remove_image" value="1">
                        <span>Supprimer la photo</span>
                    </label>
                </div>
            @endif
            <input type="file" name="image_file" accept="image/*" class="block text-xs text-[#475569]">
        </div>

        <div class="flex flex-wrap items-center gap-6 border-t border-[#e3e8f0] pt-5">
            <label class="flex items-center gap-2 text-sm font-medium">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post->is_published))>
                <span>Publier sur le site</span>
            </label>
            <label class="flex items-center gap-2 text-sm font-medium">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $post->is_featured))>
                <span>Mettre en avant</span>
            </label>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 border-t border-[#e3e8f0] pt-5">
            <div>
                <label for="seo_title" class="block text-sm font-medium mb-1.5">Titre SEO</label>
                <input type="text" name="seo_title" id="seo_title" value="{{ old('seo_title', $post->seo_title) }}"
                       class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">
            </div>
            <div>
                <label for="seo_description" class="block text-sm font-medium mb-1.5">Meta description SEO</label>
                <input type="text" name="seo_description" id="seo_description" value="{{ old('seo_description', $post->seo_description) }}"
                       class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">
            </div>
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit" class="bg-[#134e6f] hover:bg-[#0e3b54] text-white text-sm font-medium px-7 py-3 rounded-full">
                Enregistrer
            </button>
            <a href="{{ route('admin.posts.index') }}" class="text-sm text-[#475569] hover:text-[#111827]">Annuler</a>
        </div>
    </form>
@endsection
