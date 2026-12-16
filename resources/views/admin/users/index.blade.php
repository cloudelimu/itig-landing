@extends('layouts.admin')

@section('title', 'Équipe Admin')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-5 border border-[#e3e8f0] bg-white p-6 space-y-5">
            <h2 class="font-display font-bold text-base text-[#134e6f]">Nouveau compte</h2>
            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium mb-1">Nom complet *</label>
                    <input type="text" name="name" required class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">E-mail *</label>
                    <input type="email" name="email" required class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Mot de passe (min. 8 car.) *</label>
                    <input type="password" name="password" required minlength="8" class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Rôle *</label>
                    <select name="role" class="w-full border border-[#e3e8f0] bg-[#f8fafc] px-3 py-2 text-sm">
                        <option value="editor">Éditeur (editor)</option>
                        <option value="super_admin">Super Admin (super_admin)</option>
                    </select>
                </div>
                <button type="submit" class="bg-[#134e6f] text-white text-xs font-medium px-6 py-2.5 rounded-full">
                    Créer le compte
                </button>
            </form>
        </div>

        <div class="lg:col-span-7 border border-[#e3e8f0] bg-white overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-[#e3e8f0] text-xs uppercase tracking-wider text-[#475569] bg-[#f8fafc]">
                    <tr>
                        <th class="px-5 py-3">Nom</th>
                        <th class="px-5 py-3">Rôle</th>
                        <th class="px-5 py-3">Statut</th>
                        <th class="px-5 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e3e8f0]">
                    @foreach($users as $user)
                        <tr>
                            <td class="px-5 py-3.5">
                                <p class="font-medium text-[#111827]">{{ $user->name }}</p>
                                <p class="text-xs text-[#475569]">{{ $user->email }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-[#475569]">{{ $user->role }}</td>
                            <td class="px-5 py-3.5 text-xs">{{ $user->is_active ? 'Actif' : 'Désactivé' }}</td>
                            <td class="px-5 py-3.5 text-right">
                                @if(auth()->id() !== $user->id)
                                    <form action="{{ route('admin.users.toggle', $user) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-xs text-[#134e6f] hover:underline">
                                            {{ $user->is_active ? 'Désactiver' : 'Activer' }}
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
