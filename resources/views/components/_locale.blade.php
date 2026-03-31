@php
    // Mapping dei codici lingua ai codici nazione per le bandiere
    $countryCode =
        [
            'it' => 'it',
            'en' => 'gb',
            'es' => 'es',
            'fr' => 'fr',
            'de' => 'de', 
        ][$lang] ?? $lang;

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
    $localizedUrl = url($lang . ($pathWithoutLocale ? '/' . $pathWithoutLocale : ''));
@endphp

<a href="{{ $localizedUrl }}" class="d-inline mx-1" title="{{ strtoupper($lang) }}">
    <img src="https://flagcdn.com/w40/{{ $countryCode }}.png" alt="{{ $lang }}" width="28"
        class="rounded shadow-sm flag-hover">
</a>
