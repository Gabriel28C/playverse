<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Community;
use App\Models\Report;
use App\Models\Thread;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'users' => User::count(),
            'communities' => Community::count(),
            'threads' => Thread::count(),
            'pending_reports' => Report::where('status', 'pending')->count(),
        ];

        $recentUsers = User::latest()->take(5)->get();
        $recentReports = Report::query()
            ->where('status', 'pending')
            ->with(['reporter', 'reportable'])
            ->latest()
            ->take(5)
            ->get();
        $topCommunities = Community::query()
            ->with('game')
            ->withCount(['activeMembers as members_count'])
            ->orderByDesc('members_count')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentReports', 'topCommunities'));
    }
}
