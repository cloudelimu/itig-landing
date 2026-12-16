<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Program;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminPostController extends Controller
{
    public function index(): View
    {
        $posts = Post::query()
            ->with('program')
            ->latest('id')
            ->paginate(15);

        return view('admin.posts.index', compact('posts'));
    }

    public function create(): View
    {
        $programs = Program::query()->orderBy('sort_order')->get();
        $post = new Post([
            'type' => Post::TYPE_NEWS,
            'is_published' => false,
            'published_at' => now(),
        ]);

        return view('admin.posts.form', compact('post', 'programs'));
    }

    public function store(Request $request, MediaService $mediaService): RedirectResponse
    {
        $validated = $this->validatePost($request);

        if ($request->hasFile('image_file')) {
            $media = $mediaService->storeUploadedImage(
                $request->file('image_file'),
                $validated['type'] === Post::TYPE_ATELIER_WORK ? 'workshop' : 'news',
                $validated['title'],
                $validated['title'],
                $request->user()?->id
            );
            $validated['image_path'] = $media->file_path;
        }

        unset($validated['image_file']);
        $validated['user_id'] = $request->user()?->id;

        Post::create($validated);

        return redirect()->route('admin.posts.index')->with('success', 'Publication créée.');
    }

    public function edit(Post $post): View
    {
        $programs = Program::query()->orderBy('sort_order')->get();

        return view('admin.posts.form', compact('post', 'programs'));
    }

    public function update(Request $request, Post $post, MediaService $mediaService): RedirectResponse
    {
        $validated = $this->validatePost($request, $post->id);

        if ($request->boolean('remove_image')) {
            $validated['image_path'] = null;
        }

        if ($request->hasFile('image_file')) {
            $media = $mediaService->storeUploadedImage(
                $request->file('image_file'),
                $validated['type'] === Post::TYPE_ATELIER_WORK ? 'workshop' : 'news',
                $validated['title'],
                $validated['title'],
                $request->user()?->id
            );
            $validated['image_path'] = $media->file_path;
        }

        unset($validated['image_file'], $validated['remove_image']);
        $post->update($validated);

        return redirect()->route('admin.posts.index')->with('success', 'Publication mise à jour.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Publication supprimée.');
    }

    private function validatePost(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220', Rule::unique('posts', 'slug')->ignore($ignoreId)],
            'type' => ['required', Rule::in([Post::TYPE_NEWS, Post::TYPE_ATELIER_WORK, Post::TYPE_EVENT])],
            'program_id' => ['nullable', 'exists:programs,id'],
            'category' => ['nullable', 'string', 'max:64'],
            'context_note' => ['nullable', 'string', 'max:200'],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'body' => ['nullable', 'string'],
            'published_at' => ['nullable', 'date'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:320'],
            'image_file' => ['nullable', 'image', 'max:5120'],
        ]);

        if (empty($data['slug'])) {
            $base = Str::slug($data['title']);
            $data['slug'] = $base . ($ignoreId ? '' : '-' . Str::lower(Str::random(4)));
        }

        $data['is_published'] = $request->boolean('is_published');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['published_at'] = $data['published_at'] ?? ($data['is_published'] ? now() : null);

        return $data;
    }
}
