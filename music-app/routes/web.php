<?php

use App\Http\Controllers\TrackController;
use App\Http\Controllers\PlaylistController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');
});

Route::prefix('tracks')->name('tracks.')->group(function(){
    Route::get('/', [TrackController::class, 'index'])->name('index');
    Route::post('/', [TrackController::class, 'store'])->name('store');
    Route::get('/create', [TrackController::class, 'create'])->name('create');
    Route::get('/{track}/edit', [TrackController::class, 'edit'])->name('edit');
    Route::put('/{track}', [TrackController::class, 'update'])->name('update');
    Route::delete('/{track}', [TrackController::class, 'destroy'])->name('destroy');
});

Route::resource('playlist', PlaylistController::class);