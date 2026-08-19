<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\ResourceItemController;
use App\Http\Controllers\Admin\GalleryItemController;
use App\Http\Controllers\Admin\EventItemController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SettingsController;
use App\Models\Post;

/*
|--------------------------------------------------------------------------
| Public Website
|--------------------------------------------------------------------------
*/

Route::view('/', 'welcome')->name('home');

Route::post('/contact-message', [\App\Http\Controllers\ContactMessageController::class, 'store']);

Route::get('/api/posts', function () {
    return response()->json(
        Post::query()
            ->where('status', 'published')
            ->latest('published_at')
            ->latest()
            ->get()
            ->map(fn ($post) => [
                'id' => $post->id,
                'title' => $post->title,
                'slug' => $post->slug,
                'excerpt' => $post->excerpt,
                'body' => $post->body,
                'category' => $post->category,
                'published_at' => $post->published_at?->toDateTimeString(),
                'featured_image' => $post->featured_image
                    ? asset('storage/' . $post->featured_image)
                    : null,
            ])
    );
});

/*
|--------------------------------------------------------------------------
| Admin Authentication
|--------------------------------------------------------------------------
*/

Route::get('/admin/create-user', [AdminController::class, 'createAdminUser']);

Route::get('/admin/login', [AdminController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminController::class, 'login'])
    ->name('admin.login.submit');

/*
|--------------------------------------------------------------------------
| Protected Admin Area
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    Route::resource('admin/resources', ResourceItemController::class)
        ->except(['show', 'create', 'edit'])
        ->names('admin.resources');

    Route::resource('admin/gallery', GalleryItemController::class)
        ->except(['show', 'create', 'edit'])
        ->names('admin.gallery');

    Route::resource('admin/events', EventItemController::class)
        ->except(['show', 'create', 'edit'])
        ->names('admin.events');

    Route::get('/admin/contact-messages', [\App\Http\Controllers\ContactMessageController::class, 'index'])
        ->name('admin.contact-messages');

    Route::resource('admin/users', UserController::class)
        ->except(['show', 'create', 'edit'])
        ->names('admin.users');

    Route::get('/admin/settings', [SettingsController::class, 'index'])
        ->name('admin.settings.index');

    Route::post('/admin/settings', [SettingsController::class, 'update'])
        ->name('admin.settings.update');

    /*
    |--------------------------------------------------------------------------
    | Blog & News
    |--------------------------------------------------------------------------
    */

    Route::resource('posts', PostController::class);

    /*
    |--------------------------------------------------------------------------
    | Media Library
    |--------------------------------------------------------------------------
    */

    Route::resource('media', MediaController::class);

    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    Route::post('/admin/logout', [AdminController::class, 'logout'])
        ->name('admin.logout');
});

Route::fallback(function () {
    return view('welcome');
});