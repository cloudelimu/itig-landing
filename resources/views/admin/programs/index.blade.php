@extends('layouts.admin')

@section('title', 'Filières')

@section('header_actions')
    <a href="{{ route('admin.programs.create') }}" class="bg-[#134e6f] hover:bg-[#0e3b54] text-white text-xs font-medium px-4 py-2 rounded-full">
        + Nouvelle filière
    </a>
@endsection

@section('content')
    <div class="border border-[#e3e8f0] bg-white overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-[#e3e8f0] text-xs uppercase tracking-wider text-[#475569] bg-[#f8fafc]">
                <tr>
                    <th class="px-5 py-3.5">Ordre</th>
                    <th class="px-5 py-3.5">Filière</th>
                    <th class="px-5 py-3.5">Statut</th>
                    <th class="px-5 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e8f0]">
                @foreach($programs as $program)
                    <tr>
                        <td class="px-5 py-4 text-[#475569] tabular-nums">{{ $program->code ?: $program->sort_order }}</td>
                        <td class="px-5 py-4 font-medium text-[#111827]">{{ $program->name }}</td>
                        <td class="px-5 py-4">
                            @if($program->status === 'active')
                                <span class="text-xs px-2.5 py-0.5 rounded-full border border-[#134e6f]/30 text-[#134e6f]">Active</span>
                            @elseif($program->status === 'upcoming')
                                <span class="text-xs px-2.5 py-0.5 rounded-full border border-[#2e7d32]/30 text-[#2e7d32]">Prochainement</span>
                            @else
                                <span class="text-xs px-2.5 py-0.5 rounded-full border border-[#e3e8f0] text-[#475569]">Brouillon</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right space-x-3">
                            <a href="{{ route('admin.programs.edit', $program) }}" class="text-xs font-medium text-[#134e6f] hover:underline">Modifier</a>
                            <form action="{{ route('admin.programs.destroy', $program) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cette filière ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-700 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
