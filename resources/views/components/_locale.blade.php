@php
    // Mapping dei codici lingua ai codici nazione per le bandiere
    $countryMap = [
        'it' => 'it',
        'en' => 'gb',
        'es' => 'es',
        'fr' => 'fr',
        'de' => 'de',
    ];
    $langKey = isset($lang) ? (string) $lang : '';
    $countryCode = $countryMap[$langKey] ?? $langKey;

    // Calcola l'URL localizzato: rimuove il prefisso lingua corrente e aggiunge il nuovo
    $path = request()->path();
    $pathWithoutLocale = $path;
    foreach (['it', 'en', 'es', 'fr', 'de'] as $loc) {
        if (str_starts_with($path, $loc . '/')) {
            $pathWithoutLocale = substr($path, strlen($loc) + 1);
            break;
        } elseif ($path === $loc) {
            $pathWithoutLocale = '';
            break;
        }
    }
    $localizedUrl = url($langKey . ($pathWithoutLocale ? '/' . $pathWithoutLocale : ''));
@endphp

<a href="{{ $localizedUrl }}" class="d-inline mx-1" title="{{ strtoupper($langKey) }}">
    <img src="https://flagcdn.com/w40/{{ $countryCode }}.png" alt="{{ $langKey }}" width="28" height="21"
        loading="lazy" decoding="async" class="rounded shadow-sm flag-hover">
</a>
