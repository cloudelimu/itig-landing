<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminHeroSlideController extends Controller
{
    public function index(): View
    {
        $slides = HeroSlide::query()->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.hero-slides.index', compact('slides'));
    }

    public function create(): View
    {
        $slide = new HeroSlide(['is_active' => true, 'sort_order' => 0]);

        return view('admin.hero-slides.form', compact('slide'));
    }

    public function store(Request $request, MediaService $mediaService): RedirectResponse
    {
        $validated = $this->validateSlide($request);

        if ($request->hasFile('image_file')) {
            $media = $mediaService->storeUploadedImage(
                $request->file('image_file'),
                'hero',
                $validated['title'],
                $validated['image_alt'] ?? $validated['title'],
                $request->user()?->id
            );
            $validated['image_path'] = $media->file_path;
        }

        unset($validated['image_file']);
        HeroSlide::create($validated);

        return redirect()->route('admin.hero-slides.index')->with('success', 'Slide Hero créé.');
    }

    public function edit(HeroSlide $heroSlide): View
    {
        return view('admin.hero-slides.form', ['slide' => $heroSlide]);
    }

    public function update(Request $request, HeroSlide $heroSlide, MediaService $mediaService): RedirectResponse
    {
        $validated = $this->validateSlide($request);

        if ($request->boolean('remove_image')) {
            $validated['image_path'] = null;
        }

        if ($request->hasFile('image_file')) {
            $media = $mediaService->storeUploadedImage(
                $request->file('image_file'),
                'hero',
                $validated['title'],
                $validated['image_alt'] ?? $validated['title'],
                $request->user()?->id
            );
            $validated['image_path'] = $media->file_path;
        }

        unset($validated['image_file'], $validated['remove_image']);
        $heroSlide->update($validated);

        return redirect()->route('admin.hero-slides.index')->with('success', 'Slide Hero mis à jour.');
    }

    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        $heroSlide->delete();

        return redirect()->route('admin.hero-slides.index')->with('success', 'Slide Hero supprimé.');
    }

    private function validateSlide(Request $request): array
    {
        $data = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:200'],
            'subtitle' => ['nullable', 'string', 'max:800'],
            'cta_label' => ['nullable', 'string', 'max:80'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'image_alt' => ['nullable', 'string', 'max:200'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'image_file' => ['nullable', 'image', 'max:6144'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
