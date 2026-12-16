@extends('layouts.admin')

@section('title', 'Actualités & Réalisations')

@section('header_actions')
    <a href="{{ route('admin.posts.create') }}" class="bg-[#134e6f] hover:bg-[#0e3b54] text-white text-xs font-medium px-4 py-2 rounded-full">
        + Nouvelle publication
    </a>
@endsection

@section('content')
    <div class="border border-[#e3e8f0] bg-white overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-[#e3e8f0] text-xs uppercase tracking-wider text-[#475569] bg-[#f8fafc]">
                <tr>
                    <th class="px-5 py-3.5">Titre</th>
                    <th class="px-5 py-3.5">Type</th>
                    <th class="px-5 py-3.5">Statut</th>
                    <th class="px-5 py-3.5">Date</th>
                    <th class="px-5 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e8f0]">
                @forelse($posts as $post)
                    <tr>
                        <td class="px-5 py-4 font-medium text-[#111827]">{{ $post->title }}</td>
                        <td class="px-5 py-4 text-xs text-[#475569]">{{ $post->type }}</td>
                        <td class="px-5 py-4">
                            @if($post->is_published)
                                <span class="text-xs px-2.5 py-0.5 rounded-full border border-[#2e7d32]/30 text-[#2e7d32]">Publié</span>
                            @else
                                <span class="text-xs px-2.5 py-0.5 rounded-full border border-[#e3e8f0] text-[#475569]">Brouillon</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-xs text-[#475569]">{{ $post->published_at?->format('d/m/Y') }}</td>
                        <td class="px-5 py-4 text-right space-x-3">
                            <a href="{{ route('admin.posts.edit', $post) }}" class="text-xs font-medium text-[#134e6f] hover:underline">Modifier</a>
                            <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cette publication ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-700 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-[#475569]">Aucune publication enregistrée.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $posts->links() }}</div>
@endsection
