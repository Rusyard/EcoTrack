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

       $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
       $response->headers->set('X-Content-Type-Options', 'nosniff');
       $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
       $response->headers->set(
    'Content-Security-Policy',
    "default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data: https://res.cloudinary.com; font-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'self'"
);
$response->headers->remove('X-Powered-By');                         // Temuan 6

    return $response;
    }
}
