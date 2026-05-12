@php
    $versionedMedia = static function (string $path): string {
        $fullPath = public_path($path);
        $version = is_file($fullPath) ? filemtime($fullPath) : time();

        return asset($path) . '?v=' . $version;
    };

    $heroBalconeImage = $versionedMedia('media/foto(9).webp');
    $heroTerrazzaImage = $versionedMedia('media/foto(11).webp');
    $heroBaldacchinoImage = $versionedMedia('media/foto(10).webp');
    $matrimonialiMobileImage = $versionedMedia('media/foto_telefono(12).webp');
    $matrimonialiDesktopImage = $versionedMedia('media/foto(12).webp');
    $triplaMobileImage = $versionedMedia('media/tripla_telefono.webp');
    $triplaDesktopImage = $versionedMedia('media/tripla.webp');
    $quadruplaMobileImage = $versionedMedia('media/quadrupla_telefono.webp');
    $quadruplaDesktopImage = $versionedMedia('media/quadrupla.webp');
@endphp

<x-layout title="{{ __('ui.camere_page_title') }}" metaDescription="{{ __('ui.camere_meta_description') }}"
    ogTitle="{{ __('ui.camere_og_title') }}" ogDescription="{{ __('ui.camere_og_description') }}"
    ogImage="{{ asset('media/foto9_og.jpg') }}" canonical="{{ localized_route('stanze') }}"
    preloadImage="{{ $heroBaldacchinoImage }}">

    @php
        $stanzeStructuredData = [
            '@context' => 'https://schema.org',
            '@type' => 'LodgingBusiness',
            'name' => "Il Ciliegio dell'Etna",
            'description' => __('ui.camere_meta_description'),
            'url' => localized_route('stanze'),
            'image' => [$heroBalconeImage],
            'telephone' => '+39095969109',
            'email' => 'info@ilciliegiodelletna.it',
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
            'priceRange' => '€€',
            'amenityFeature' => [
                ['@type' => 'LocationFeatureSpecification', 'name' => 'Wi-Fi', 'value' => true],
                ['@type' => 'LocationFeatureSpecification', 'name' => 'Air conditioning', 'value' => true],
                ['@type' => 'LocationFeatureSpecification', 'name' => 'Private bathroom', 'value' => true],
            ],
        ];
    @endphp
    <script type="application/ld+json">
        {!! json_encode($stanzeStructuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>

    <div class="stanze-page">

        {{-- ===== Carosello hero (solo desktop) ===== --}}
        <div id="sezione-carosello-1" class="wrapper-carosello d-none d-lg-block">
            <div class="swiper swiper-verticale-1">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">

                        <img src="{{ $heroBaldacchinoImage }}" class="img_carosello_stanza"
                            alt="Camera romantica con letto a baldacchino nell'agriturismo sull'Etna" loading="eager"
                            fetchpriority="high" decoding="async" width="2560" height="1703">
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ $heroTerrazzaImage }}" class="img_carosello_stanza"
                            alt="Terrazza panoramica con vista Etna e costa ionica" loading="lazy" decoding="async"
                            width="2560" height="1707">
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ $heroBalconeImage }}" class="img_carosello_stanza"
                            alt="Vista panoramica dal balcone dell'agriturismo sull'Etna a Giarre" loading="lazy"
                            decoding="async" width="2560" height="1703">
                    </div>
                </div>
                <div class="swiper-pagination pag-verticale-1"></div>
            </div>
        </div>

        {{-- SCACCHIERA STANZE --}}

        {{-- 1. STANZE MATRIMONIALI (Immagine Sinistra - Testo Destra) --}}
        <section class="container-fluid div-scacchiera px-0 overflow-hidden" data-aos="fade-right"
            data-aos-duration="1500" data-aos-once="true">
            <div class="row g-0 align-items-stretch">
                <!-- COLONNA IMMAGINE -->
                <div class="col-12 col-md-7 h-scacchiera col-img-stanze">
                    <picture>
                        <source media="(max-width: 767px)" srcset="{{ $matrimonialiMobileImage }}"
                            class="w-full h-screen object-cover">
                        <img src="{{ $matrimonialiDesktopImage }}"
                            class="img-scacchiera-custom img-scacchiera-custom-stanze"
                            alt="Camera matrimoniale con vista Etna e arredamento rurale siciliano" loading="lazy"
                            decoding="async" width="1920" height="1278">
                    </picture>
                </div>

                <!-- COLONNA TESTO -->
                <div class="col-12 col-md-5 d-flex flex-column col-text-stanze px-4 py-4 py-md-5">
                    <div
                        class="position-relative w-100 h-100 d-flex flex-column justify-content-start justify-content-md-between">
                        <div>
                            <span class="stanze-section-number">01</span>
                            <h2 class="stanze-title fw-bold mb-3" data-aos="fade-up" data-aos-delay="200"
                                data-aos-once="true">{{ __('ui.Camere_matrimoniali') }}</h2>
                            <hr class="divider-premium-stanze">
                            

                        </div>

                        <div>
                            <span class="stanze-subtitle sub-label scritta_verde_medio d-block mb-2 fst-italic"
                                data-aos="fade-up" data-aos-delay="350"
                                data-aos-once="true">{{ __('ui.Un_nido') }}</span>
                            <p class="stanze-description mb-4" data-aos="fade-up" data-aos-delay="400"
                                data-aos-once="true">
                                {{ __('ui.Camere_matrimoniali_Descrizione') }}
                            </p>
                        </div>
                        <div class="amenity-row mt-4 mt-md-0" data-aos="fade-up" data-aos-delay="500"
                            data-aos-once="true">
                            <div class="amenity-item">
                                <i class="fas fa-snowflake scritta_verde_medio"></i>
                                <span>{{ __('ui.Aria_Condizionata') }}</span>
                            </div>
                            <div class="amenity-item">
                                <i class="fas fa-wifi scritta_verde_medio"></i>
                                <span>{{ __('ui.Wi-Fi_Free') }}</span>
                            </div>
                            <div class="amenity-item">
                                <i class="fas fa-tv scritta_verde_medio"></i>
                                <span>{{ __('ui.TV') }}</span>
                            </div>
                            <div class="amenity-item">
                                <i class="fas fa-shower scritta_verde_medio"></i>
                                <span>{{ __('ui.Bagno_privato') }}</span>
                            </div>
                            <div class="amenity-item">
                                <i class="fas fa-mug-hot scritta_verde_medio"></i>
                                <span>{{ __('ui.Bollitore_in_stanza') }}</span>
                            </div>

                            <div class="amenity-item">
                                <i class="fas fa-baby-carriage scritta_verde_medio"></i>
                                <span>{{ __('ui.Culla_extra') }}</span>
                            </div>

                            <div class="amenity-item">
                                <i class="fas fa-dog scritta_verde_medio"></i>
                                <span>{{ __('ui.Kit_dog') }}</span>
                            </div>
                            <div class="amenity-item">
                                <i class="fas fa-bed scritta_verde_medio"></i>
                                <span>{{ __('ui.Letto_extra') }}</span>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>

        <hr class="section-separator-stanze">

        {{-- 2. CAMERE TRIPLE (Testo Sinistra - Immagine Destra su Desktop | Immagine SOPRA su Mobile) --}}
        <section class="container-fluid div-scacchiera px-0 overflow-hidden" data-aos="fade-left"
            data-aos-duration="1500" data-aos-once="true">
            <div class="row g-0 align-items-stretch">
                <!-- COLONNA IMMAGINE -->
                <div class="col-12 col-md-7 h-scacchiera col-img-stanze order-1 order-md-2">
                    <picture>
                        <source media="(max-width: 767px)" srcset="{{ $triplaMobileImage }}"
                            class="w-full h-screen object-cover">
                        <img src="{{ $triplaDesktopImage }}" class="img-scacchiera-custom img-scacchiera-custom-stanze"
                            alt="Camera tripla superior con arredamento etneo nell'agriturismo a Giarre" loading="lazy"
                            decoding="async" width="4096" height="2732">
                    </picture>
                </div>

                <!-- COLONNA TESTO -->
                <div class="col-12 col-md-5 d-flex flex-column col-text-stanze px-4 py-4 py-md-5 order-2 order-md-1">
                    <div
                        class="position-relative w-100 h-100 d-flex flex-column justify-content-start justify-content-md-between">
                        <div>
                            <span class="stanze-section-number">02</span>
                            <h2 class="stanze-title fw-bold mb-3" data-aos="fade-up" data-aos-delay="200"
                                data-aos-once="true">{{ __('ui.Camere_Triple_Superior') }}</h2>
                            <hr class="divider-premium-stanze">
                            <span class="stanze-subtitle sub-label scritta_verde_medio d-block mb-2 fst-italic"
                                data-aos="fade-up" data-aos-delay="350"
                                data-aos-once="true">{{ __('ui.Ampiezza_e_Comfort') }}</span>
                            <p class="stanze-description mb-4" data-aos="fade-up" data-aos-delay="400"
                                data-aos-once="true">
                                {{ __('ui.Camere_Triple_Descrizione') }}
                            </p>
                        </div>
                        <div class="amenity-row mt-4 mt-md-0" data-aos="fade-up" data-aos-delay="500"
                            data-aos-once="true">
                            <div class="amenity-item">
                                <i class="fas fa-snowflake scritta_verde_medio"></i>
                                <span>{{ __('ui.Aria_Condizionata') }}</span>
                            </div>
                            <div class="amenity-item">
                                <i class="fas fa-wifi scritta_verde_medio"></i>
                                <span>{{ __('ui.Wi-Fi_Free') }}</span>
                            </div>
                            <div class="amenity-item">
                                <i class="fas fa-tv scritta_verde_medio"></i>
                                <span>{{ __('ui.TV') }}</span>
                            </div>
                            <div class="amenity-item">
                                <i class="fas fa-mug-hot scritta_verde_medio"></i>
                                <span>{{ __('ui.Bollitore_in_stanza') }}</span>
                            </div>
                            <div class="amenity-item">
                                <i class="fas fa-wheelchair scritta_verde_medio"></i>
                                <span>{{ __('ui.Accesso_Disabili') }}</span>
                            </div>
                            <div class="amenity-item">
                                <i class="fas fa-shower scritta_verde_medio"></i>
                                <span>{{ __('ui.Bagno_privato') }}</span>
                            </div>
                            <div class="amenity-item">
                                <i class="fas fa-baby-carriage scritta_verde_medio"></i>
                                <span>{{ __('ui.Culla_extra') }}</span>
                            </div>

                            <div class="amenity-item">
                                <i class="fas fa-dog scritta_verde_medio"></i>
                                <span>{{ __('ui.Kit_dog') }}</span>
                            </div>
                            <div class="amenity-item">
                                <i class="fas fa-bed scritta_verde_medio"></i>
                                <span>{{ __('ui.Letto_extra') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <hr class="section-separator-stanze">

        {{-- 3. CAMERE QUADRUPLE (Immagine Sinistra - Testo Destra) --}}
        <section class="container-fluid div-scacchiera px-0 overflow-hidden" data-aos="fade-right"
            data-aos-duration="1500" data-aos-once="true">
            <div class="row g-0 align-items-stretch">
                <!-- COLONNA IMMAGINE -->
                <div class="col-12 col-md-7 h-scacchiera col-img-stanze">
                    <picture>
                        <source media="(max-width: 767px)" srcset="{{ $quadruplaMobileImage }}"
                            class="w-full h-screen object-cover">
                        <img src="{{ $quadruplaDesktopImage }}"
                            class="img-scacchiera-custom img-scacchiera-custom-stanze"
                            alt="Camera quadrupla familiare con vista nell'agriturismo a Giarre" loading="lazy"
                            decoding="async" width="4096" height="2732">
                    </picture>
                </div>

                <!-- COLONNA TESTO -->
                <div class="col-12 col-md-5 d-flex flex-column col-text-stanze px-4 py-4 py-md-5">
                    <div
                        class="position-relative w-100 h-100 d-flex flex-column justify-content-start justify-content-md-between">
                        <div>
                            <span class="stanze-section-number">03</span>
                            <h2 class="stanze-title fw-bold mb-3" data-aos="fade-up" data-aos-delay="200"
                                data-aos-once="true">{{ __('ui.Quadrupla') }}</h2>
                            <hr class="divider-premium-stanze">
                            <span class="stanze-subtitle sub-label scritta_verde_medio d-block mb-2 fst-italic"
                                data-aos="fade-up" data-aos-delay="350"
                                data-aos-once="true">{{ __('ui.Spazio_e_armonia') }}</span>
                            <p class="stanze-description mb-4" data-aos="fade-up" data-aos-delay="400"
                                data-aos-once="true">
                                {{ __('ui.Camere_Quadruple_Descrizione') }}
                            </p>
                        </div>
                        <div class="amenity-row mt-4 mt-md-0" data-aos="fade-up" data-aos-delay="500"
                            data-aos-once="true">
                            <div class="amenity-item">
                                <i class="fas fa-snowflake scritta_verde_medio"></i>
                                <span>{{ __('ui.Aria_Condizionata') }}</span>
                            </div>
                            <div class="amenity-item">
                                <i class="fas fa-wifi scritta_verde_medio"></i>
                                <span>{{ __('ui.Wi-Fi_Free') }}</span>
                            </div>
                            <div class="amenity-item">
                                <i class="fas fa-tv scritta_verde_medio"></i>
                                <span>Smart TV</span>
                            </div>
                            <div class="amenity-item">
                                <i class="fas fa-mug-hot scritta_verde_medio"></i>
                                <span>{{ __('ui.Bollitore_in_stanza') }}</span>
                            </div>
                            <div class="amenity-item">
                                <i class="fas fa-wheelchair scritta_verde_medio"></i>
                                <span>{{ __('ui.Accesso_Disabili') }}</span>
                            </div>
                            <div class="amenity-item">
                                <i class="fas fa-shower scritta_verde_medio"></i>
                                <span>{{ __('ui.Bagno_privato') }}</span>
                            </div>
                            <div class="amenity-item">
                                <i class="fas fa-baby-carriage scritta_verde_medio"></i>
                                <span>{{ __('ui.Culla_extra') }}</span>
                            </div>
                            <div class="amenity-item">
                                <i class="fas fa-dog scritta_verde_medio"></i>
                                <span>{{ __('ui.Kit_dog') }}</span>
                            </div>
                            <div class="amenity-item">
                                <i class="fas fa-bed scritta_verde_medio"></i>
                                <span>{{ __('ui.Letto_extra') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>

</x-layout>