<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrailingSlashRedirect
{
    /**
     * Page paths whose canonical URL ends with a trailing slash.
     * Requests to one of these paths without the slash get a 301
     * to the slash version, query string preserved.
     */
    private const PAGE_PATHS = [
        'weekly-competitor-report',
        'competitor-analysis-services',
        'competitor-analysis-cost',
        'competitor-report-template',
        'sample-report',
        'pricing',
        'faq',
        'alternatives',
        'privacy-policy',
        'contact',
        'about',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $path = $request->path();

        if ($request->isMethod('get')
            && in_array($path, self::PAGE_PATHS, true)
            && ! str_ends_with($request->getRequestUri(), '/')
        ) {
            $url = $request->url() . '/';
            $query = $request->getQueryString();

            if ($query !== null && $query !== '') {
                $url .= '?' . $query;
            }

            return redirect($url, 301);
        }

        return $next($request);
    }
}
