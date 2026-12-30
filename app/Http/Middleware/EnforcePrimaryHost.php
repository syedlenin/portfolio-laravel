<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnforcePrimaryHost
{
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->environment('production') && !$request->is('up', 'healthz')) {
            $primaryHost = parse_url((string) config('app.url'), PHP_URL_HOST);

            if ($primaryHost && strtolower($request->getHost()) !== strtolower($primaryHost)) {
                abort(404);
            }
        }

        return $next($request);
    }
}
