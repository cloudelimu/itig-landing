<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $activeCategory = $request->string('categorie')->trim()->value();
        $activeType = $request->string('type')->trim()->value();

        $categories = Post::query()
            ->published()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->reorder()
            ->distinct()
            ->pluck('category')
            ->sort()
            ->values();

        $posts = Post::query()
            ->published()
            ->with('program')
            ->when($activeCategory !== '', fn ($q) => $q->where('category', $activeCategory))
            ->when(in_array($activeType, [Post::TYPE_NEWS, Post::TYPE_ATELIER_WORK, Post::TYPE_EVENT], true), fn ($q) => $q->where('type', $activeType))
            ->paginate(9)
            ->withQueryString();

        return view('front.posts.index', compact('posts', 'categories', 'activeCategory', 'activeType'));
    }

    public function show(string $slug): View
    {
        $post = Post::query()
            ->published()
            ->with(['program', 'author'])
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedPosts = Post::query()
            ->published()
            ->where('id', '!=', $post->id)
            ->take(3)
            ->get();

        return view('front.posts.show', compact('post', 'relatedPosts'));
    }
}
