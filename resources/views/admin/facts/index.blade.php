@extends('layouts.admin')

@section('title', 'Repères vérifiés & Direction')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        {{-- Repères vérifiés --}}
        <section class="border border-[#e3e8f0] bg-white p-6 space-y-6">
            <h2 class="font-display font-bold text-base text-[#134e6f] border-b border-[#e3e8f0] pb-3">
                Repères chiffrés vérifiés
            </h2>

            <form action="{{ route('admin.facts.figures.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <input type="text" name="value" placeholder="Valeur (ex: 1981)" required class="border border-[#e3e8f0] bg-[#f8fafc] px-3 py-2 text-sm">
                    <input type="text" name="label" placeholder="Libellé (ex: Fondation à Goma)" required class="border border-[#e3e8f0] bg-[#f8fafc] px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <input type="text" name="context" placeholder="Précision (optionnel)" class="col-span-2 border border-[#e3e8f0] bg-[#f8fafc] px-3 py-2 text-sm">
                    <input type="number" name="sort_order" value="0" placeholder="Ordre" class="border border-[#e3e8f0] bg-[#f8fafc] px-3 py-2 text-sm">
                </div>
                <button type="submit" class="bg-[#134e6f] text-white text-xs font-medium px-5 py-2.5 rounded-full">
                    + Ajouter un repère
                </button>
            </form>

            <ul class="divide-y divide-[#e3e8f0] text-sm">
                @foreach($keyFigures as $figure)
                    <li class="py-3 flex items-center justify-between gap-4">
                        <div>
                            <p class="font-semibold text-[#134e6f]">{{ $figure->value }} — <span class="text-[#111827]">{{ $figure->label }}</span></p>
                            @if($figure->context)
                                <p class="text-xs text-[#475569]">{{ $figure->context }}</p>
                            @endif
                        </div>
                        <form action="{{ route('admin.facts.figures.destroy', $figure) }}" method="POST" onsubmit="return confirm('Supprimer ce repère ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-red-700 hover:underline">Supprimer</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        </section>

        {{-- Direction & Équipe --}}
        <section class="border border-[#e3e8f0] bg-white p-6 space-y-6">
            <h2 class="font-display font-bold text-base text-[#134e6f] border-b border-[#e3e8f0] pb-3">
                Direction &amp; Organigramme
            </h2>

            <form action="{{ route('admin.facts.leaders.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <input type="text" name="name" placeholder="Nom complet *" required class="border border-[#e3e8f0] bg-[#f8fafc] px-3 py-2 text-sm">
                    <input type="text" name="role_title" placeholder="Fonction exacte *" required class="border border-[#e3e8f0] bg-[#f8fafc] px-3 py-2 text-sm">
                </div>
                <textarea name="quote" rows="2" placeholder="Mot / Parole officielle (optionnel)" class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-3 py-2 text-sm"></textarea>
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <input type="file" name="photo_file" accept="image/*" class="text-xs text-[#475569]">
                    <label class="flex items-center gap-2 text-xs font-medium">
                        <input type="checkbox" name="is_director" value="1">
                        <span>Afficher en Parole de la direction (Accueil)</span>
                    </label>
                </div>
                <button type="submit" class="bg-[#134e6f] text-white text-xs font-medium px-5 py-2.5 rounded-full">
                    + Ajouter un membre
                </button>
            </form>

            <ul class="divide-y divide-[#e3e8f0] text-sm">
                @forelse($leadership as $member)
                    <li class="py-3 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            @if($member->photo_path)
                                <img src="{{ asset('storage/' . $member->photo_path) }}" alt="{{ $member->name }}" class="h-10 w-10 object-cover border border-[#e3e8f0]">
                            @endif
                            <div>
                                <p class="font-medium text-[#111827]">
                                    {{ $member->name }}
                                    @if($member->is_director)
                                        <span class="text-[11px] text-[#2e7d32] font-normal">• Direction Accueil</span>
                                    @endif
                                </p>
                                <p class="text-xs text-[#475569]">{{ $member->role_title }}</p>
                            </div>
                        </div>
                        <form action="{{ route('admin.facts.leaders.destroy', $member) }}" method="POST" onsubmit="return confirm('Supprimer ce membre ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-red-700 hover:underline">Supprimer</button>
                        </form>
                    </li>
                @empty
                    <li class="py-4 text-xs text-[#475569]">Aucun membre renseigné pour le moment.</li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection
