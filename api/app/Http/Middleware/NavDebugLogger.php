<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class NavDebugLogger
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $start = microtime(true);

        $isTravelerWebGet = $request->isMethod('GET')
            && ! $request->expectsJson()
            && $request->user()?->isTraveler();

        if (! $isTravelerWebGet) {
            return $next($request);
        }

        $requestId = (string) str()->uuid();

        Log::info('[NAV-DEBUG][REQ]', [
            'id' => $requestId,
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'path' => $request->path(),
            'route' => optional($request->route())->getName(),
            'host' => $request->getHost(),
            'referer' => $request->headers->get('referer'),
            'session_id' => optional($request->session())->getId(),
            'user_id' => $request->user()?->id,
        ]);

        $response = $next($request);

        Log::info('[NAV-DEBUG][RES]', [
            'id' => $requestId,
            'status' => $response->getStatusCode(),
            'location' => $response->headers->get('Location'),
            'duration_ms' => (int) round((microtime(true) - $start) * 1000),
        ]);

        return $response;
    }
}

