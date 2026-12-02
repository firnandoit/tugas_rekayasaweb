<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Site\ContactController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\PageController;
use App\Http\Controllers\Site\PostController;
use App\Http\Controllers\Site\PpdbController;
use App\Http\Controllers\Site\ProfileController as SiteProfileController;
use App\Http\Controllers\Site\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/profil/{page:slug}', [PageController::class, 'show'])->name('profil.show');

Route::get('/berita', [PostController::class, 'index'])->name('berita.index');
Route::get('/berita/{post:slug}', [PostController::class, 'show'])->name('berita.show');

Route::get('/guru', [SiteProfileController::class, 'teachers'])->name('guru.index');
Route::get('/program', [SiteProfileController::class, 'programs'])->name('program.index');
Route::get('/ekstrakurikuler', [SiteProfileController::class, 'extracurriculars'])->name('ekstrakurikuler.index');
Route::get('/fasilitas', [SiteProfileController::class, 'facilities'])->name('fasilitas.index');
Route::get('/prestasi', [SiteProfileController::class, 'achievements'])->name('prestasi.index');

Route::get('/galeri', [SiteProfileController::class, 'galleries'])->name('galeri.index');
Route::get('/galeri/{gallery:slug}', [SiteProfileController::class, 'gallery'])->name('galeri.show');

Route::get('/unduhan', [SiteProfileController::class, 'downloads'])->name('unduhan.index');
Route::get('/unduhan/{download}/download', [SiteProfileController::class, 'download'])->name('unduhan.download');

Route::get('/pengumuman', [SiteProfileController::class, 'announcements'])->name('pengumuman.index');
Route::get('/pengumuman/{announcement}', [SiteProfileController::class, 'announcement'])->name('pengumuman.show');

Route::get('/agenda', [SiteProfileController::class, 'events'])->name('agenda.index');
Route::get('/agenda/{event}', [SiteProfileController::class, 'event'])->name('agenda.show');

Route::get('/ppdb', [PpdbController::class, 'index'])->name('ppdb.index');
Route::get('/ppdb/cek-nisn', [PpdbController::class, 'checkNisn'])->name('ppdb.cek-nisn');
Route::get('/ppdb/status', [PpdbController::class, 'status'])->name('ppdb.status');
Route::get('/ppdb/cek', [PpdbController::class, 'status'])->name('ppdb.check');
Route::post('/ppdb', [PpdbController::class, 'store'])->name('ppdb.store');
Route::get('/ppdb/sukses/{no}', [PpdbController::class, 'success'])->name('ppdb.success');

Route::get('/kontak', [ContactController::class, 'index'])->name('kontak.index');
Route::post('/kontak', [ContactController::class, 'store'])->name('kontak.store');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'active'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
