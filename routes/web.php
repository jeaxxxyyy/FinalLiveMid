<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\User\Table as UserTable;
use App\Livewire\Post\Table as PostTable;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
|
*/

// Redirect root URL ("/") to dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Dashboard page
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// Livewire routes
Route::get('/users', UserTable::class)->name('users.index');
Route::get('/posts', PostTable::class)->name('posts.index');

// Settings (only for authenticated users)
Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
});

require __DIR__ . '/auth.php';
