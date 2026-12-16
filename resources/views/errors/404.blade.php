@extends('layouts.front')

@section('title', 'Page introuvable — ITIG Don Bosco Goma')

@section('content')
    <section class="max-w-4xl mx-auto px-5 sm:px-8 py-24 sm:py-32 text-center space-y-6">
        <p class="font-display text-xs uppercase tracking-[0.22em] text-[#475569] font-semibold">
            Erreur 404
        </p>
        <h1 class="font-display font-extrabold text-3xl sm:text-5xl tracking-tight text-[#134e6f]">
            Page introuvable
        </h1>
        <p class="text-base text-[#475569] max-w-md mx-auto leading-relaxed">
            La ressource demandée n'existe pas ou n'est plus disponible à cette adresse.
        </p>
        <div class="pt-4">
            <a href="{{ route('home') }}"
               class="inline-flex items-center gap-2 bg-[#134e6f] hover:bg-[#0e3b54] text-white text-sm font-medium px-6 py-3 rounded-full transition-colors">
                <span>Retour à l'accueil</span>
                <span aria-hidden="true">→</span>
            </a>
        </div>
    </section>
@endsection
