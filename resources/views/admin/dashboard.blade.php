@extends('layouts.admin')

@section('title', 'Tableau de bord')

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-10">
        <div class="border border-[#e3e8f0] bg-white p-6">
            <p class="text-xs uppercase tracking-wider text-[#475569]">Filières actives / à venir</p>
            <p class="mt-2 font-display font-bold text-3xl text-[#134e6f] tabular-nums">
                {{ $stats['active_programs'] }} <span class="text-base font-normal text-[#2e7d32]">(+{{ $stats['upcoming_programs'] }} à venir)</span>
            </p>
        </div>

        <div class="border border-[#e3e8f0] bg-white p-6">
            <p class="text-xs uppercase tracking-wider text-[#475569]">Admissions en attente</p>
            <p class="mt-2 font-display font-bold text-3xl text-[#134e6f] tabular-nums">{{ $stats['pending_admissions'] }}</p>
        </div>

        <div class="border border-[#e3e8f0] bg-white p-6">
            <p class="text-xs uppercase tracking-wider text-[#475569]">Messages non lus</p>
            <p class="mt-2 font-display font-bold text-3xl text-[#134e6f] tabular-nums">{{ $stats['unread_messages'] }}</p>
        </div>

        <div class="border border-[#e3e8f0] bg-white p-6">
            <p class="text-xs uppercase tracking-wider text-[#475569]">Publications en ligne</p>
            <p class="mt-2 font-display font-bold text-3xl text-[#134e6f] tabular-nums">{{ $stats['published_posts'] }}</p>
        </div>

        <div class="border border-[#e3e8f0] bg-white p-6">
            <p class="text-xs uppercase tracking-wider text-[#475569]">Médias enregistrés</p>
            <p class="mt-2 font-display font-bold text-3xl text-[#134e6f] tabular-nums">{{ $stats['media_count'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="border border-[#e3e8f0] bg-white p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-[#e3e8f0] pb-3">
                <h2 class="font-display font-bold text-base text-[#134e6f]">Dernières admissions</h2>
                <a href="{{ route('admin.admissions.index') }}" class="text-xs text-[#134e6f] hover:underline">Tout voir</a>
            </div>
            @if($recentAdmissions->isEmpty())
                <p class="text-sm text-[#475569]">Aucune demande d'admission enregistrée.</p>
            @else
                <ul class="divide-y divide-[#e3e8f0] text-sm">
                    @foreach($recentAdmissions as $admission)
                        <li class="py-3 flex items-center justify-between gap-4">
                            <div>
                                <a href="{{ route('admin.admissions.show', $admission) }}" class="font-medium text-[#111827] hover:text-[#134e6f]">
                                    {{ $admission->full_name }}
                                </a>
                                <p class="text-xs text-[#475569]">{{ $admission->program?->name ?? 'Orientation générale' }} • {{ $admission->phone }}</p>
                            </div>
                            <span class="text-xs px-2 py-0.5 border border-[#e3e8f0] rounded-full text-[#475569]">{{ $admission->status }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="border border-[#e3e8f0] bg-white p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-[#e3e8f0] pb-3">
                <h2 class="font-display font-bold text-base text-[#134e6f]">Derniers messages</h2>
                <a href="{{ route('admin.messages.index') }}" class="text-xs text-[#134e6f] hover:underline">Tout voir</a>
            </div>
            @if($recentMessages->isEmpty())
                <p class="text-sm text-[#475569]">Aucun message reçu.</p>
            @else
                <ul class="divide-y divide-[#e3e8f0] text-sm">
                    @foreach($recentMessages as $msg)
                        <li class="py-3 flex items-center justify-between gap-4">
                            <div>
                                <a href="{{ route('admin.messages.show', $msg) }}" class="font-medium text-[#111827] hover:text-[#134e6f]">
                                    {{ $msg->subject }}
                                </a>
                                <p class="text-xs text-[#475569]">{{ $msg->full_name }} • {{ $msg->email }}</p>
                            </div>
                            <span class="text-xs px-2 py-0.5 border border-[#e3e8f0] rounded-full text-[#475569]">{{ $msg->status }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
@endsection
