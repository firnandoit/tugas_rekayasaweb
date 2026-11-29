<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Announcement;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Slider;
use App\Models\Teacher;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $sliders = Slider::active()->get();
        $posts = Post::published()->with('category')->latest('published_at')->take(3)->get();
        $announcements = Announcement::latest()->take(3)->get();
        $events = Event::where('start_at', '>=', now())->orderBy('start_at')->take(3)->get();
        $teachers = Teacher::active()->take(4)->get();
        $galleries = Gallery::withCount('items')->latest()->take(3)->get();
        $achievements = Achievement::orderByDesc('year')->take(4)->get();
        $testimonials = Testimonial::latest()->take(3)->get();
        $partners = Partner::orderBy('name')->get();

        return view('home', compact(
            'sliders', 'posts', 'announcements', 'events', 'teachers',
            'galleries', 'achievements', 'testimonials', 'partners'
        ));
    }
}
