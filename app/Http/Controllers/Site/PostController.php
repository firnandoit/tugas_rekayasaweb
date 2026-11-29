<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $posts = Post::published()
            ->with('category')
            ->when($request->input('q'), function ($query, $term) {
                $query->where(fn ($inner) => $inner->where('title', 'like', "%{$term}%")
                    ->orWhere('excerpt', 'like', "%{$term}%")
                    ->orWhere('content', 'like', "%{$term}%"));
            })
            ->when($request->input('kategori'), fn ($query, $slug) => $query->whereHas('category', fn ($category) => $category->where('slug', $slug)))
            ->when($request->input('tag'), fn ($query, $slug) => $query->whereHas('tags', fn ($tag) => $tag->where('slug', $slug)))
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        $categories = Category::withCount(['posts' => fn ($query) => $query->published()])->orderBy('name')->get();
        $popular = Post::published()->orderByDesc('views')->take(5)->get();
        $tags = Tag::withCount('posts')->orderByDesc('posts_count')->take(15)->get();

        return view('berita.index', compact('posts', 'categories', 'popular', 'tags'));
    }

    public function show(Post $post): View
    {
        abort_unless($post->status === 'published' && $post->published_at?->isPast(), 404);

        $post->increment('views');

        $related = Post::published()
            ->where('id', '!=', $post->id)
            ->when($post->category_id, fn ($query) => $query->where('category_id', $post->category_id))
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('berita.show', compact('post', 'related'));
    }
}
