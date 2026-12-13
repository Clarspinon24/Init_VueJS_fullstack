<?php

namespace App\Http\Middleware;

use App\Models\ApiKey;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateWithApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $providedKey = $request->header('x-api-key');

        if (! is_string($providedKey) || $providedKey === '') {
            return response()->json([
                'message' => 'Header x-api-key manquant.',
            ], 401);
        }

        $hashedKey = hash('sha256', $providedKey);

        $apiKey = ApiKey::with('user')->where('key', $hashedKey)->first();

        if (! $apiKey || ! hash_equals($apiKey->key, $hashedKey) || ! $apiKey->user) {
            return response()->json([
                'message' => 'Clé API invalide.',
            ], 401);
        }

        Auth::setUser($apiKey->user);
        $request->setUserResolver(fn () => $apiKey->user);

        return $next($request);
    }
}
