<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreHeroSlideRequest;
use App\Http\Requests\Admin\UpdateHeroSlideRequest;
use App\Models\HeroSlide;
use App\Services\HeroImageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminHeroSlideController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', HeroSlide::class);

        $slides = HeroSlide::query()->ordered()->get();
        $activeCount = $slides->where('is_active', true)->count();

        return view('admin.hero-slides.index', compact('slides', 'activeCount'));
    }

    public function create(): View
    {
        Gate::authorize('create', HeroSlide::class);

        $activeCount = HeroSlide::query()->where('is_active', true)->count();
        $nextPos = ((int) HeroSlide::query()->max('position')) + 1;

        $slide = new HeroSlide([
            'is_active' => $activeCount < HeroSlide::MAX_ACTIVE_SLIDES,
            'position' => $nextPos,
            'focal_x' => 50,
            'focal_y' => 50,
            'overlay_opacity' => 45,
            'dominant_color' => '#0f4c75',
            'forge_title' => false,
        ]);

        return view('admin.hero-slides.form', compact('slide', 'activeCount'));
    }

    public function store(StoreHeroSlideRequest $request, HeroImageService $imageService): RedirectResponse
    {
        Gate::authorize('create', HeroSlide::class);

        $data = $this->extractPayload($request);
        $data['position'] = $data['position'] > 0
            ? $data['position']
            : (((int) HeroSlide::query()->max('position')) + 1);

        $folder = now()->format('YmdHis').'-'.Str::random(8);

        if ($request->hasFile('image_desktop')) {
            $processed = $imageService->processUpload($request->file('image_desktop'), 'desktop', $folder);
            $data['image_desktop'] = $processed['main_path'];
            $data['image_desktop_variants'] = $processed['variants'];
            $data['dominant_color'] = $processed['dominant_color'];
        }

        if ($request->hasFile('image_mobile')) {
            $processedMobile = $imageService->processUpload($request->file('image_mobile'), 'mobile', $folder);
            $data['image_mobile'] = $processedMobile['main_path'];
            $data['image_mobile_variants'] = $processedMobile['variants'];
        }

        HeroSlide::create($data);
        $this->reindexPositions();

        return redirect()->route('admin.hero-slides.index')->with('success', 'Slide Hero créée et optimisée en WebP/AVIF.');
    }

    public function edit(HeroSlide $heroSlide): View
    {
        Gate::authorize('update', $heroSlide);

        $activeCount = HeroSlide::query()->where('is_active', true)->count();

        return view('admin.hero-slides.form', [
            'slide' => $heroSlide,
            'activeCount' => $activeCount,
        ]);
    }

    public function update(UpdateHeroSlideRequest $request, HeroSlide $heroSlide, HeroImageService $imageService): RedirectResponse
    {
        Gate::authorize('update', $heroSlide);

        $data = $this->extractPayload($request);
        $folder = now()->format('YmdHis').'-'.Str::random(8);

        if ($request->hasFile('image_desktop')) {
            $imageService->deleteDeviceAssets($heroSlide->image_desktop_variants, $heroSlide->image_desktop);
            $processed = $imageService->processUpload($request->file('image_desktop'), 'desktop', $folder);
            $data['image_desktop'] = $processed['main_path'];
            $data['image_desktop_variants'] = $processed['variants'];
            $data['dominant_color'] = $processed['dominant_color'];
        }

        if ($request->boolean('remove_image_mobile') && ! $request->hasFile('image_mobile')) {
            $imageService->deleteDeviceAssets($heroSlide->image_mobile_variants, $heroSlide->image_mobile);
            $data['image_mobile'] = null;
            $data['image_mobile_variants'] = null;
        } elseif ($request->hasFile('image_mobile')) {
            $imageService->deleteDeviceAssets($heroSlide->image_mobile_variants, $heroSlide->image_mobile);
            $processedMobile = $imageService->processUpload($request->file('image_mobile'), 'mobile', $folder);
            $data['image_mobile'] = $processedMobile['main_path'];
            $data['image_mobile_variants'] = $processedMobile['variants'];
        }

        $heroSlide->update($data);
        $this->reindexPositions();

        return redirect()->route('admin.hero-slides.index')->with('success', 'Slide Hero mise à jour.');
    }

    public function toggle(HeroSlide $heroSlide): RedirectResponse
    {
        Gate::authorize('update', $heroSlide);

        if (! $heroSlide->is_active) {
            $activeCount = HeroSlide::query()->where('is_active', true)->count();
            if ($activeCount >= HeroSlide::MAX_ACTIVE_SLIDES) {
                return redirect()
                    ->route('admin.hero-slides.index')
                    ->with('error', 'Blocage : 5 slides actives maximum sont autorisées.');
            }
        }

        $heroSlide->update(['is_active' => ! $heroSlide->is_active]);

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('success', $heroSlide->is_active ? 'Slide activée.' : 'Slide désactivée.');
    }

    public function reorder(Request $request): JsonResponse|RedirectResponse
    {
        Gate::authorize('reorder', HeroSlide::class);

        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:hero_slides,id'],
        ]);

        DB::transaction(function () use ($validated): void {
            foreach (array_values($validated['ids']) as $index => $id) {
                HeroSlide::query()->where('id', $id)->update(['position' => $index + 1]);
            }
        });

        HeroSlide::clearHeroCache();

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return redirect()->route('admin.hero-slides.index')->with('success', 'Ordre des slides mis à jour.');
    }

    public function destroy(HeroSlide $heroSlide, HeroImageService $imageService): RedirectResponse
    {
        Gate::authorize('delete', $heroSlide);

        $imageService->deleteSlideAssets($heroSlide);
        $heroSlide->delete();
        $this->reindexPositions();

        return redirect()->route('admin.hero-slides.index')->with('success', 'Slide Hero et ses variantes supprimées.');
    }

    /**
     * @return array<string, mixed>
     */
    private function extractPayload(Request $request): array
    {
        $validated = $request->validated();

        return [
            'position' => (int) ($validated['position'] ?? 0),
            'is_active' => $request->boolean('is_active'),
            'kicker' => $validated['kicker'] ?? null,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'image_alt' => $validated['image_alt'],
            'focal_x' => (int) $validated['focal_x'],
            'focal_y' => (int) $validated['focal_y'],
            'overlay_opacity' => (int) $validated['overlay_opacity'],
            'cta1_label' => $validated['cta1_label'] ?? null,
            'cta1_url' => $validated['cta1_url'] ?? null,
            'cta2_label' => $validated['cta2_label'] ?? null,
            'cta2_url' => $validated['cta2_url'] ?? null,
            'forge_title' => $request->boolean('forge_title'),
        ];
    }

    private function reindexPositions(): void
    {
        $slides = HeroSlide::query()->ordered()->get();
        foreach ($slides as $index => $slide) {
            $pos = $index + 1;
            if ($slide->position !== $pos) {
                $slide->updateQuietly(['position' => $pos]);
            }
        }
        HeroSlide::clearHeroCache();
    }
}
