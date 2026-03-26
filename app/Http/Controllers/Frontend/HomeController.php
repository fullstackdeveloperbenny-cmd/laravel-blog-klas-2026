<?php

declare(strict_types=1);

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\View\View;

class HomeController extends Controller
{
    // Hoeveel slides de slider toont
    private const SLIDER_COUNT = 5;

    public function index(): View
    {
        // ── SLIDER ──────────────────────────────────────────────────────────
        // Stap 1: haal de featured posts op (max SLIDER_COUNT)
        $featuredPosts = Post::query()
            ->with(['categories', 'media'])
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('is_featured', true)
            ->latest('published_at')
            ->take(self::SLIDER_COUNT)
            ->get();

        // Stap 2: als er te weinig featured posts zijn, vul aan met recente posts
        // We sluiten al opgehaalde featured posts uit via whereNotIn
        $shortage = self::SLIDER_COUNT - $featuredPosts->count();

        if ($shortage > 0) {
            $fillerPosts = Post::query()
                ->with(['categories', 'media'])
                ->where('is_published', true)
                ->whereNotNull('published_at')
                ->whereNotIn('id', $featuredPosts->pluck('id'))
                ->latest('published_at')
                ->take($shortage)
                ->get();

            // Samenvoegen: featured posts eerst, daarna de aanvulling
            $featuredPosts = $featuredPosts->merge($fillerPosts);
        }

        // ── OVERIGE SECTIES ─────────────────────────────────────────────────
        $latestPosts = Post::query()
            ->with(['user', 'categories', 'media'])
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->take(8)
            ->get();

        $categoryPosts = Post::query()
            ->with(['user', 'categories', 'media'])
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->skip(4)
            ->take(10)
            ->get();

        $videoPosts = Post::query()
            ->with(['user', 'categories', 'media'])
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->skip(8)
            ->take(8)
            ->get();

        $editorialPosts = Post::query()
            ->with(['user', 'categories', 'media'])
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->skip(16)
            ->take(4)
            ->get();

        // ── CATEGORIEËN SIDEBAR ─────────────────────────────────────────────
        $categories = Category::query()
            ->withCount([
                'posts' => function ($query) {
                    $query->where('is_published', true)
                        ->whereNotNull('published_at');
                },
            ])
            ->having('posts_count', '>', 0)
            ->orderByDesc('posts_count')
            ->take(6)
            ->get();

        return view('frontend.home', [
            'featuredPosts' => $featuredPosts,
            'latestPosts' => $latestPosts,
            'categoryPosts' => $categoryPosts,
            'videoPosts' => $videoPosts,
            'editorialPosts' => $editorialPosts,
            'categories' => $categories,
        ]);
    }
}
