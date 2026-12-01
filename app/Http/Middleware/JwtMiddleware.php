<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\JwtException;
use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class JwtMiddleware
{
    public function __construct(private readonly JwtService $jwtService)
    {
    }

    /**
     * Week 11 - Task 02: Verifikasi header "Authorization: Bearer <token>"
     * untuk memproteksi endpoint REST API.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $authorization = $request->header('Authorization', '');

        if (!is_string($authorization) || !preg_match('/^Bearer\s+(\S+)$/i', trim($authorization), $matches)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized',
            ], 401);
        }

        $token = $matches[1];

        try {
            $payload = $this->jwtService->verifyToken($token);
        } catch (JwtException $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 401);
        }

        $user = User::find($payload['sub']);

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Token invalid',
            ], 401);
        }

        Auth::setUser($user);
        $request->setUserResolver(static fn () => $user);
        $request->attributes->set('jwt_payload', $payload);

        return $next($request);
    }
}

