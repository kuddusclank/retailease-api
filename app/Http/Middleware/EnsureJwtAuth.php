<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Symfony\Component\HttpFoundation\Response;

class EnsureJwtAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $authHeader = $request->header('Authorization');

        if (!$authHeader || !str_starts_with($authHeader, 'Bearer ')) {
            return response()->json(['message' => 'Unauthorized: Token not provided'], 401);
        }

        $jwt = substr($authHeader, 7); // Extract token part after 'Bearer '

        try {
            $key = new Key(env('JWT_SECRET'), 'HS256'); // Use JWT_SECRET from .env
            $decoded = JWT::decode($jwt, $key);

            // Attach user role and external_id to the request
            $request->attributes->add([
                'user_role' => $decoded->role,
                'external_id' => $decoded->sub, // Assuming 'sub' is the external_id
            ]);

        } catch (\Firebase\JWT\ExpiredException $e) {
            return response()->json(['message' => 'Unauthorized: Token expired'], 401);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Unauthorized: Invalid token', 'error' => $e->getMessage()], 401);
        }

        return $next($request);
    }
}
