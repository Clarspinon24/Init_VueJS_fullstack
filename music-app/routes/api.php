<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/playlists', function (Request $request) {
    $playlists = $request->user()
        ->playlists()
        ->with('tracks')
        ->get();

    return response()->json([
        'playlists' => $playlists,
    ]);
})->middleware('api.key');