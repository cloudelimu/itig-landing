@extends('layouts.front')

@section('title', $post->seo_title ?: $post->title . ' — ITIG Don Bosco Goma')
@section('description', $post->seo_description ?: ($post->excerpt ?: $post->title))
@section('og_type', 'article')
@if($post->image_path)
    @section('og_image', asset('storage/' . $post->image_path))
@endif

@section('content')
    <article>
        <header class="page-intro">
            <div class="page-intro__inner page-intro__grid">
                <div class="page-intro__main">
                    <nav aria-label="Fil d'Ariane" class="mb-8 flex items-center gap-2.5 text-sm text-white/85">
                        <a href="{{ route('posts.index') }}" class="min-h-[44px] inline-flex items-center hover:text-white">Réel &amp; actualités</a>
                        @if($post->category)
                            <x-icon name="chevron-right" class="w-4 h-4 text-white/70" />
                            <span>{{ $post->category }}</span>
                        @endif
                    </nav>

                    <h1 class="page-intro__title">{{ $post->title }}</h1>

                    @if($post->excerpt)
                        <p class="page-intro__lead">{{ $post->excerpt }}</p>
                    @endif
                </div>

                <div class="page-intro__aside space-y-3">
                    @if($post->published_at)
                        <p class="page-intro__aside-label">Publié le</p>
                        <time class="page-intro__aside-label block" datetime="{{ $post->published_at->toDateString() }}">
                            {{ $post->published_at->translatedFormat('d F Y') }}
                        </time>
                    @endif
                    @if($post->program)
                        <p class="page-intro__aside-label">
                            Filière :
                            <a href="{{ route('programs.show', $post->program->slug) }}" class="underline underline-offset-4">
                                {{ $post->program->name }}
                            </a>
                        </p>
                    @endif
                    @if($post->context_note)
                        <p class="page-intro__aside-label">{{ $post->context_note }}</p>
                    @endif
                </div>
            </div>
        </header>

        <div class="max-w-5xl mx-auto px-6 md:px-12 py-16 md:py-24">
            @if($post->image_path)
                <x-editorial-frame
                    :src="asset('storage/' . $post->image_path)"
                    :alt="$post->title"
                    aspect="aspect-[16/9]"
                    :eager="true"
                />
            @endif

            @if($post->body)
                <div class="mt-10 max-w-[68ch] text-base leading-[1.75] text-[#1e293b] whitespace-pre-line">
                    {{ $post->body }}
                </div>
            @endif
        </div>
    </article>

    @if($relatedPosts->isNotEmpty())
        <section class="border-t border-[#e3e8f0]">
            <div class="max-w-7xl mx-auto px-6 md:px-12 py-16 md:py-24 space-y-10">
                <x-section-header
                    eyebrow="À lire également"
                    title="Autres publications"
                />

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($relatedPosts as $item)
                        <article class="border-b border-[#e3e8f0] pb-6 space-y-2.5">
                            @if($item->published_at)
                                <time class="text-sm text-[#475569]" datetime="{{ $item->published_at->toDateString() }}">
                                    {{ $item->published_at->translatedFormat('d M Y') }}
                                </time>
                            @endif
                            <h3 class="font-display font-semibold text-base text-[#111827]">
                                <a href="{{ route('posts.show', $item->slug) }}" class="hover:text-[#134e6f]">{{ $item->title }}</a>
                            </h3>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
