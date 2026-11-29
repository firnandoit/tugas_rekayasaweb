<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $pages = Page::published()->get();
        $posts = Post::published()->latest('published_at')->get();
        $galleries = Gallery::all();

        return response()
            ->view('sitemap', compact('pages', 'posts', 'galleries'))
            ->header('Content-Type', 'text/xml');
    }
}
