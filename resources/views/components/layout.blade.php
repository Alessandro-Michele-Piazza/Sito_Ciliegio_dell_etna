@php
    $pageTitle = html_entity_decode($title ?? '');
    $pageDescription =
        $metaDescription ??
        __('ui.homepage_meta_description');
    $pageDescription = Str::limit(strip_tags($pageDescription), 160, '');

    $pageCanonical = $canonical ?? url()->current();

    $pageOgTitle = $ogTitle ?? ($post->title ?? 'Il Ciliegio dell\'Etna');
    $pageOgDescription = $ogDescription ?? ($post->content ?? $pageDescription);
    $pageOgDescription = Str::limit(strip_tags($pageOgDescription), 160, '');
    $pageOgImage =
        $ogImage ?? (isset($post->image) ? route('uploads.serve', $post->image) : asset('images/logo_ciliegio_og.jpg'));
    $pageOgType = $ogType ?? (isset($post) ? 'article' : 'website');
    $pageOgLocale = str_replace('_', '-', app()->getLocale());

    // Build alternate links using route names for proper localized URLs
    $supportedLocales = ['it', 'en', 'es', 'fr', 'de'];
    $currentBaseName = current_route_base_name();
    $currentRouteParams = request()->route() ? request()->route()->parameters() : [];
    // Remove 'locale' param if present
    unset($currentRouteParams['locale']);

    $alternateLinks = [];
    foreach ($supportedLocales as $locale) {
        if ($currentBaseName) {
            $alternateLinks[$locale] = localized_route_for($locale, $currentBaseName, $currentRouteParams);
        } else {
            $alternateLinks[$locale] = url($locale);
        }
    }

    $isHomePage = $currentBaseName === 'home';

    $showGlobalSkipLink = $showGlobalSkipLink ?? true;
    $skipTargetId = $skipTargetId ?? 'main-content';
    $pagePreloadImage = $preloadImage ?? null;
    $loadRecaptcha = (bool) ($loadRecaptcha ?? false);
@endphp

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    {{-- IUBENDA - Cookie Solution con auto-blocking (deve stare PRIMA di ogni altro script) --}}
    <script type="text/javascript">
        var _iub = _iub || [];
        _iub.csConfiguration = {
            "siteId": 55795456,
            "cookiePolicyId": 55795456,
            "lang": "{{ app()->getLocale() }}",
            "storage": {
                "useSiteId": true
            },
            "purposes": "1,4,5",
            "banner": {
                "acceptButtonDisplay": true,
                "customizeButtonDisplay": true,
                "rejectButtonDisplay": true,
                "position": "float-bottom-center",
                "backgroundOverlay": true,
                "textColor": "#fff",
                "backgroundColor": "#001a23"
            },
            "callback": {
                "onConsentGiven": function() {
                    loadGA4();
                    loadFBPixel();
                },
                "onConsentRejected": function() {
                    // Non caricare nulla
                }
            },
            "perPurposeConsent": true
        };
    </script>
    <script type="text/javascript" src="https://cs.iubenda.com/autoblocking/55795456.js"></script>
    <script type="text/javascript" src="https://cdn.iubenda.com/cs/iubenda_cs.js" charset="UTF-8" async></script>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="192x192" href="{{ asset('favicon-192x192.png') }}">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <link rel="canonical" href="{{ $pageCanonical }}" />
    <meta name="robots" content="index, follow">
    <meta name="author" content="Il Ciliegio dell'Etna">
    <meta name="theme-color" content="#001a23">
    @foreach ($alternateLinks as $locale => $alternateUrl)
        <link rel="alternate" hreflang="{{ $locale }}" href="{{ $alternateUrl }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ $alternateLinks['it'] }}">
    @if ($isHomePage)
        @vite(['resources/css/home.css', 'resources/js/app.js'])
    @else
        @vite(['resources/css/app.css', 'resources/css/pages.css', 'resources/js/app.js'])
    @endif

    {{-- PRECONNECT --}}
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://flagcdn.com" crossorigin>
    <link rel="preload" as="style"
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet"
            href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap">
    </noscript>
    {{-- FINE FONT GOOGLE --}}

    {{-- Critical CSS (small, above-the-fold rules to reduce FOUC/LCP) --}}
    <style>
        /* Navbar and header essentials */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1050;
            background-color: transparent
        }

        .icona_navbar {
            width: 6.5rem
        }

        .header-modern {
            min-height: 45vh;
            background-size: cover;
            background-position: center
        }

        .video_home {
            display: block;
            width: 100%;
            height: 100vh;
            object-fit: cover
        }

        .h-video {
            height: 100vh
        }

        /* Basic body paint to avoid white flash */
        body {
            background-color: var(--bianco_sfondo)
        }
    </style>

    {{-- Optional hero preload (pass preloadImage from page only when useful for LCP) --}}
    @if (!empty($pagePreloadImage))
        <link rel="preload" as="image" href="{{ $pagePreloadImage }}" fetchpriority="high">
    @endif

    {{-- PARTE NECESSARIA PER LA CONDIVISIONE BLOG --}}
    <meta property="og:title" content="{{ $pageOgTitle }}">
    <meta property="og:description" content="{{ $pageOgDescription }}">
    <meta property="og:image" content="{{ $pageOgImage }}">
    <meta property="og:url" content="{{ $pageCanonical }}">
    <meta property="og:type" content="{{ $pageOgType }}">
    <meta property="og:locale" content="{{ $pageOgLocale }}">
    <meta property="og:site_name" content="Il Ciliegio dell'Etna">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageOgTitle }}">
    <meta name="twitter:description" content="{{ $pageOgDescription }}">
    <meta name="twitter:image" content="{{ $pageOgImage }}">

    <!-- Google tag (gtag.js) - Bloccato fino al consenso cookie -->
    <script>
        var ga4Loaded = false;

        function loadGA4() {
            if (ga4Loaded) return;
            ga4Loaded = true;
            var s = document.createElement('script');
            s.async = true;
            s.src =
                'https://www.googletagmanager.com/gtag/js?id={{ config('services.google.analytics_id') }}';
            document.head.appendChild(s);
            window.dataLayer = window.dataLayer || [];

            function gtag() {
                dataLayer.push(arguments);
            }
            window.gtag = gtag;
            gtag('js', new Date());
            gtag('config', '{{ config('services.google.analytics_id') }}');
        }
    </script>

    <!-- Facebook Pixel Code - Bloccato fino al consenso cookie -->
    <script>
        var fbPixelLoaded = false;

        function loadFBPixel() {
            if (fbPixelLoaded) return;
            fbPixelLoaded = true;
            ! function(f, b, e, v, n, t, s) {
                if (f.fbq) return;
                n = f.fbq = function() {
                    n.callMethod ?
                        n.callMethod.apply(n, arguments) : n.queue.push(arguments)
                };
                if (!f._fbq) f._fbq = n;
                n.push = n;
                n.loaded = !0;
                n.version = '2.0';
                n.queue = [];
                t = b.createElement(e);
                t.async = !0;
                t.src = v;
                s = b.getElementsByTagName(e)[0];
                s.parentNode.insertBefore(t, s)
            }
            (window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', '2142646939454249');
            fbq('track', 'PageView');
        }
    </script>
    <noscript><img height="1" width="1" style="display:none"
            src="https://www.facebook.com/tr?id=2142646939454249&ev=PageView&noscript=1" /></noscript>
    <!-- End Facebook Pixel Code -->

</head>

<body class="w-100" @if ($loadRecaptcha) data-load-recaptcha="1" data-recaptcha-locale="{{ app()->getLocale() }}" @endif>
    @if ($showGlobalSkipLink)
        <a href="#{{ $skipTargetId }}" class="skip-link skip-link-floating">{{ __('ui.skip_to_content') }}</a>
    @endif
    <x-navbar />
    <main id="main-content" tabindex="-1">

        {{ $slot }}
    </main>

    <x-footer />

    <div class="whatsapp-container">
        <span class="whatsapp-text"> {{ __('ui.whatsapp_text') }}</span>
        <a href="https://wa.me/39095969109?text=Ciao!%20Vorrei%20ricevere%20informazioni" class="whatsapp-btn"
            target="_blank" rel="noopener noreferrer" aria-label="Contattaci su WhatsApp">
            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
        </a>
    </div>

    {{-- FONT AWESOME (CDN CSS – non viene bloccato dall'auto-blocking Iubenda) --}}
    <link rel="preload" as="style" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        onload="this.onload=null;this.rel='stylesheet'"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <noscript>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
            integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
            crossorigin="anonymous" referrerpolicy="no-referrer" />
    </noscript>


</body>

</html>
