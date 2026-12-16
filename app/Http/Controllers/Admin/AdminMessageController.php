<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminMessageController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->trim()->value();

        $messages = ContactMessage::query()
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.messages.index', compact('messages', 'status'));
    }

    public function show(ContactMessage $message): View
    {
        if ($message->status === ContactMessage::STATUS_UNREAD) {
            $message->update([
                'status' => ContactMessage::STATUS_READ,
                'read_at' => now(),
            ]);
        }

        return view('admin.messages.show', compact('message'));
    }

    public function update(Request $request, ContactMessage $message): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in([
                ContactMessage::STATUS_UNREAD,
                ContactMessage::STATUS_READ,
                ContactMessage::STATUS_REPLIED,
                ContactMessage::STATUS_ARCHIVED,
            ])],
        ]);

        $message->update($validated);

        return redirect()->route('admin.messages.show', $message)->with('success', 'Statut mis à jour.');
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return redirect()->route('admin.messages.index')->with('success', 'Message supprimé.');
    }
}
