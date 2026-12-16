@extends('layouts.admin')

@section('title', $message->subject)

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-8 border border-[#e3e8f0] bg-white p-6 sm:p-8 space-y-5">
            <div class="border-b border-[#e3e8f0] pb-4 text-sm text-[#475569] space-y-1">
                <p><strong class="text-[#111827]">De :</strong> {{ $message->full_name }} ({{ $message->email }})</p>
                @if($message->phone)
                    <p><strong class="text-[#111827]">Téléphone :</strong> {{ $message->phone }}</p>
                @endif
                <p><strong class="text-[#111827]">Reçu le :</strong> {{ $message->created_at->format('d/m/Y à H:i') }}</p>
            </div>

            <div class="text-base text-[#1e293b] leading-relaxed whitespace-pre-line">
                {{ $message->message }}
            </div>
        </div>

        <div class="lg:col-span-4 space-y-6">
            <form action="{{ route('admin.messages.update', $message) }}" method="POST" class="border border-[#e3e8f0] bg-white p-6 space-y-4">
                @csrf
                @method('PUT')
                <label for="status" class="block text-sm font-medium">Statut du message</label>
                <select name="status" id="status" class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">
                    <option value="read" @selected($message->status === 'read')>Lu</option>
                    <option value="replied" @selected($message->status === 'replied')>Répondu</option>
                    <option value="archived" @selected($message->status === 'archived')>Archivé</option>
                    <option value="unread" @selected($message->status === 'unread')>Non lu</option>
                </select>
                <button type="submit" class="w-full bg-[#134e6f] text-white text-sm font-medium py-2.5 rounded-full">
                    Enregistrer
                </button>
            </form>

            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Supprimer ce message ?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-xs text-red-700 hover:underline">Supprimer le message</button>
            </form>
        </div>
    </div>
@endsection
