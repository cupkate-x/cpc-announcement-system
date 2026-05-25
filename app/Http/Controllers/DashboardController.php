<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\View\View;

class DashboardController extends Controller
{
   

    public function index(): View
    {
        // ── Dashboard stats ──────────────────────────────────────────
        $stats = [
            'total'       => Announcement::count(),
            'events'      => Announcement::where('category', 'Event')->count(),
            'news'        => Announcement::where('category', 'News')->count(),
            'reminders'   => Announcement::where('category', 'Reminder')->count(),
            'highlighted' => Announcement::where('is_highlighted', true)->count(),
            'my_posts'    => Announcement::where('user_id', auth()->id())->count(),
        ];

        // ── Latest 5 announcements for the activity feed ─────────────
        $recentAnnouncements = Announcement::with('user')
            ->latestFirst()
            ->take(5)
            ->get();

        // ── The pinned/highlighted announcement ──────────────────────
        $highlighted = Announcement::where('is_highlighted', true)
            ->latestFirst()
            ->first();

        return view('dashboard.index', compact('stats', 'recentAnnouncements', 'highlighted'));
    }
}
