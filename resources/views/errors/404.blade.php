@extends('layouts.front')

@section('title', 'Page introuvable — ITIG Don Bosco Goma')

@section('content')
    <section class="max-w-4xl mx-auto px-6 md:px-12 py-24 md:py-36 space-y-6">
        <span class="inline-flex items-center rounded-full border border-[#e3e8f0] bg-white px-3.5 py-1 text-[10px] uppercase tracking-[0.2em] text-[#475569] font-medium tabular-nums">
            Erreur 404
        </span>
        <h1 class="type-hero font-bold text-[#134e6f]">
            Page introuvable
        </h1>
        <p class="text-base leading-[1.65] text-[#475569] max-w-[52ch]">
            La ressource demandée n'existe pas ou n'est plus disponible à cette adresse.
        </p>
        <div class="pt-4">
            <x-button-cta :href="route('home')" variant="primary" icon="arrow-right">
                Retour à l'accueil
            </x-button-cta>
        </div>
    </section>
@endsection
