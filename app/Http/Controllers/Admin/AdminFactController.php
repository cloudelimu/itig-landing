<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KeyFigure;
use App\Models\LeadershipMember;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminFactController extends Controller
{
    public function index(): View
    {
        $keyFigures = KeyFigure::query()->orderBy('sort_order')->orderBy('id')->get();
        $leadership = LeadershipMember::query()->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.facts.index', compact('keyFigures', 'leadership'));
    }

    public function storeFigure(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'value' => ['required', 'string', 'max:64'],
            'label' => ['required', 'string', 'max:160'],
            'context' => ['nullable', 'string', 'max:200'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        KeyFigure::create($data);

        return redirect()->route('admin.facts.index')->with('success', 'Repère vérifié ajouté.');
    }

    public function destroyFigure(KeyFigure $figure): RedirectResponse
    {
        $figure->delete();

        return redirect()->route('admin.facts.index')->with('success', 'Repère supprimé.');
    }

    public function storeLeader(Request $request, MediaService $mediaService): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'role_title' => ['required', 'string', 'max:150'],
            'quote' => ['nullable', 'string', 'max:1200'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'photo_file' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($request->hasFile('photo_file')) {
            $media = $mediaService->storeUploadedImage(
                $request->file('photo_file'),
                'leadership',
                $data['name'],
                $data['name'] . ' — ' . $data['role_title'],
                $request->user()?->id
            );
            $data['photo_path'] = $media->file_path;
        }

        unset($data['photo_file']);
        $data['is_director'] = $request->boolean('is_director');
        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        LeadershipMember::create($data);

        return redirect()->route('admin.facts.index')->with('success', 'Membre de la direction ajouté.');
    }

    public function destroyLeader(LeadershipMember $leader): RedirectResponse
    {
        $leader->delete();

        return redirect()->route('admin.facts.index')->with('success', 'Membre supprimé.');
    }
}
