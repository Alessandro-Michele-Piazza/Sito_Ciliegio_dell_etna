<?php

use Illuminate\Support\Facades\Route;

if (!function_exists('localized_route')) {
    /**
     * Generate a URL to a localized route.
     *
     * Uses per-locale named routes: localized.{locale}.{name}
     * Example: localized_route('contatti') → /it/contatti (IT), /en/contact (EN)
     */
    function localized_route(string $name, mixed $parameters = [], bool $absolute = true): string
    {
        $locale = app()->getLocale();
        $localizedName = "localized.{$locale}.{$name}";

        if (Route::has($localizedName)) {
            return route($localizedName, (array) $parameters, $absolute);
        }

        // Fallback: try Italian version
        $italianName = "localized.it.{$name}";
        if (Route::has($italianName)) {
            return route($italianName, (array) $parameters, $absolute);
        }

        // Fallback to non-localized route
        return route($name, $parameters, $absolute);
    }
}

if (!function_exists('localized_route_for')) {
    /**
     * Generate a URL to a localized route for a SPECIFIC locale.
     *
     * Used by hreflang tags and language switchers.
     * Example: localized_route_for('en', 'contatti') → /en/contact
     */
    function localized_route_for(string $locale, string $name, mixed $parameters = [], bool $absolute = true): string
    {
        $localizedName = "localized.{$locale}.{$name}";

        if (Route::has($localizedName)) {
            return route($localizedName, (array) $parameters, $absolute);
        }

        // Fallback: try Italian version
        $italianName = "localized.it.{$name}";
        if (Route::has($italianName)) {
            return route($italianName, (array) $parameters, $absolute);
        }

        return route($name, $parameters, $absolute);
    }
}

if (!function_exists('current_route_base_name')) {
    /**
     * Get the base route name (without locale prefix) from the current route.
     *
     * Example: "localized.en.contatti" → "contatti"
     */
    function current_route_base_name(): ?string
    {
        $currentRoute = Route::currentRouteName();
        if (!$currentRoute) {
            return null;
        }

        // Strip "localized.{locale}." prefix
        if (preg_match('/^localized\.[a-z]{2}\.(.+)$/', $currentRoute, $matches)) {
            return $matches[1];
        }

        return $currentRoute;
    }
}
