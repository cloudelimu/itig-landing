@extends('layouts.admin')

@section('title', 'Slides Hero (Accueil plein écran)')

@section('header_actions')
    <a href="{{ route('admin.hero-slides.create') }}" class="bg-[#134e6f] hover:bg-[#0e3b54] text-white text-xs font-medium px-4 py-2 rounded-full">
        + Nouveau slide
    </a>
@endsection

@section('content')
    <div class="border border-[#e3e8f0] bg-white overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-[#e3e8f0] text-xs uppercase tracking-wider text-[#475569] bg-[#f8fafc]">
                <tr>
                    <th class="px-5 py-3.5">Ordre</th>
                    <th class="px-5 py-3.5">Aperçu</th>
                    <th class="px-5 py-3.5">Titre</th>
                    <th class="px-5 py-3.5">Statut</th>
                    <th class="px-5 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e8f0]">
                @forelse($slides as $slide)
                    <tr>
                        <td class="px-5 py-4 text-[#475569] tabular-nums">{{ $slide->sort_order }}</td>
                        <td class="px-5 py-4">
                            @if($slide->image_path)
                                <img src="{{ asset('storage/' . $slide->image_path) }}" alt="{{ $slide->image_alt ?: $slide->title }}" class="h-12 w-20 object-cover border border-[#e3e8f0]">
                            @else
                                <span class="text-xs text-[#475569]">Sans image</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <p class="font-medium text-[#111827]">{{ $slide->title }}</p>
                            @if($slide->eyebrow)
                                <p class="text-xs text-[#475569]">{{ $slide->eyebrow }}</p>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            @if($slide->is_active)
                                <span class="text-xs px-2.5 py-0.5 rounded-full border border-[#2e7d32]/30 text-[#2e7d32]">Actif</span>
                            @else
                                <span class="text-xs px-2.5 py-0.5 rounded-full border border-[#e3e8f0] text-[#475569]">Masqué</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right space-x-3">
                            <a href="{{ route('admin.hero-slides.edit', $slide) }}" class="text-xs font-medium text-[#134e6f] hover:underline">Modifier</a>
                            <form action="{{ route('admin.hero-slides.destroy', $slide) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce slide ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-700 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-[#475569]">Aucun slide configuré.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
