<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\View\View;

class PageController extends Controller
{
    public function show(Page $page): View
    {
        abort_unless($page->is_published, 404);

        $pages = Page::published()->orderBy('title')->get();

        return view('profil.show', compact('page', 'pages'));
    }
}
