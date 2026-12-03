<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Notice;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /** Home page: latest notices + category filter + keyword search. */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $slug = (string) $request->query('category', '');

        $notices = Notice::published()
            ->with('category')
            ->when($slug !== '', fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $slug)))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($w) use ($search) {
                    $w->where('title', 'like', "%{$search}%")
                        ->orWhere('body', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        $categories = Category::withCount(['notices' => fn ($q) => $q->published()])
            ->orderBy('name')
            ->get();

        return view('home', [
            'notices' => $notices,
            'categories' => $categories,
            'search' => $search,
            'activeCategory' => $slug,
        ]);
    }

    /** Full notice page. Drafts return 404 for the public. */
    public function show(Notice $notice)
    {
        abort_unless(Notice::published()->whereKey($notice->id)->exists(), 404);

        $notice->load(['category', 'user']);

        $related = Notice::published()
            ->where('category_id', $notice->category_id)
            ->whereKeyNot($notice->id)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('notice', compact('notice', 'related'));
    }
}
