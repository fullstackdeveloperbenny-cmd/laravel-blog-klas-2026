<?php

declare(strict_types=1);

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $posts = Post::query()
            ->with(['user', 'categories', 'media'])
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->search($request->input('q', ''))
            ->latest('published_at')
            ->paginate(12)
            ->withQueryString();

        return view('frontend.posts.index', [
            'posts' => $posts,
            'q' => $request->input('q', ''),
        ]);
    }

    public function show(Post $post): View
    {
        // Drafts zijn NIET toegankelijk voor het publiek
        abort_unless($post->is_published, 404);

        // Eager load alle relaties die de detailpagina nodig heeft
        $post->load(['user', 'categories', 'media']);

        return view('frontend.posts.show', [
            'post' => $post,
        ]);
    }
}
