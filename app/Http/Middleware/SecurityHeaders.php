<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Menambahkan header keamanan untuk mengatasi alert OWASP ZAP
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN'); // Mengatasi Missing Anti-clickjacking
        $response->headers->set('X-Content-Type-Options', 'nosniff'); // Mengatasi X-Content-Type-Options Missing

        return $response;
    }
}