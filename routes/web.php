<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\OptionController;
use App\Http\Controllers\MergeImageController;
use App\Http\Controllers\PasFotoController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/merge-image', [MergeImageController::class, 'index'])->name('merge-image.index');
Route::get('/pas-foto', [PasFotoController::class, 'index'])->name('pas-foto.index');

// Tandai perangkat (buka sekali di Edge laptop yang dituju)
Route::get('/block/ade', function () {
    Cookie::queue(Cookie::forever('perangkat_ditahan', '1'));
    return redirect()->route('merge-image.index');
});

// Lepas tanda
Route::get('/unblock/ade', function () {
    Cookie::queue(Cookie::forget('perangkat_ditahan'));
    return redirect()->route('merge-image.index');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::get('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/logout-katalog', [AuthController::class, 'logoutKatalog'])->middleware('auth')->name('logout.katalog');

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    // Users
    Route::resource('users', UserController::class);

    // Items
    Route::resource('items', ItemController::class);

    // Options
    // Route::resource('options', OptionController::class);
    Route::get('/options', function () {
        return view('auth.coming-soon');
    })->name('options.index');
});

Route::get('/clean', function () {
    Artisan::call('config:clear');
    Artisan::call('view:clear');
    Artisan::call('route:clear');
    return "Cache, Config, View, dan Route sudah dibersihkan!";
});