<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('front.contact');
    }

    public function store(Request $request): RedirectResponse
    {
        if ($request->filled('website_url')) {
            return back()->with('success', 'Votre message a bien été envoyé.');
        }

        $key = 'contact:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return back()
                ->withInput()
                ->withErrors(['form' => "Trop de messages envoyés. Merci de réessayer dans {$seconds} secondes."]);
        }

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'min:2', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['required', 'string', 'min:3', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ], [
            'full_name.required' => 'Veuillez indiquer votre nom.',
            'email.required' => 'Veuillez indiquer votre adresse e-mail.',
            'subject.required' => 'Veuillez indiquer l\'objet de votre message.',
            'message.required' => 'Veuillez rédiger votre message.',
        ]);

        RateLimiter::hit($key, 300);

        ContactMessage::create([
            ...$validated,
            'status' => ContactMessage::STATUS_UNREAD,
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('contact.create')
            ->with('success', 'Votre message a bien été transmis à l\'administration de l\'ITIG Don Bosco.');
    }
}
