@extends('layouts.front')

@section('title', $post->seo_title ?: $post->title . ' — ITIG Don Bosco Goma')
@section('description', $post->seo_description ?: ($post->excerpt ?: $post->title))
@section('og_type', 'article')
@if($post->image_path)
    @section('og_image', asset('storage/' . $post->image_path))
@endif

@section('content')
    <article class="max-w-4xl mx-auto px-5 sm:px-8 pt-14 sm:pt-20 pb-16">
        <div class="flex items-center gap-3 text-xs text-[#475569] mb-6">
            <a href="{{ route('posts.index') }}" class="hover:text-[#134e6f] transition-colors">Réel &amp; Actus</a>
            @if($post->category)
                <span aria-hidden="true">/</span>
                <span class="text-[#2e7d32] font-medium">{{ $post->category }}</span>
            @endif
        </div>

        <h1 class="font-display font-extrabold text-3xl sm:text-4xl lg:text-5xl tracking-tight text-[#134e6f] leading-[1.12]">
            {{ $post->title }}
        </h1>

        <div class="mt-6 flex flex-wrap items-center gap-4 text-xs text-[#475569] pb-8 border-b border-[#e3e8f0]">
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
            <div class="mt-10 border border-[#e3e8f0] bg-white p-1.5">
                <img
                    src="{{ asset('storage/' . $post->image_path) }}"
                    alt="{{ $post->title }}"
                    class="w-full max-h-[540px] object-cover"
                >
            </div>
        @endif

        @if($post->excerpt)
            <p class="mt-10 text-lg text-[#1e293b] font-medium leading-relaxed">
                {{ $post->excerpt }}
            </p>
        @endif

        @if($post->body)
            <div class="mt-8 text-base text-[#1e293b] leading-[1.8] whitespace-pre-line">
                {{ $post->body }}
            </div>
        @endif
    </article>

    @if($relatedPosts->isNotEmpty())
        <section class="border-t border-[#e3e8f0] max-w-6xl mx-auto px-5 sm:px-8 py-14 sm:py-20">
            <h2 class="font-display font-bold text-xl text-[#134e6f] mb-8">Autres publications</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($relatedPosts as $item)
                    <article class="border border-[#e3e8f0] bg-white p-5 space-y-2">
                        @if($item->published_at)
                            <time class="text-xs text-[#475569]" datetime="{{ $item->published_at->toDateString() }}">
                                {{ $item->published_at->translatedFormat('d M Y') }}
                            </time>
                        @endif
                        <h3 class="font-display font-bold text-base text-[#111827]">
                            <a href="{{ route('posts.show', $item->slug) }}" class="hover:text-[#134e6f]">{{ $item->title }}</a>
                        </h3>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
@endsection
