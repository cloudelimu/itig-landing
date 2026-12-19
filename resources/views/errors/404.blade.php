@extends('layouts.front')

@section('title', 'Page introuvable — ITIG Don Bosco Goma')

@section('content')
    <section class="page-intro min-h-[65svh] flex items-center">
        <div class="page-intro__inner">
            <p class="text-base font-medium text-white/85">Erreur 404</p>
            <h1 class="page-intro__title mt-5">Page introuvable</h1>
            <p class="page-intro__lead">
                La ressource demandée n'existe pas ou n'est plus disponible à cette adresse.
            </p>
            <div class="mt-8">
            <x-button-cta :href="route('home')" variant="light" icon="arrow-right">
                Retour à l'accueil
            </x-button-cta>
            </div>
        </div>
    </section>
@endsection
