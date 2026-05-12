<x-layout title="{{ __('ui.eventi_page_title') }}" metaDescription="{{ __('ui.eventi_meta_description') }}"
    ogTitle="{{ __('ui.eventi_og_title') }}" ogDescription="{{ __('ui.eventi_og_description') }}"
    ogImage="{{ asset('media/nozze_pc_og.jpg') }}" canonical="{{ localized_route('eventi') }}">

    @php
        $eventiStructuredData = [
            '@context' => 'https://schema.org',
            '@type' => 'EventVenue',
            'name' => "Il Ciliegio dell'Etna",
            'description' => __('ui.eventi_meta_description'),
            'url' => localized_route('eventi'),
            'image' => [asset('media/nozze_pc.webp')],
            'telephone' => '+39095969109',
            'email' => 'info@ilciliegiodelletna.it',
            'maximumAttendeeCapacity' => 120,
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
        ];
    @endphp
    <script type="application/ld+json">
        {!! json_encode($eventiStructuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>

    {{-- HERO --}}
    <x-header title="{{ __('ui.Eventi') }}" />

    {{-- INTRO – immagine + testo a scacchiera --}}
    <section id="ev-intro">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6 order-lg-2" data-aos="fade-left" data-aos-duration="1000">
                    <span id="ev-intro-badge">{{ __('ui.ev_badge_intro') }}</span>
                    <h2 id="ev-intro-title">{{ __('ui.ev_intro_title') }}</h2>
                    <p id="ev-intro-text">{{ __('ui.ev_intro_text') }}</p>
                </div>
                <div class="col-lg-6 order-lg-1" data-aos="fade-right" data-aos-duration="1000">
                    <div id="ev-intro-img-wrapper">
                        <picture>
                            <source media="(max-width: 576px)" srcset="{{ asset('media/laurea_pc.webp') }}">
                            <img id="ev-intro-img-main" src="{{ asset('media/laurea_pc.webp') }}"
                                alt="{{ __('ui.ev_img_alt_festa') }}" loading="eager" fetchpriority="high"
                                decoding="async" width="1592" height="1592">
                        </picture>
                        <img id="ev-intro-img-accent" src="{{ asset('media/laurea_pc (2).webp') }}"
                            alt="{{ __('ui.ev_img_alt_dettaglio') }}" loading="lazy" decoding="async"
                            width="1600" height="1600">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CATEGORIE --}}
    <section id="ev-categories">
        <div class="container">
            <div class="text-center" data-aos="fade-up">
                <h2 id="ev-categories-title">{{ __('ui.ev_categories_title') }}</h2>
                <hr id="ev-categories-divider">
            </div>

            <div class="row g-4">
                {{-- Lauree --}}
                <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="100">
                    <div id="ev-card-lauree">
                        <div id="ev-icon-lauree"><i class="fa-solid fa-graduation-cap"></i></div>
                        <h3 id="ev-cardtitle-lauree">{{ __('ui.ev_card_lauree') }}</h3>
                        <p id="ev-cardtext-lauree">{{ __('ui.ev_card_lauree_desc') }}</p>
                    </div>
                </div>

                {{-- Compleanni --}}
                <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="200">
                    <div id="ev-card-compleanni">
                        <div id="ev-icon-compleanni"><i class="fa-solid fa-cake-candles"></i></div>
                        <h3 id="ev-cardtitle-compleanni">{{ __('ui.ev_card_compleanni') }}</h3>
                        <p id="ev-cardtext-compleanni">{{ __('ui.ev_card_compleanni_desc') }}</p>
                    </div>
                </div>

                {{-- Cerimonie --}}
                <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="300">
                    <div id="ev-card-cerimonie">
                        <div id="ev-icon-cerimonie"><i class="fa-solid fa-dove"></i></div>
                        <h3 id="ev-cardtitle-cerimonie">{{ __('ui.ev_card_cerimonie') }}</h3>
                        <p id="ev-cardtext-cerimonie">{{ __('ui.ev_card_cerimonie_desc') }}</p>
                    </div>
                </div>

                {{-- Meeting --}}
                <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="400">
                    <div id="ev-card-meeting">
                        <div id="ev-icon-meeting"><i class="fa-solid fa-briefcase"></i></div>
                        <h3 id="ev-cardtitle-meeting">{{ __('ui.ev_card_meeting') }}</h3>
                        <p id="ev-cardtext-meeting">{{ __('ui.ev_card_meeting_desc') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- GALLERIA SCACCHIERA – testo + immagine --}}
    <section id="ev-gallery">
        <div class="container-fluid p-0">
            <div class="row g-0 align-items-center">
                <div class="col-lg-6" data-aos="fade-right" data-aos-duration="1000">
                    <picture>
                        <source media="(max-width: 576px)" srcset="{{ asset('media/18°compl_pc.webp') }}">
                        <img id="ev-gallery-img" src="{{ asset('media/18°compl_pc.webp') }}"
                            alt="{{ __('ui.ev_img_alt_location') }}" loading="lazy" decoding="async"
                            width="1024" height="1024">
                    </picture>
                </div>
                <div class="col-lg-6 d-flex align-items-center justify-content-center" data-aos="fade-left"
                    data-aos-duration="1000">
                    <div id="ev-gallery-text">
                        <span id="ev-gallery-badge" class="fs-6">{{ __('ui.ev_gallery_badge') }}</span>
                        <h2 id="ev-gallery-title">{{ __('ui.ev_gallery_title') }}</h2>
                        <p id="ev-gallery-desc">{{ __('ui.ev_gallery_desc') }}</p>
                        <ul id="ev-features-list">
                            <li><i class="fa-solid fa-check"></i> {{ __('ui.ev_feature_1') }}</li>
                            <li><i class="fa-solid fa-check"></i> {{ __('ui.ev_feature_2') }}</li>
                            <li><i class="fa-solid fa-check"></i> {{ __('ui.ev_feature_3') }}</li>
                            <li><i class="fa-solid fa-check"></i> {{ __('ui.ev_feature_4') }}</li>
                            <li><i class="fa-solid fa-check"></i> {{ __('ui.ev_feature_5') }}</li>
                            <li><i class="fa-solid fa-check"></i> {{ __('ui.ev_feature_7') }}</li>

                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CAROSELLO --}}

    <!-- Sezione isolata per l'integrazione in Laravel -->
    <section id="eventi_section_coverflow_container" data-aos="fade-up" data-aos-duration="1000">

        <div id="eventi_header_wrapper">
            <h2 id="eventi_titolo_sezione">{{ __('ui.eventi_passati') }}</h2>
            <hr id="eventi_divider_sezione">
        </div>

        <!-- Main Swiper -->
        <div id="eventi_swiper_principale" class="swiper">
            <div class="swiper-wrapper" id="eventi_wrapper_slides">

                {{-- Loop da 1 a 7: file presenti in public/storage/media --}}
                @for ($i = 1; $i <= 8; $i++)
                    <div class="swiper-slide" id="eventi_slide_card_{{ $i }}">
                        <div id="eventi_card_overlay_{{ $i }}" class="eventi-overlay">
                            <img src="{{ asset('media/foto_evento(' . $i . ').webp') }}"
                                id="eventi_foto_item_{{ $i }}"
                                alt="{{ __('ui.ev_img_alt_gallery') }} {{ $i }}" loading="lazy" decoding="async"
                                width="1200" height="1200" />
                        </div>
                    </div>
                @endfor

            </div>

            <!-- Paginazione con ID univoco -->
            <div id="eventi_paginazione_bullets" class="swiper-pagination"></div>
        </div>

    </section>

    {{-- CTA --}}
    <section id="ev-cta">
        <div class="container" data-aos="fade-up" data-aos-duration="1000">
            <h2 id="ev-cta-title">{{ __('ui.ev_cta_title') }}</h2>
            <p id="ev-cta-subtitle">{{ __('ui.ev_cta_subtitle') }}</p>
            <a id="ev-cta-btn" href="{{ localized_route('contatti') }}">{{ __('ui.ev_cta_btn') }}</a>
        </div>
    </section>

</x-layout>
