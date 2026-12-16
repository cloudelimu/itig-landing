@extends('layouts.admin')

@section('title', 'Médiathèque')

@section('content')
    <div class="border border-[#e3e8f0] bg-white p-6 mb-8">
        <h2 class="font-display font-bold text-base text-[#134e6f] mb-4">Ajouter une photographie authentique</h2>
        <form action="{{ route('admin.media.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-4 gap-4 items-end">
            @csrf
            <div>
                <label class="block text-xs font-medium mb-1">Fichier image *</label>
                <input type="file" name="file" accept="image/*" required class="text-xs text-[#475569] w-full">
            </div>
            <div>
                <label class="block text-xs font-medium mb-1">Titre *</label>
                <input type="text" name="title" required class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium mb-1">Catégorie</label>
                <select name="category" class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-3 py-2 text-sm">
                    <option value="workshop">Atelier</option>
                    <option value="hero">Accueil</option>
                    <option value="program">Filière</option>
                    <option value="news">Actualité</option>
                    <option value="leadership">Direction</option>
                    <option value="general">Général</option>
                </select>
            </div>
            <button type="submit" class="bg-[#134e6f] text-white text-xs font-medium px-5 py-2.5 rounded-full">
                Uploader
            </button>
        </form>
    </div>

    @if($mediaItems->isEmpty())
        <div class="border border-[#e3e8f0] bg-white p-8 text-center text-sm text-[#475569]">
            Aucun média uploadé pour le moment.
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($mediaItems as $item)
                <div class="border border-[#e3e8f0] bg-white p-3 space-y-3">
                    <img src="{{ asset('storage/' . $item->file_path) }}" alt="{{ $item->alt_text ?: $item->title }}" class="w-full aspect-[4/3] object-cover border border-[#e3e8f0]">
                    <div class="space-y-1">
                        <p class="text-sm font-medium text-[#111827] truncate">{{ $item->title }}</p>
                        <p class="text-[11px] text-[#475569]">{{ $item->category }}</p>
                    </div>
                    <form action="{{ route('admin.media.destroy', $item) }}" method="POST" onsubmit="return confirm('Supprimer ce média ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-red-700 hover:underline">Supprimer</button>
                    </form>
                </div>
            @endforeach
        </div>
        <div class="mt-6">{{ $mediaItems->links() }}</div>
    @endif
@endsection
