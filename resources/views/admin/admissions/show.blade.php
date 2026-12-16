@extends('layouts.admin')

@section('title', 'Dossier : ' . $admission->full_name)

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-7 border border-[#e3e8f0] bg-white p-6 sm:p-8 space-y-4 text-sm">
            <h2 class="font-display font-bold text-base text-[#134e6f] border-b border-[#e3e8f0] pb-3">Informations du candidat</h2>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div><dt class="text-xs text-[#475569]">Nom complet</dt><dd class="font-medium">{{ $admission->full_name }}</dd></div>
                <div><dt class="text-xs text-[#475569]">Filière souhaitée</dt><dd class="font-medium">{{ $admission->program?->name ?? 'Orientation générale' }}</dd></div>
                <div><dt class="text-xs text-[#475569]">Téléphone</dt><dd>{{ $admission->phone }}</dd></div>
                <div><dt class="text-xs text-[#475569]">E-mail</dt><dd>{{ $admission->email ?: '—' }}</dd></div>
                <div><dt class="text-xs text-[#475569]">Sexe</dt><dd>{{ $admission->gender ?: '—' }}</dd></div>
                <div><dt class="text-xs text-[#475569]">Date de naissance</dt><dd>{{ $admission->birth_date?->format('d/m/Y') ?: '—' }}</dd></div>
                <div><dt class="text-xs text-[#475569]">Parent / Tuteur</dt><dd>{{ $admission->parent_name ?: '—' }}</dd></div>
                <div><dt class="text-xs text-[#475569]">Tél. Parent / Tuteur</dt><dd>{{ $admission->parent_phone ?: '—' }}</dd></div>
                <div><dt class="text-xs text-[#475569]">École de provenance</dt><dd>{{ $admission->previous_school ?: '—' }}</dd></div>
                <div><dt class="text-xs text-[#475569]">Niveau actuel</dt><dd>{{ $admission->current_level ?: '—' }}</dd></div>
            </dl>

            @if($admission->message)
                <div class="pt-4 border-t border-[#e3e8f0]">
                    <p class="text-xs text-[#475569] mb-1">Message du candidat</p>
                    <p class="whitespace-pre-line text-[#1e293b]">{{ $admission->message }}</p>
                </div>
            @endif
        </div>

        <div class="lg:col-span-5 space-y-6">
            <form action="{{ route('admin.admissions.update', $admission) }}" method="POST" class="border border-[#e3e8f0] bg-white p-6 space-y-5">
                @csrf
                @method('PUT')
                <h2 class="font-display font-bold text-base text-[#134e6f]">Suivi du secrétariat</h2>

                <div>
                    <label for="status" class="block text-sm font-medium mb-1.5">Statut</label>
                    <select name="status" id="status" class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">
                        <option value="pending" @selected($admission->status === 'pending')>En attente</option>
                        <option value="reviewed" @selected($admission->status === 'reviewed')>Examinée</option>
                        <option value="accepted" @selected($admission->status === 'accepted')>Retenue</option>
                        <option value="archived" @selected($admission->status === 'archived')>Archivée</option>
                    </select>
                </div>

                <div>
                    <label for="admin_notes" class="block text-sm font-medium mb-1.5">Notes internes</label>
                    <textarea name="admin_notes" id="admin_notes" rows="4" class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-4 py-2.5 text-sm">{{ $admission->admin_notes }}</textarea>
                </div>

                <button type="submit" class="w-full bg-[#134e6f] hover:bg-[#0e3b54] text-white text-sm font-medium py-3 rounded-full">
                    Mettre à jour
                </button>
            </form>

            <form action="{{ route('admin.admissions.destroy', $admission) }}" method="POST" onsubmit="return confirm('Supprimer définitivement ce dossier ?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-xs text-red-700 hover:underline">Supprimer ce dossier</button>
            </form>
        </div>
    </div>
@endsection
