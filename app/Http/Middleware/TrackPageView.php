<?php

namespace App\Http\Middleware;

use App\Models\PageView;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackPageView
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->isMethod('get') && ! $request->user() && $response->getStatusCode() === 200) {
            PageView::create([
                'path' => $request->path() === '/' ? '/' : '/'.$request->path(),
                'session_id' => $request->session()->getId(),
                'referrer' => $request->headers->get('referer'),
            ]);
        }

        return $response;
    }
}
