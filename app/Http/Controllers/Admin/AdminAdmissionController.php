<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminAdmissionController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->trim()->value();

        $admissions = Admission::query()
            ->with('program')
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.admissions.index', compact('admissions', 'status'));
    }

    public function show(Admission $admission): View
    {
        $admission->load('program');

        return view('admin.admissions.show', compact('admission'));
    }

    public function update(Request $request, Admission $admission): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in([
                Admission::STATUS_PENDING,
                Admission::STATUS_REVIEWED,
                Admission::STATUS_ACCEPTED,
                Admission::STATUS_ARCHIVED,
            ])],
            'admin_notes' => ['nullable', 'string', 'max:3000'],
        ]);

        $admission->update($validated);

        return redirect()
            ->route('admin.admissions.show', $admission)
            ->with('success', 'Dossier d\'admission mis à jour.');
    }

    public function destroy(Admission $admission): RedirectResponse
    {
        $admission->delete();

        return redirect()->route('admin.admissions.index')->with('success', 'Dossier supprimé.');
    }
}
