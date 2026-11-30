<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Announcement;
use App\Models\Download;
use App\Models\Event;
use App\Models\Extracurricular;
use App\Models\Facility;
use App\Models\Gallery;
use App\Models\Program;
use App\Models\Teacher;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Filesystem\FilesystemAdapter;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProfileController extends Controller
{
    public function teachers(): View
    {
        $teachers = Teacher::active()->get();

        return view('guru.index', compact('teachers'));
    }

    public function programs(): View
    {
        $programs = Program::orderBy('name')->get();

        return view('program.index', compact('programs'));
    }

    public function extracurriculars(): View
    {
        $extracurriculars = Extracurricular::orderBy('name')->get();

        return view('ekstrakurikuler.index', compact('extracurriculars'));
    }

    public function facilities(): View
    {
        $facilities = Facility::orderBy('name')->get();

        return view('fasilitas.index', compact('facilities'));
    }

    public function achievements(): View
    {
        $achievements = Achievement::orderByDesc('year')->get();

        return view('prestasi.index', compact('achievements'));
    }

    public function galleries(): View
    {
        $galleries = Gallery::withCount('items')->latest()->paginate(9);

        return view('galeri.index', compact('galleries'));
    }

    public function gallery(Gallery $gallery): View
    {
        $gallery->load('items');

        return view('galeri.show', compact('gallery'));
    }

    public function downloads(): View
    {
        $downloads = Download::latest()->paginate(15);

        return view('unduhan.index', compact('downloads'));
    }

    public function download(Download $download): StreamedResponse
    {
        /** @var FilesystemAdapter $disk */
        $path = Storage::disk('public')->path($download->file);

        abort_unless(file_exists($path), 404, 'Berkas tidak ditemukan.');

        $download->increment('download_count');

        $filename = str_replace(['/', '\\'], '-', $download->title) . '.' . pathinfo($download->file, PATHINFO_EXTENSION);

        return Storage::disk('public')->download($download->file, $filename);
    }

    public function announcements(): View
    {
        $announcements = Announcement::latest()->paginate(10);

        return view('pengumuman.index', compact('announcements'));
    }

    public function announcement(Announcement $announcement): View
    {
        return view('pengumuman.show', compact('announcement'));
    }

    public function events(): View
    {
        $events = Event::orderBy('start_at')->paginate(10);

        return view('agenda.index', compact('events'));
    }

    public function event(Event $event): View
    {
        return view('agenda.show', compact('event'));
    }
}
