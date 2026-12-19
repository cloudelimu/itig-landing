<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use App\Models\Setting;
use App\Services\MediaService;
use App\Services\SiteContextService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminSettingController extends Controller
{
    public function edit(): View
    {
        $groups = Setting::query()
            ->orderBy('id')
            ->get()
            ->groupBy('group');

        return view('admin.settings.edit', compact('groups'));
    }

    public function update(Request $request, SiteContextService $siteContext, MediaService $mediaService): RedirectResponse
    {
        $settings = Setting::query()->get();

        $request->validate([
            'hero_image_file' => ['nullable', 'image', 'max:5120'],
        ]);

        foreach ($settings as $setting) {
            if ($setting->type === 'boolean') {
                $setting->update([
                    'value' => $request->has("settings.{$setting->key}") ? '1' : '0',
                ]);

                continue;
            }

            if ($setting->type === 'image') {
                if ($request->boolean("remove_{$setting->key}")) {
                    $setting->update(['value' => null]);
                }

                continue;
            }

            if ($request->has("settings.{$setting->key}")) {
                $val = $request->input("settings.{$setting->key}");
                $setting->update(['value' => $val !== '' ? $val : null]);
            }
        }

        if ($request->hasFile('hero_image_file')) {
            $media = $mediaService->storeUploadedImage(
                $request->file('hero_image_file'),
                'hero',
                'Photo atelier accueil ITIG',
                $request->input('settings.hero_image_alt'),
                $request->user()?->id
            );

            Setting::query()->where('key', 'hero_image_path')->update(['value' => $media->file_path]);
        }

        $siteContext->clearCache();
        HeroSlide::clearHeroCache();

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Paramètres et métadonnées SEO enregistrés.');
    }
}
