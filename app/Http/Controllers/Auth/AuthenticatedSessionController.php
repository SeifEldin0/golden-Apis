<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): JsonResponse|Response
    {
        $user = $request->authenticate();

        if ($request->is('api/Auth/login') || $request->expectsJson()) {
            $token = $user->createToken('auth_token');
            $expiresAt = config('sanctum.expiration')
                ? now()->addMinutes((int) config('sanctum.expiration'))->toIso8601String()
                : now()->addDays(30)->toIso8601String();

            return response()->json([
                'status' => true,
                'isSuccess' => true,
                'message' => 'Login successful',
                'data' => [
                    'token' => $token->plainTextToken,
                    'expiresAt' => $expiresAt,
                    'tokenType' => 'Bearer',
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                    ],
                ],
            ]);
        }

        $request->session()->regenerate();

        return response()->noContent();
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): JsonResponse|Response
    {
        if ($request->is('api/Auth/logout')) {
            $request->user()?->tokens()->delete();

            return response()->json([
                'status' => true,
                'isSuccess' => true,
                'message' => 'Logged out successfully',
            ]);
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return response()->noContent();
    }
}
