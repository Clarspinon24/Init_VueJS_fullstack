<?php

namespace App\Http\Controllers;

use App\Models\Track;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class TrackController extends Controller
{
    public function index()
    {
        $tracks = Track::where('display', true)->get();

        return Inertia::render('Tracks/index', [
            'tracks' => $tracks,
        ]);
    }

    public function create()
    {
        return Inertia::render('Tracks/create');
    }

    public function store(Request $request){
        $request->validate([
            'title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'music' => 'required|file|mimes:mp3,wav|max:20000',
            'image' => 'nullable|image|max:20000',
        ]);

        $uuid = 'trk-' . Str::uuid();
        $musicExtension = $request->music->extension();
        $imageExtension = $request->image->extension();
        $musicPath = request()->file('music')->storeAs('tracks/musics', $uuid . '.' . $musicExtension);
        $imagePath = request()->file('image')->storeAs('tracks/images', $uuid . '.' . $imageExtension );

        Track::create([
            'uuid' => $uuid,
            'title' => $request->title,
            'artist' => $request->artist,
            'music' => $musicPath,
            'image' => $imagePath,
        ]);

        return redirect()->route('tracks.index');
    }

    public function edit(Track $track){
        return Inertia::render('Tracks/edit' , [
            'track' => $track,
        ]);
    }

    public function update(Track $track, Request $request){
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'artist' => ['required', 'string', 'max:255'],
        ]);

        $track->title = $request->title;
        $track->artist = $request->artist;
        $track->save();

        return redirect()->route('tracks.index');
    }

    public function destroy(Track $track){
        $track->delete();
        return redirect()->route('tracks.index');
    }
}