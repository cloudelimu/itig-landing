<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class AdmissionController extends Controller
{
    public function create(): View
    {
        $programs = Program::query()->visible()->get();

        return view('front.admissions', compact('programs'));
    }

    public function store(Request $request): RedirectResponse
    {
        // Honeypot check
        if ($request->filled('website_url')) {
            return back()->with('success', 'Votre demande a bien été enregistrée.');
        }

        $key = 'admissions:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return back()
                ->withInput()
                ->withErrors(['form' => "Trop de demandes envoyées. Merci de réessayer dans {$seconds} secondes."]);
        }

        $validated = $request->validate([
            'program_id' => ['nullable', 'exists:programs,id'],
            'full_name' => ['required', 'string', 'min:3', 'max:150'],
            'gender' => ['nullable', 'in:M,F'],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'phone' => ['required', 'string', 'min:6', 'max:40'],
            'email' => ['nullable', 'email', 'max:150'],
            'parent_name' => ['nullable', 'string', 'max:150'],
            'parent_phone' => ['nullable', 'string', 'max:40'],
            'previous_school' => ['nullable', 'string', 'max:180'],
            'current_level' => ['nullable', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'max:2000'],
        ], [
            'full_name.required' => 'Veuillez indiquer le nom complet du candidat.',
            'phone.required' => 'Veuillez indiquer un numéro de téléphone joignable.',
        ]);

        RateLimiter::hit($key, 300);

        Admission::create([
            ...$validated,
            'status' => Admission::STATUS_PENDING,
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('admissions.create')
            ->with('success', 'Votre demande de pré-inscription / orientation a bien été transmise au secrétariat de l\'ITIG Don Bosco.');
    }
}
