<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogApiRequest
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    // public function handle(Request $request, Closure $next): Response
    // {
    //     return $next($request);
    // }
    public function handle($request, Closure $next)
{
    \Log::info('API Request:', [
        'ip' => $request->ip(),
        'method' => $request->method(),
        'url' => $request->fullUrl(),
        'user_id' => optional($request->user())->id,
    ]);

    return $next($request);
}

}
