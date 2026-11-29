<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\PpdbRegistration;
use App\Models\Post;
use App\Models\Teacher;
use Illuminate\View\View;
use Spatie\Activitylog\Models\Activity;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'posts' => Post::count(),
            'ppdb_new' => PpdbRegistration::where('status', 'baru')->count(),
            'messages' => ContactMessage::where('is_read', false)->count(),
            'teachers' => Teacher::where('is_active', true)->count(),
        ];

        // shortcut: one COUNT per month keeps the query portable across MySQL and SQLite.
        $monthly = collect(range(5, 0))->map(function ($offset) {
            $date = now()->subMonths($offset);

            return [
                'label' => $date->translatedFormat('M'),
                'total' => PpdbRegistration::whereBetween('created_at', [
                    $date->copy()->startOfMonth(),
                    $date->copy()->endOfMonth(),
                ])->count(),
            ];
        });

        $max = max(1, $monthly->max('total'));

        $recentPosts = Post::with('category')->latest()->take(5)->get();
        $activities = Activity::with('causer')->latest()->take(8)->get();

        return view('admin.dashboard', compact('stats', 'monthly', 'max', 'recentPosts', 'activities'));
    }
}
