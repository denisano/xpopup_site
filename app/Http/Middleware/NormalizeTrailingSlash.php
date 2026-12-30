<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * 301-редирект для GET-запросов с лишним слешем в конце пути
 * (/examples/media/ -> /examples/media), чтобы не плодить дубли URL.
 */
class NormalizeTrailingSlash
{
    public function handle(Request $request, Closure $next): Response
    {
        $path = $request->getPathInfo();

        if (($request->isMethod('GET') || $request->isMethod('HEAD')) && $path !== '/' && str_ends_with($path, '/')) {
            $target = rtrim($path, '/');
            if ($target === '') {
                $target = '/';
            }
            $query = $request->getQueryString();

            return redirect($target.($query ? '?'.$query : ''), 301);
        }

        return $next($request);
    }
}
