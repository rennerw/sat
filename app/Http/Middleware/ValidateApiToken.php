<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Laravel\Passport\TransientToken;

class ValidateApiToken
{
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->environment('testing')) {
            return $next($request);
        }

        if( !$request->user()->guard(['web']) )
            if (!$request->user() || !$request->user()->token()) {
                return response()->json([
                    'error' => 'Unauthenticated',
                ], 401);
            }

        $token = $request->user()->token();
        
        
        $expiration = ($token instanceof \Laravel\Passport\TransientToken) 
        ? now()->addMinutes(config('session.lifetime')) 
        : $token->expires_at;

        if ($expiration && $expiration->isPast()) {
            return response()->json([
                'error' => 'Token expired',
            ], 401);
        }

        return $next($request);
    }
}