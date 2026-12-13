<?php

namespace App\Http\Controllers;

use App\Models\ApiKey;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ApiKeyController extends Controller
{
    public function index(Request $request)
    {
        $apikeys = $request->user()
            ->apiKeys()
            ->latest()
            ->get(['id', 'uuid', 'name', 'created_at']);

        return Inertia::render('ApiKeys/Index', [
            'apikeys' => $apikeys,
        ]);
    
    }

    public function create()
    {
        return Inertia::render('ApiKeys/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $Key = 'api_' . Str::random(40);
        $hashedKey = hash('sha256', $Key);

        $request->user()->apiKeys()->create([
            'uuid' => (string) Str::uuid(),
            'name' => $validated['name'],
            'key' => $hashedKey,
        ]);

        return redirect()
            ->route('api-keys.index')
            ->with('plainTextKey', $Key);
    }

        /**
     * Display the specified resource.
     */
    public function show(Playlist $playlist)
    {
        //
    }

    public function edit(Request $request, ApiKey $apiKey)
    {
    abort_unless($apiKey->user_id === $request->user()->id, 403);

    return Inertia::render('ApiKeys/Edit', [
        'apiKey' => $apiKey->only('uuid', 'name'),
    ]);
}

    public function update(Request $request, ApiKey $apiKey)
    {
        abort_unless($apiKey->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $apiKey->update([
            'name' => $validated['name'],
        ]);

        return redirect()->route('api-keys.index');
    }

    public function destroy(Request $request, ApiKey $apiKey)
    {
        abort_unless($apiKey->user_id === $request->user()->id, 403);

        $apiKey->delete();

        return redirect()->route('api-keys.index');
    }
}