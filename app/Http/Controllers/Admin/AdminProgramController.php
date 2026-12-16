<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminProgramController extends Controller
{
    public function index(): View
    {
        $programs = Program::query()->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.programs.index', compact('programs'));
    }

    public function create(): View
    {
        return view('admin.programs.form', ['program' => new Program(['status' => Program::STATUS_ACTIVE, 'sort_order' => 0])]);
    }

    public function store(Request $request, MediaService $mediaService): RedirectResponse
    {
        $validated = $this->validateProgram($request);

        if ($request->hasFile('image_file')) {
            $media = $mediaService->storeUploadedImage(
                $request->file('image_file'),
                'program',
                $validated['name'],
                $validated['name'],
                $request->user()?->id
            );
            $validated['image_path'] = $media->file_path;
        }

        unset($validated['image_file']);
        Program::create($validated);

        return redirect()->route('admin.programs.index')->with('success', 'Filière créée avec succès.');
    }

    public function edit(Program $program): View
    {
        return view('admin.programs.form', compact('program'));
    }

    public function update(Request $request, Program $program, MediaService $mediaService): RedirectResponse
    {
        $validated = $this->validateProgram($request, $program->id);

        if ($request->boolean('remove_image')) {
            $validated['image_path'] = null;
        }

        if ($request->hasFile('image_file')) {
            $media = $mediaService->storeUploadedImage(
                $request->file('image_file'),
                'program',
                $validated['name'],
                $validated['name'],
                $request->user()?->id
            );
            $validated['image_path'] = $media->file_path;
        }

        unset($validated['image_file'], $validated['remove_image']);
        $program->update($validated);

        return redirect()->route('admin.programs.index')->with('success', 'Filière mise à jour.');
    }

    public function destroy(Program $program): RedirectResponse
    {
        $program->delete();

        return redirect()->route('admin.programs.index')->with('success', 'Filière supprimée.');
    }

    private function validateProgram(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:160', Rule::unique('programs', 'slug')->ignore($ignoreId)],
            'short_name' => ['nullable', 'string', 'max:64'],
            'code' => ['nullable', 'string', 'max:16'],
            'status' => ['required', Rule::in([Program::STATUS_ACTIVE, Program::STATUS_UPCOMING, Program::STATUS_DRAFT])],
            'summary' => ['nullable', 'string', 'max:1000'],
            'description' => ['nullable', 'string'],
            'objectives' => ['nullable', 'string'],
            'workshop_equipment' => ['nullable', 'string'],
            'admission_requirements' => ['nullable', 'string'],
            'career_prospects' => ['nullable', 'string'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:320'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'image_file' => ['nullable', 'image', 'max:5120'],
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
