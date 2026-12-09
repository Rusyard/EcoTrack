<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');           // Temuan 2
        $response->headers->set('X-Content-Type-Options', 'nosniff');       // Temuan 7
        $response->headers->set('Content-Security-Policy-Report-Only',      // Temuan 3 (tahap uji)
            "default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; frame-ancestors 'self'");
        $response->headers->remove('X-Powered-By');                         // Temuan 6

    return $response;
    }
}
