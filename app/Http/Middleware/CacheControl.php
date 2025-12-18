<?php

namespace App\Http\Middleware;

use Closure;

class CacheControl
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        // Apply caching headers to static assets
        if ($response->isSuccessful() && $request->isMethod('get') && $this->isStaticAsset($request)) {
            $response->header('Cache-Control', 'public, max-age=2592000'); // 30 days
        }

        return $response;
    }

    protected function isStaticAsset($request)
    {
        $staticExtensions = ['jpg', 'jpeg', 'png', 'gif', 'ico', 'css', 'js', 'svg', 'woff', 'woff2', 'eot', 'ttf', 'otf'];

        $extension = pathinfo($request->getRequestUri(), PATHINFO_EXTENSION);

        return in_array($extension, $staticExtensions);
    }
}
