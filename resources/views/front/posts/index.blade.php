@extends('layouts.front')

@section('title', 'Réel, Réalisations & Actualités — ITIG Don Bosco Goma')
@section('description', 'Actualités, événements, projets d\'élèves et vie de l\'Institut Technique Industriel de Goma (ITIG Don Bosco).')

@section('content')
    <section class="max-w-7xl mx-auto px-6 md:px-12 pt-14 md:pt-24 pb-14 border-b border-[#e3e8f0]">
        <span class="inline-flex items-center rounded-full border border-[#e3e8f0] bg-white px-3.5 py-1 text-[10px] uppercase tracking-[0.2em] text-[#475569] font-medium">
            Vie de l'établissement &amp; Ateliers
        </span>
        <h1 class="mt-6 type-hero font-bold text-[#134e6f]">
            Réel &amp; Actualités
        </h1>

        @if($categories->isNotEmpty())
            <div class="mt-10 flex flex-wrap items-center gap-3">
                <a href="{{ route('posts.index') }}"
                   class="px-5 min-h-[40px] rounded-full inline-flex items-center text-xs uppercase tracking-[0.12em] font-medium border {{ $activeCategory === '' ? 'bg-[#134e6f] text-white border-[#134e6f]' : 'border-[#e3e8f0] bg-white text-[#475569] hover:border-[#134e6f]' }} transition-colors">
                    Tout
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('posts.index', ['categorie' => $category]) }}"
                       class="px-5 min-h-[40px] rounded-full inline-flex items-center text-xs uppercase tracking-[0.12em] font-medium border {{ $activeCategory === $category ? 'bg-[#134e6f] text-white border-[#134e6f]' : 'border-[#e3e8f0] bg-white text-[#475569] hover:border-[#134e6f]' }} transition-colors">
                        {{ $category }}
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    <section class="max-w-7xl mx-auto px-6 md:px-12 py-16 md:py-24">
        @if($posts->isEmpty())
            <div class="rounded-[1.5rem] border border-[#e3e8f0] bg-white p-10 max-w-xl space-y-3">
                <p class="font-display font-semibold text-[#134e6f] text-lg">
                    Aucune publication pour le moment
                </p>
                <p class="text-sm leading-[1.65] text-[#475569]">
                    Les actualités, événements et réalisations d'atelier apparaîtront ici dès leur publication par l'équipe de l'ITIG.
                </p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @foreach($posts as $post)
                    <article class="group border-b border-[#e3e8f0] pb-8 flex flex-col justify-between gap-5">
                        <div class="space-y-4">
                            @if($post->image_path)
                                <a href="{{ route('posts.show', $post->slug) }}" class="block">
                                    <x-editorial-frame
                                        :src="asset('storage/' . $post->image_path)"
                                        :alt="$post->title"
                                        aspect="aspect-[4/3]"
                                        :interactive="true"
                                        class="rounded-[1rem]"
                                    />
                                </a>
                            @endif

                            <div class="flex flex-wrap items-center gap-2.5 text-xs uppercase tracking-[0.12em] text-[#475569]">
                                @if($post->published_at)
                                    <time datetime="{{ $post->published_at->toDateString() }}">
                                        {{ $post->published_at->translatedFormat('d M Y') }}
                                    </time>
                                @endif
                                @if($post->category)
                                    <span class="text-[#2e7d32] font-medium">• {{ $post->category }}</span>
                                @endif
                            </div>

                            <h2 class="font-display font-semibold text-xl tracking-[-0.015em] text-[#111827] leading-snug">
                                <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-[#134e6f] transition-colors">
                                    {{ $post->title }}
                                </a>
                            </h2>

                            @if($post->excerpt)
                                <p class="text-sm leading-[1.65] text-[#475569]">
                                    {{ $post->excerpt }}
                                </p>
                            @endif
                        </div>

                        <a href="{{ route('posts.show', $post->slug) }}"
                           class="inline-flex items-center gap-2 text-sm font-medium text-[#134e6f] min-h-[44px]">
                            <span>Lire la suite</span>
                            <x-icon name="arrow-right" class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" />
                        </a>
                    </article>
                @endforeach
            </div>

            @if($posts->hasPages())
                <div class="mt-14">
                    {{ $posts->links() }}
                </div>
            @endif
        @endif
    </section>
@endsection
