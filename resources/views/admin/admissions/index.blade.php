@extends('layouts.admin')

@section('title', 'Demandes d\'admission')

@section('content')
    <div class="mb-6 flex flex-wrap items-center gap-2">
        @foreach(['' => 'Toutes', 'pending' => 'En attente', 'reviewed' => 'Examinées', 'accepted' => 'Retenues', 'archived' => 'Archivées'] as $key => $label)
            <a href="{{ route('admin.admissions.index', $key !== '' ? ['status' => $key] : []) }}"
               class="px-3.5 py-1.5 text-xs font-medium rounded-full border {{ $status === $key ? 'bg-[#134e6f] text-white border-[#134e6f]' : 'border-[#e3e8f0] bg-white text-[#475569]' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="border border-[#e3e8f0] bg-white overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-[#e3e8f0] text-xs uppercase tracking-wider text-[#475569] bg-[#f8fafc]">
                <tr>
                    <th class="px-5 py-3.5">Candidat</th>
                    <th class="px-5 py-3.5">Filière</th>
                    <th class="px-5 py-3.5">Téléphone</th>
                    <th class="px-5 py-3.5">Statut</th>
                    <th class="px-5 py-3.5">Date</th>
                    <th class="px-5 py-3.5 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e8f0]">
                @forelse($admissions as $admission)
                    <tr>
                        <td class="px-5 py-4 font-medium text-[#111827]">{{ $admission->full_name }}</td>
                        <td class="px-5 py-4 text-xs text-[#475569]">{{ $admission->program?->name ?? 'Orientation générale' }}</td>
                        <td class="px-5 py-4 text-xs text-[#1e293b]">{{ $admission->phone }}</td>
                        <td class="px-5 py-4">
                            <span class="text-xs px-2.5 py-0.5 rounded-full border border-[#e3e8f0] text-[#475569]">{{ $admission->status }}</span>
                        </td>
                        <td class="px-5 py-4 text-xs text-[#475569]">{{ $admission->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-5 py-4 text-right">
                            <a href="{{ route('admin.admissions.show', $admission) }}" class="text-xs font-medium text-[#134e6f] hover:underline">Consulter</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-[#475569]">Aucune demande d'admission.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $admissions->links() }}</div>
@endsection
