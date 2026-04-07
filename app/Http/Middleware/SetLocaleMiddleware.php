<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Detect locale from URL prefix (first segment)
        $firstSegment = $request->segment(1);
        $supportedLocales = ['it', 'en', 'es', 'fr', 'de'];

        if ($firstSegment && in_array($firstSegment, $supportedLocales)) {
            App::setLocale($firstSegment);
            session(['locale' => $firstSegment]);
        } elseif (session()->has('locale')) {
            App::setLocale(session()->get('locale'));
        }

        return $next($request);
    }
}
