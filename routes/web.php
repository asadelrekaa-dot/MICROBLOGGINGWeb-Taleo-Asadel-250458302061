<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Livewire Pages
|--------------------------------------------------------------------------
*/
use App\Livewire\Pages\Admin\Dashboard as AdminDashboard;
use App\Livewire\Pages\User\Dashboard as UserDashboard;
use App\Livewire\Pages\Admin\ReportedUsers;
use App\Livewire\Pages\User\MyPost;
use App\Livewire\Pages\User\MyBookmark;

use App\Livewire\Pages\Admin\CheckUserStats;
use App\Livewire\Pages\User\FollowingPosts;

use Illuminate\Support\Str;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

Route::get('/privacy-policy', function () {
    $markdown = file_get_contents(resource_path('markdown/policy.md'));

    $markdown = str_replace(
        ':tanggal',
        now()->translatedFormat('d F Y'),
        $markdown
    );

    return view('policy', [
        'content' => Str::markdown($markdown),
    ]);
})->name('policy');

Route::get('/terms-of-service', function () {
    $markdown = file_get_contents(resource_path('markdown/terms.md'));

    $markdown = str_replace(
        ':tanggal',
        now()->translatedFormat('d F Y'),
        $markdown
    );

    return view('terms', [
        'content' => Str::markdown($markdown),
    ]);
})->name('terms');

Route::get('/learn-more', function () {
    $markdown = file_get_contents(resource_path('markdown/learn-more.md'));
    return view('learn-more', [
        'content' => Str::markdown($markdown),
    ]);
})->name('learn-more');

/*
|--------------------------------------------------------------------------
| Authenticated & Verified
|--------------------------------------------------------------------------
*/
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Admin Routes (Livewire)
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin')->group(function () {

        Route::get('/admin', AdminDashboard::class)
            ->name('admin.dashboard');

        Route::get('/admin/reported-users', ReportedUsers::class)
            ->name('admin.reported-users');

        Route::get('/admin/check-user-stats', CheckUserStats::class)
            ->name('admin.check-user-stats');
    });

    /*
    |--------------------------------------------------------------------------
    | (Optional) User Dashboard
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', UserDashboard::class)->name('user.dashboard');
    Route::get('/my-posts', MyPost::class)->name('user.my-posts');
    Route::get('/my-bookmarks', MyBookmark::class)->name('user.my-bookmarks');
    Route::get('/following', FollowingPosts::class)->name('user.following');
});
