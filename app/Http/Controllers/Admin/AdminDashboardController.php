<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\ContactMessage;
use App\Models\Media;
use App\Models\Post;
use App\Models\Program;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'active_programs' => Program::query()->where('status', Program::STATUS_ACTIVE)->count(),
            'upcoming_programs' => Program::query()->where('status', Program::STATUS_UPCOMING)->count(),
            'published_posts' => Post::query()->where('is_published', true)->count(),
            'pending_admissions' => Admission::query()->where('status', Admission::STATUS_PENDING)->count(),
            'unread_messages' => ContactMessage::query()->where('status', ContactMessage::STATUS_UNREAD)->count(),
            'media_count' => Media::query()->count(),
        ];

        $recentAdmissions = Admission::query()
            ->with('program')
            ->latest()
            ->take(5)
            ->get();

        $recentMessages = ContactMessage::query()
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentAdmissions', 'recentMessages'));
    }
}
