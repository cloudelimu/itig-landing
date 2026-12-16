@extends('layouts.front')

@section('title', $post->seo_title ?: $post->title . ' — ITIG Don Bosco Goma')
@section('description', $post->seo_description ?: ($post->excerpt ?: $post->title))
@section('og_type', 'article')
@if($post->image_path)
    @section('og_image', asset('storage/' . $post->image_path))
@endif

@section('content')
    <article class="max-w-3xl mx-auto px-6 md:px-8 pt-14 md:pt-24 pb-20">
        <nav aria-label="Fil d'Ariane" class="flex items-center gap-2.5 text-xs uppercase tracking-[0.12em] text-[#475569] mb-8">
            <a href="{{ route('posts.index') }}" class="hover:text-[#134e6f] transition-colors py-1">Réel &amp; Actus</a>
            @if($post->category)
                <x-icon name="chevron-right" class="w-3.5 h-3.5 text-[#475569]" />
                <span class="text-[#2e7d32] font-medium">{{ $post->category }}</span>
            @endif
        </nav>

        <h1 class="type-section sm:text-4xl font-bold text-[#134e6f]">
            {{ $post->title }}
        </h1>

        <div class="mt-6 flex flex-wrap items-center gap-4 text-xs uppercase tracking-[0.12em] text-[#475569] pb-8 border-b border-[#e3e8f0]">
            @if($post->published_at)
                <time datetime="{{ $post->published_at->toDateString() }}">
                    Publié le {{ $post->published_at->translatedFormat('d F Y') }}
                </time>
            @endif
            @if($post->program)
                <span>• Filière : <a href="{{ route('programs.show', $post->program->slug) }}" class="text-[#134e6f] hover:underline">{{ $post->program->name }}</a></span>
            @endif
            @if($post->context_note)
                <span>• {{ $post->context_note }}</span>
            @endif
        </div>

        @if($post->image_path)
            <div class="mt-10">
                <x-editorial-frame
                    :src="asset('storage/' . $post->image_path)"
                    :alt="$post->title"
                    aspect="aspect-[16/9]"
                    :eager="true"
                    class="rounded-[1.25rem]"
                />
            </div>
        @endif

        @if($post->excerpt)
            <p class="mt-10 text-lg text-[#1e293b] font-medium leading-[1.65] max-w-[65ch]">
                {{ $post->excerpt }}
            </p>
        @endif

        @if($post->body)
            <div class="mt-8 text-base text-[#1e293b] leading-[1.75] whitespace-pre-line max-w-[65ch]">
                {{ $post->body }}
            </div>
        @endif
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
                                <time class="text-xs uppercase tracking-[0.12em] text-[#475569]" datetime="{{ $item->published_at->toDateString() }}">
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
