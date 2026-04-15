<?php



namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class IdempotencyMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only apply to POST requests
        if (!$request->isMethod('POST')) {
            return $next($request);
        }

        $idempotencyKey = $request->header('X-Idempotency-Key') ?: $request->input('idempotency_key');

        if (!$idempotencyKey) {
            return $next($request);
        }

        $userId = $request->user()?->id ?: 'guest';
        $cacheKey = "idempotency_{$userId}_{$idempotencyKey}";

        // If we have a cached response for this key, return it
        if (Cache::has($cacheKey)) {
            $cached = Cache::get($cacheKey);
            
            return response($cached['content'], $cached['status'])
                ->withHeaders($cached['headers'])
                ->header('X-Idempotency-Cached', 'true');
        }

        $response = $next($request);

        if ($response->isSuccessful()) {
            Cache::put($cacheKey, [
                'content' => $response->getContent(),
                'status' => $response->getStatusCode(),
                'headers' => $response->headers->all(),
            ], 3600);
        }

        return $response;
    }
}
