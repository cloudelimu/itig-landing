@extends('layouts.admin')

@section('title', 'Messages de contact')

@section('content')
    <div class="mb-6 flex flex-wrap items-center gap-2">
        @foreach(['' => 'Tous', 'unread' => 'Non lus', 'read' => 'Lus', 'replied' => 'Répondus', 'archived' => 'Archivés'] as $key => $label)
            <a href="{{ route('admin.messages.index', $key !== '' ? ['status' => $key] : []) }}"
               class="px-3.5 py-1.5 text-xs font-medium rounded-full border {{ $status === $key ? 'bg-[#134e6f] text-white border-[#134e6f]' : 'border-[#e3e8f0] bg-white text-[#475569]' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="border border-[#e3e8f0] bg-white overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-[#e3e8f0] text-xs uppercase tracking-wider text-[#475569] bg-[#f8fafc]">
                <tr>
                    <th class="px-5 py-3.5">Expéditeur</th>
                    <th class="px-5 py-3.5">Objet</th>
                    <th class="px-5 py-3.5">Statut</th>
                    <th class="px-5 py-3.5">Date</th>
                    <th class="px-5 py-3.5 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#e3e8f0]">
                @forelse($messages as $msg)
                    <tr>
                        <td class="px-5 py-4">
                            <p class="font-medium text-[#111827]">{{ $msg->full_name }}</p>
                            <p class="text-xs text-[#475569]">{{ $msg->email }}</p>
                        </td>
                        <td class="px-5 py-4 text-[#1e293b]">{{ $msg->subject }}</td>
                        <td class="px-5 py-4">
                            <span class="text-xs px-2.5 py-0.5 rounded-full border {{ $msg->status === 'unread' ? 'border-[#2e7d32]/40 text-[#2e7d32]' : 'border-[#e3e8f0] text-[#475569]' }}">
                                {{ $msg->status }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-xs text-[#475569]">{{ $msg->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-5 py-4 text-right">
                            <a href="{{ route('admin.messages.show', $msg) }}" class="text-xs font-medium text-[#134e6f] hover:underline">Lire</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-[#475569]">Aucun message.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $messages->links() }}</div>
@endsection
