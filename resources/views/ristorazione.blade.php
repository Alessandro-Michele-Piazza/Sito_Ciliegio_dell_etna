<x-layout title="{{ __('ui.ristorazione_page_title') }}" metaDescription="{{ __('ui.ristorazione_meta_description') }}"
    ogTitle="{{ __('ui.ristorazione_og_title') }}" ogDescription="{{ __('ui.ristorazione_og_description') }}"
    ogImage="{{ asset('media/tagliata_di_carne_og.jpg') }}" canonical="{{ localized_route('ristorazione') }}">

    @php
        $ristorazioneStructuredData = [
            '@context' => 'https://schema.org',
            '@type' => 'Restaurant',
            'name' => "Il Ciliegio dell'Etna",
            'description' => __('ui.ristorazione_meta_description'),
            'url' => localized_route('ristorazione'),
            'image' => [asset('media/tagliata_di_carne.webp')],
            'telephone' => '+39095969109',
            'email' => 'info@ilciliegiodelletna.it',
            'servesCuisine' => ['Italian', 'Sicilian', 'Pizza'],
            'priceRange' => '€€',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Via Filippo Meda, 88',
                'addressLocality' => 'Giarre',
                'addressRegion' => 'CT',
                'postalCode' => '95014',
                'addressCountry' => 'IT',
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => 37.7451354,
                'longitude' => 15.1634449,
            ],
            'openingHoursSpecification' => [
                [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Monday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                    'opens' => '12:00',
                    'closes' => '23:00',
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">
        {!! json_encode($ristorazioneStructuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>

    <x-header title="{{ __('ui.Ristorazione') }}" />

    {{-- === SEZIONE RISTORANTE === --}}
    <section class="riz-section">
        <div class="container-fluid g-0">
            <div class="row g-0 align-items-stretch">

                {{-- Colonna testo ristorante --}}
                <div class="col-12 col-lg-6 d-flex align-items-center order-2 order-lg-1">
                    <div class="riz-text-block riz-text-left">
                        <div class="riz-badge-line">
                            <span class="riz-badge">{{ __('ui.Il_Nostro_Ristorante') }}</span>
                        </div>
                        <h2 class="riz-title">
                            {{ __('ui.Sapori') }}
                            <span class="scritta_verde_medio">{{ __('ui.Autentici') }}</span><br>
                            {{ __('ui.Della_Sicilia') }}
                        </h2>
                        <p class="riz-description">
                            {{ __('ui.descrizione_ristorante') }}
                        </p>
                        <a href="https://pro.pns.sm/3sshe7v" class="link-scopri">
                            <span>{{ __('ui.Prenota_il_tuo_tavolo') }}</span>
                            <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>

                {{-- Colonna immagini ristorante --}}
                <div class="col-12 col-lg-6 order-1 order-lg-2">
                    <div class="riz-img-stack">
                        <div class="riz-img-main">
                            <img src="{{ asset('media/tagliata_di_carne.webp') }}" alt="{{ __('ui.Ristorante') }}"
                                class="riz-img shadow" loading="eager" fetchpriority="high" decoding="async"
                                width="1004" height="1004">
                        </div>
                        <div class="riz-img-accent">
                            <img src="{{ asset('media/foto(6).webp') }}" alt="{{ __('ui.Piatti_Tipici') }}"
                                class="riz-img shadow-sm" loading="lazy" decoding="async" width="1600" height="1600">
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- === DIVISORE DECORATIVO === --}}
    <div class="riz-divider-section">
        <div class="container text-center">
            <div class="riz-divider-line"></div>
            <span class="riz-divider-icon">
                <i class="fas fa-utensils"></i>
            </span>
            <div class="riz-divider-line"></div>
        </div>
    </div>

    {{-- === SEZIONE PIZZERIA === --}}
    <section class="riz-section riz-section-alt">
        <div class="container-fluid g-0">
            <div class="row g-0 align-items-stretch">

                {{-- Colonna immagini pizzeria --}}
                <div class="col-12 col-lg-6">
                    <div class="riz-img-stack riz-img-stack-reverse">
                        <div class="riz-img-main">
                            <img src="{{ asset('media/pizza_4.webp') }}" alt="{{ __('ui.Pizzeria') }}"
                                class="riz-img shadow" loading="lazy" decoding="async" width="1600" height="1600">
                        </div>
                        <div class="riz-img-accent riz-img-accent-right">
                            <img src="{{ asset('media/pizza_3.webp') }}"
                                alt="{{ __('ui.ristorazione_pizza_tradizionale') }}" class="riz-img shadow-sm"
                                loading="lazy" decoding="async" width="900" height="900">
                        </div>
                    </div>
                </div>

                {{-- Colonna testo pizzeria --}}
                <div class="col-12 col-lg-6 d-flex align-items-center">
                    <div class="riz-text-block riz-text-right">
                        <div class="riz-badge-line">
                            <img src="{{ asset('media/agripizza.webp') }}" alt="Agripizza" class="riz-agripizza-logo"
                                loading="lazy" decoding="async" width="985" height="254">
                        </div>
                        {{-- <h2 class="riz-title">
                            {{ __('ui.ristorazione_pizzeria_titolo_1') }}
                            <span class="scritta_verde_medio">{{ __('ui.ristorazione_pizzeria_titolo_2') }}</span>
                        </h2> --}}
                        <p class="riz-description">
                            {{ __('ui.Pizzeria_Descrizione') }}
                        </p>
                        <div class="d-flex flex-wrap gap-3 align-items-center">
                            {{-- <a href="{{ route('apri_menu_diretto') }}" class="link-scopri" target="_blank"> --}}
                                <a href="https://pnssm.pro/9x6729y" class="link-scopri" target="_blank">

                                    <span>{{ __('ui.Vedi_il_nostro_menu') }}</span>
                                    <i class="fas fa-arrow-right ms-2"></i>
                                </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- === SEZIONE CTA PRENOTAZIONE === --}}
    <section class="riz-cta-section">
        <div class="container text-center">
            <h3 class="riz-cta-title">{{ __('ui.ristorazione_cta_titolo') }}</h3>
            <p class="riz-cta-subtitle">{{ __('ui.ristorazione_cta_sottotitolo') }}</p>
            <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
                <a href="https://pro.pns.sm/3sshe7v" class="btn btn-prenota">
                    {{ __('ui.Prenota_il_tuo_tavolo') }} 
                </a>
                <a href="{{ localized_route('contatti') }}"
                    class="riz-btn-outline py-0 d-flex align-items-center gap-2">
                    {{ __('ui.Contattaci') }}
                </a>
            </div>
        </div>
    </section>

    {{-- Pulsante Modifica Flottante --}}
    @auth
        <a href="{{ route('menu_pizzeria_edit') }}" class="btn btn-warning edit-fab shadow">
            &#128295; MODIFICA MEN&Ugrave;
        </a>
    @endauth

</x-layout>