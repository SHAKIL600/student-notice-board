<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Notice;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total' => Notice::count(),
            'published' => Notice::where('status', 'published')->count(),
            'drafts' => Notice::where('status', 'draft')->count(),
            'categories' => Category::count(),
        ];

        $recent = Notice::with('category')->latest()->orderByDesc('id')->limit(5)->get();

        $byCategory = Category::withCount('notices')->orderByDesc('notices_count')->get();

        return view('admin.dashboard', compact('stats', 'recent', 'byCategory'));
    }
}
