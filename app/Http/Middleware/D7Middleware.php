<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class D7Middleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Expected token (you can also fetch this from .env or DB)
        $expectedToken = env('API_ACCESS_TOKEN', 'developerschoice');
        // Check token in header
        $token = $request->header('api-token');

        if (!$token || $token !== $expectedToken) {
            return response()->json([
                'status' => 401,
                'message' => 'Invalid or missing API token.',
            ], 401);
        }

        return $next($request);
    }
    
}
