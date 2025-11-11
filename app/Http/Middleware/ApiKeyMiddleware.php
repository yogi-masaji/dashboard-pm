<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiKeyMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->header('X-API-KEY');
        $validApiKey = env('API_KEY');

        if (!$apiKey) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. API Key tidak ditemukan.'
            ], 401);
        }

        if ($apiKey !== $validApiKey) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. API Key tidak valid.'
            ], 401);
        }

        return $next($request);
    }
}
