<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SanitizeInput
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $input = $request->all();

        // Recursively clean the input array
        array_walk_recursive($input, function (&$val) {
            if (is_string($val)) {
                // Strip tags, except safe markup if needed, or fully escape it
                // htmlspecialchars prevents XSS by converting special characters to HTML entities
                $val = strip_tags($val);
                $val = htmlspecialchars($val, ENT_QUOTES, 'UTF-8');
            }
        });

        // Replace the request input with the sanitized input
        $request->merge($input);

        return $next($request);
    }
}
