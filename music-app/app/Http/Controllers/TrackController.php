<?php

namespace App\Http\Controllers;

use App\Models\Track;
use Inertia\Inertia;

class TrackController extends Controller
{
    public function index()
    {
        $tracks = Track::latest()->get();

        return Inertia::render('Tracks/Index.vue', [
            'tracks' => $tracks,
        ]);
    }
}