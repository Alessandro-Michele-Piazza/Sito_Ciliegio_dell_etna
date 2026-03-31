<?php

use Illuminate\Support\Facades\Route;

if (!function_exists('localized_route')) {
    /**
     * Generate a URL to a localized route.
     *
     * Automatically prepends the current locale prefix to the route.
     * Example: localized_route('contatti') → /it/contatti (when locale is 'it')
     */
    function localized_route(string $name, mixed $parameters = [], bool $absolute = true): string
    {
        $locale = app()->getLocale();
        $localizedName = 'localized.' . $name;

        if (Route::has($localizedName)) {
            return route($localizedName, array_merge(['locale' => $locale], (array) $parameters), $absolute);
        }

        // Fallback to non-localized route if the localized version doesn't exist
        return route($name, $parameters, $absolute);
    }
}
