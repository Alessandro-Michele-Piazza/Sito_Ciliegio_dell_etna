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
        // Se il locale è nel prefisso URL, usalo e salvalo in sessione
        $locale = $request->route('locale');
        if ($locale && in_array($locale, ['it', 'en', 'es', 'fr', 'de'])) {
            App::setLocale($locale);
            session(['locale' => $locale]);
            // Remove locale from route parameters so it doesn't interfere
            // with controller method parameter resolution (implicit model binding).
            $request->route()->forgetParameter('locale');
        } elseif (session()->has('locale')) {
            App::setLocale(session()->get('locale'));
        }

        return $next($request);
    }
}
