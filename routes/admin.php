<?php

use App\Http\Controllers\Admin\AchievementController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DownloadController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\ExtracurricularController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\PpdbPeriodController;
use App\Http\Controllers\Admin\PpdbRegistrationController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UploadController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'active'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard')->middleware('can:dashboard.view');

    $crud = [
        'posts' => [PostController::class, 'post'],
        'categories' => [CategoryController::class, 'category'],
        'pages' => [PageController::class, 'page'],
        'sliders' => [SliderController::class, 'slider'],
        'menus' => [MenuController::class, 'menu'],
        'announcements' => [AnnouncementController::class, 'announcement'],
        'events' => [EventController::class, 'event'],
        'teachers' => [TeacherController::class, 'teacher'],
        'programs' => [ProgramController::class, 'program'],
        'extracurriculars' => [ExtracurricularController::class, 'extracurricular'],
        'facilities' => [FacilityController::class, 'facility'],
        'achievements' => [AchievementController::class, 'achievement'],
        'testimonials' => [TestimonialController::class, 'testimonial'],
        'galleries' => [GalleryController::class, 'gallery'],
        'downloads' => [DownloadController::class, 'download'],
        'partners' => [PartnerController::class, 'partner'],
        'ppdb-periods' => [PpdbPeriodController::class, 'ppdb'],
    ];

    foreach ($crud as $uri => [$controller, $permission]) {
        Route::get($uri, [$controller, 'index'])->name($uri.'.index')->middleware('can:'.$permission.'.view');
        Route::get($uri.'/create', [$controller, 'create'])->name($uri.'.create')->middleware('can:'.$permission.'.create');
        Route::post($uri, [$controller, 'store'])->name($uri.'.store')->middleware('can:'.$permission.'.create');
        Route::get($uri.'/{id}/edit', [$controller, 'edit'])->name($uri.'.edit')->middleware('can:'.$permission.'.edit');
        Route::put($uri.'/{id}', [$controller, 'update'])->name($uri.'.update')->middleware('can:'.$permission.'.edit');
        Route::delete($uri.'/{id}', [$controller, 'destroy'])->name($uri.'.destroy')->middleware('can:'.$permission.'.delete');
    }

    Route::get('galleries/{id}/items', [GalleryController::class, 'items'])->name('galleries.items')->middleware('can:gallery.edit');
    Route::post('galleries/{id}/items', [GalleryController::class, 'storeItems'])->name('galleries.items.store')->middleware('can:gallery.edit');
    Route::delete('galleries/items/{itemId}', [GalleryController::class, 'destroyItem'])->name('galleries.items.destroy')->middleware('can:gallery.delete');

    Route::post('upload/image', [UploadController::class, 'image'])->name('upload.image');

    Route::get('settings', [SettingController::class, 'index'])->name('settings.index')->middleware('can:setting.update');
    Route::post('settings/{group}', [SettingController::class, 'update'])->name('settings.update')->middleware('can:setting.update');

    Route::get('users', [UserController::class, 'index'])->name('users.index')->middleware('can:user.view');
    Route::get('users/create', [UserController::class, 'create'])->name('users.create')->middleware('can:user.create');
    Route::post('users', [UserController::class, 'store'])->name('users.store')->middleware('can:user.create');
    Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit')->middleware('can:user.edit');
    Route::put('users/{user}', [UserController::class, 'update'])->name('users.update')->middleware('can:user.edit');
    Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy')->middleware('can:user.delete');

    Route::get('roles', [RoleController::class, 'index'])->name('roles.index')->middleware('can:role.view');
    Route::get('roles/create', [RoleController::class, 'create'])->name('roles.create')->middleware('can:role.create');
    Route::post('roles', [RoleController::class, 'store'])->name('roles.store')->middleware('can:role.create');
    Route::get('roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit')->middleware('can:role.edit');
    Route::put('roles/{role}', [RoleController::class, 'update'])->name('roles.update')->middleware('can:role.edit');
    Route::delete('roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy')->middleware('can:role.delete');

    Route::get('messages', [ContactMessageController::class, 'index'])->name('messages.index')->middleware('can:message.view');
    Route::get('messages/{message}', [ContactMessageController::class, 'show'])->name('messages.show')->middleware('can:message.view');
    Route::delete('messages/{message}', [ContactMessageController::class, 'destroy'])->name('messages.destroy')->middleware('can:message.delete');

    Route::get('ppdb-registrations', [PpdbRegistrationController::class, 'index'])->name('ppdb-registrations.index')->middleware('can:ppdb.view');
    Route::get('ppdb-registrations/export', [PpdbRegistrationController::class, 'export'])->name('ppdb-registrations.export')->middleware('can:ppdb.view');
    Route::get('ppdb-registrations/{registration}', [PpdbRegistrationController::class, 'show'])->name('ppdb-registrations.show')->middleware('can:ppdb.view');
    Route::put('ppdb-registrations/{registration}', [PpdbRegistrationController::class, 'update'])->name('ppdb-registrations.update')->middleware('can:ppdb.edit');
    Route::delete('ppdb-registrations/{registration}', [PpdbRegistrationController::class, 'destroy'])->name('ppdb-registrations.destroy')->middleware('can:ppdb.delete');

    Route::get('activity', [ActivityLogController::class, 'index'])->name('activity.index')->middleware('can:activity.view');
});
