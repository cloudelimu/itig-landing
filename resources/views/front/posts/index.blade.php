@extends('layouts.front')

@section('title', 'Réel, Réalisations & Actualités — ITIG Don Bosco Goma')
@section('description', 'Actualités, événements, projets d\'élèves et vie de l\'Institut Technique Industriel de Goma (ITIG Don Bosco).')

@section('content')
    <section class="max-w-6xl mx-auto px-5 sm:px-8 pt-16 sm:pt-24 pb-12 border-b border-[#e3e8f0]">
        <p class="text-[11px] uppercase tracking-[0.2em] text-[#475569] font-medium">
            Vie de l'établissement &amp; Ateliers
        </p>
        <h1 class="mt-4 font-display font-extrabold text-3xl sm:text-5xl tracking-tight text-[#134e6f] leading-[1.1]">
            Réel &amp; Actualités
        </h1>

        @if($categories->isNotEmpty())
            <div class="mt-8 flex flex-wrap items-center gap-2">
                <a href="{{ route('posts.index') }}"
                   class="px-3.5 py-1.5 text-xs font-medium rounded-full border {{ $activeCategory === '' ? 'bg-[#134e6f] text-white border-[#134e6f]' : 'border-[#e3e8f0] text-[#475569] hover:border-[#134e6f]' }} transition-colors">
                    Tout
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('posts.index', ['categorie' => $category]) }}"
                       class="px-3.5 py-1.5 text-xs font-medium rounded-full border {{ $activeCategory === $category ? 'bg-[#134e6f] text-white border-[#134e6f]' : 'border-[#e3e8f0] text-[#475569] hover:border-[#134e6f]' }} transition-colors">
                        {{ $category }}
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    <section class="max-w-6xl mx-auto px-5 sm:px-8 py-14 sm:py-20">
        @if($posts->isEmpty())
            <div class="border border-[#e3e8f0] bg-white p-10 text-center max-w-xl mx-auto space-y-3">
                <p class="font-display font-semibold text-[#134e6f] text-lg">
                    Aucune publication pour le moment
                </p>
                <p class="text-sm text-[#475569]">
                    Les actualités, événements et réalisations d'atelier apparaîtront ici dès leur publication par l'équipe de l'ITIG.
                </p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($posts as $post)
                    <article class="border border-[#e3e8f0] bg-white flex flex-col justify-between">
                        <div>
                            @if($post->image_path)
                                <a href="{{ route('posts.show', $post->slug) }}" class="block aspect-[16/10] overflow-hidden border-b border-[#e3e8f0] bg-[#f8fafc]">
                                    <img
                                        src="{{ asset('storage/' . $post->image_path) }}"
                                        alt="{{ $post->title }}"
                                        class="w-full h-full object-cover"
                                        loading="lazy"
                                    >
                                </a>
                            @endif

                            <div class="p-6 space-y-3">
                                <div class="flex flex-wrap items-center gap-2 text-xs text-[#475569]">
                                    @if($post->published_at)
                                        <time datetime="{{ $post->published_at->toDateString() }}">
                                            {{ $post->published_at->translatedFormat('d M Y') }}
                                        </time>
                                    @endif
                                    @if($post->category)
                                        <span class="text-[#2e7d32] font-medium">• {{ $post->category }}</span>
                                    @endif
                                </div>

                                <h2 class="font-display font-bold text-lg text-[#111827] leading-snug">
                                    <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-[#134e6f] transition-colors">
                                        {{ $post->title }}
                                    </a>
                                </h2>

                                @if($post->excerpt)
                                    <p class="text-sm text-[#475569] leading-relaxed">
                                        {{ $post->excerpt }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <div class="px-6 pb-5 pt-2">
                            <a href="{{ route('posts.show', $post->slug) }}" class="text-sm font-medium text-[#134e6f] hover:underline underline-offset-4">
                                Lire la suite →
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            @if($posts->hasPages())
                <div class="mt-12">
                    {{ $posts->links() }}
                </div>
            @endif
        @endif
    </section>
@endsection
