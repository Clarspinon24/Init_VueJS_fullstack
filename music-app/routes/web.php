<?php

use App\Http\Controllers\TrackController;
use App\Http\Middleware\IsAdmin;
use App\Http\Controllers\PlaylistController;
use App\Http\Controllers\ApiKeyController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Jetstream\Http\Controllers\Inertia\ApiTokenController as JetstreamApiTokenController;

Route::get('/', function () {
    return Inertia::render('Home');
})->name('home');

Route::get('/tracks', [TrackController::class, 'index'])->name('tracks.index');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');
    
    Route::resource('playlists', PlaylistController::class);
    Route::prefix('tracks')->name('tracks.')->middleware('admin')->group(function(){
        Route::post('/', [TrackController::class, 'store'])->name('store');
        Route::get('/create', [TrackController::class, 'create'])->name('create');
        Route::get('/{track}/edit', [TrackController::class, 'edit'])->name('edit');
        Route::put('/{track}', [TrackController::class, 'update'])->name('update');
        Route::delete('/{track}', [TrackController::class, 'destroy'])->name('destroy');
    });

});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('api-keys', ApiKeyController::class)
    ->parameters(['api-keys' => 'apiKey']);
});