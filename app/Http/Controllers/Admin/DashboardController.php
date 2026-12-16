<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Article;
use App\Models\Child;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'users' => User::query()->count(),
            'children' => Child::query()->count(),
            'published_articles' => Article::query()->whereNotNull('published_at')->count(),
            'draft_articles' => Article::query()->whereNull('published_at')->count(),
            'appointments' => Appointment::query()->count(),
        ];

        $recentUsers = User::query()
            ->withCount('children')
            ->latest('id')
            ->limit(6)
            ->get();

        $recentArticles = Article::query()
            ->latest('id')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentArticles'));
    }
}
