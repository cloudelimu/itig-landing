<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminMediaController extends Controller
{
    public function index(): View
    {
        $mediaItems = Media::query()->latest()->paginate(24);

        return view('admin.media.index', compact('mediaItems'));
    }

    public function store(Request $request, MediaService $mediaService): RedirectResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'image', 'max:6144'],
            'title' => ['required', 'string', 'max:160'],
            'alt_text' => ['nullable', 'string', 'max:200'],
            'category' => ['required', 'string', 'max:64'],
        ]);

        $mediaService->storeUploadedImage(
            $request->file('file'),
            $validated['category'],
            $validated['title'],
            $validated['alt_text'] ?? $validated['title'],
            $request->user()?->id
        );

        return redirect()->route('admin.media.index')->with('success', 'Média enregistré.');
    }

    public function destroy(Media $medium, MediaService $mediaService): RedirectResponse
    {
        $mediaService->delete($medium);

        return redirect()->route('admin.media.index')->with('success', 'Média supprimé.');
    }
}
