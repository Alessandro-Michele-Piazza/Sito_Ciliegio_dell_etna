<x-layout title="{{ __('ui.homepage_title') }}" metaDescription="{{ __('ui.homepage_meta_description') }}"
    ogTitle="Il Ciliegio dell'Etna | Agriturismo a Giarre" ogDescription="{{ __('ui.homepage_meta_description') }}"
    ogImage="{{ asset('images/ciliegio_esterno_og.jpg') }}" canonical="{{ localized_route('home') }}"
    preloadImage="{{ asset('images/ciliegio_esterno.webp') }}"
    skipTargetId="home-main-content" :showGlobalSkipLink="false">
    @php
        $structuredData = [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => "Il Ciliegio dell'Etna",
            'url' => url('/'),
            'image' => [asset('images/logo_ciliegio.webp')],
            'logo' => asset('images/logo_ciliegio.webp'),
            'telephone' => '+39095969109',
            'email' => 'info@ilciliegiodelletna.it',
            'contactPoint' => [
                [
                    '@type' => 'ContactPoint',
                    'telephone' => '+39095969109',
                    'contactType' => 'customer service',
                ],
            ],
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
            'servesCuisine' => ['Italian', 'Sicilian', 'Pizza'],
            'priceRange' => '€€',
            'openingHoursSpecification' => [
                [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Monday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                    'opens' => '12:00',
                    'closes' => '23:00',
                ],
            ],
            'sameAs' => [
                'https://www.facebook.com/ilciliegiodelletna/',
                'https://www.instagram.com/ilciliegiodelletna/',
                'https://www.tiktok.com/@il.ciliegio.delle',
                'https://www.youtube.com/watch?v=D07m6Y-4lrc',
            ],
        ];
    @endphp
    <script type="application/ld+json">
        {!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>

    <div class="h-video">
        <video id="hero-video" class="video_home px-0" autoplay loop muted playsinline preload="metadata"
            poster="{{ asset('images/ciliegio_esterno.webp') }}">
            <source src="{{ asset('media/video_ciliegio_home.webm') }}" type="video/webm">
        </video>

        {{-- Video controls overlay --}}
        <div class="hero-video-controls">
            <button type="button" id="hero-video-pause" class="hero-video-btn"
                aria-label="{{ __('ui.pause_video') }}" data-play-label="{{ __('ui.play_video') }}">
                <i class="fa-solid fa-pause" aria-hidden="true"></i>
            </button>
            <a href="#home-main-content" class="hero-scroll-arrow" aria-label="{{ __('ui.skip_to_content') }}">
                <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
            </a>
        </div>
    </div>

    <section id="home-main-content" tabindex="-1" class="container section-mission py-5" data-aos="fade-up"
        data-aos-duration="1500"
        data-aos-easing="ease-in-out" data-aos-once="true">

        <div class="row align-items-start">

            <div class="col-lg-5 col-md-12 mb-4 mb-lg-0 text-center text-lg-start">
                <span class="sub-label scritta_rossa"> {{ __('ui.dal_2005') }} </span>
                <h1 class="titolo-mission scritta_verde_scuro mt-2 h2">
                    Agriturismo Il Ciliegio dell'Etna <br>
                    <span class="testo-radici-sul-vulcano">{{ __('ui.homepage_h1_sub') }}</span>
                </h1>
                <div class="divider-short mx-auto mx-lg-0"></div>
            </div>

            <div class="col-lg-7 col-md-12 text-center text-lg-start mission-copy-col">
                <div class="content-wrapper">
                    <p class="descrizione-mission">
                        {{ __('ui.il_nostro') }}<strong
                            class="scritta_verde_medio">{{ __('ui.agriturismo_a_Giarre') }}</strong>
                        {{ __('ui.storia_di_passione') }}<strong class="scritta_verde_medio">
                            Etna</strong>{{ __('ui.la_nostra_missione') }} <strong
                            class="scritta_verde_medio">{{ __('ui.cucina_siciliana') }}</strong>,
                        {{ __('ui.antichi_ingredienti') }}
                    </p>
                    <p class="descrizione-mission mt-4">
                        {{ __('ui.nel_nostro') }}
                        <strong class="scritta_verde_medio"> {{ __('ui.Ristorante') }}</strong>
                        {{ __('ui.nella_nostra') }} <strong
                            class="scritta_verde_medio">{{ __('ui.pizzeria') }}</strong>
                        {{ __('ui.i') }}
                        <strong class="scritta_verde_medio">{{ __('ui.prodotti_tipici') }}</strong>
                        {{ __('ui.km.0') }}
                        <strong class="scritta_verde_medio">{{ __('ui.banchetti') }}</strong>{{ __('ui.avvolti') }}
                    </p>
                    <a href="{{ localized_route('contatti') }}" class="link-scopri mt-4 d-inline-block">
                        <span> {{ __('ui.contattaci') }}</span>
                        <i class="fa-solid fa-arrow-right-long ms-2"></i>
                    </a>
                </div>
            </div>

        </div>
    </section>


    {{-- INIZIO SCACCHIERA --}}
    @php
        // Alternanza della scacchiera: le righe pari hanno l'immagine a sinistra, le dispari a destra.
        // La sezione Festività (quando visibile) occupa la prima riga e sposta l'alternanza di quelle sotto.
        // Su mobile l'immagine resta sempre sopra il testo.
        $showFestivities = $showFestivities ?? false;
        $festivityPreview = $festivityPreview ?? null;
        $boardOffset = $showFestivities ? 1 : 0;
        $board = fn(int $row) => ($row + $boardOffset) % 2 === 0
            ? ['aos' => 'fade-right', 'img' => 'order-1 order-md-1', 'text' => 'order-2 order-md-2']
            : ['aos' => 'fade-left', 'img' => 'order-1 order-md-2', 'text' => 'order-2 order-md-1'];
    @endphp

    {{-- INIZIO SECTION FESTIVITÀ (nascosta ai visitatori quando non ci sono festività) --}}
    @if ($showFestivities)
        <section class="container-fluid div-scacchiera px-0 overflow-hidden" data-aos="fade-right"
            data-aos-duration="1500" data-aos-once="true">
            <div class="row g-0 align-items-stretch">
                <!-- COLONNA IMMAGINE -->
                <div class="col-12 col-md-7 h-scacchiera order-1 order-md-1">
                    <picture>
                        <!-- Immagine per Mobile (schermi fino a 767px) -->
                        <source media="(max-width: 767px)" srcset="{{ asset('media/festivita_tel.webp') }}">
                        <!-- Immagine per Desktop (default) -->
                        <img src="{{ asset('media/festivita_pc.webp') }}" class="img-scacchiera-custom"
                            alt="{{ __('ui.alt_homepage_festivita') }}" loading="lazy" decoding="async"
                            width="1920" height="1278">
                    </picture>
                </div>

                <!-- COLONNA TESTO -->
                <div class="col-12 col-md-5 d-flex align-items-center bg-white py-5 px-4 p-md-5 order-2 order-md-2">
                    <div>
                        @if (! $festivityPreview)
                            {{-- Solo admin: nessuna festività attiva, i visitatori non vedono questa sezione --}}
                            <span class="badge rounded-pill text-bg-warning mb-3">
                                <i class="fas fa-eye-slash me-1" aria-hidden="true"></i>Nessuna festività attiva · visibile solo agli admin
                            </span>
                        @endif
                        <h2 class="fw-bold mb-3">{{ __('ui.Festivita') }}</h2>
                        <div class="divider-short mb-4 mt-0"></div>
                        <span
                            class="sub-label scritta_verde_medio d-block mb-2 fst-italic">{{ __('ui.festivita_home_subtitle') }}</span>

                        <p class="descrizione-scacchiera mb-4">
                            {{ __('ui.festivita_home_description') }}
                        </p>

                        <p class="testo-radici-sul-vulcano mb-5 fst-italic fs-6 fs-md-5 fs-lg-4">
                            "{{ __('ui.festivita_home_quote') }}"
                        </p>

                        <a href="{{ localized_route('festivita') }}" class="link-scopri">
                            <span>{{ __('ui.festivita_home_cta') }}</span>
                            <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endif
    {{-- FINE SECTION FESTIVITÀ --}}

    {{-- INIZIO TERZA SECTION --}}

    <section class="container-fluid div-scacchiera px-0 overflow-hidden" data-aos="{{ $board(0)['aos'] }}" data-aos-duration="1500"
        data-aos-once="true">
        <div class="row g-0 align-items-stretch">
            <!-- COLONNA IMMAGINE -->
            <div class="col-12 col-md-7 h-scacchiera {{ $board(0)['img'] }}">
                <picture>
                    <!-- Immagine per Mobile (schermi fino a 767px) -->
                    <source media="(max-width: 767px)" srcset="{{ asset('media/foto(5).webp') }}"
                        class="w-full h-screen object-cover">
                    <!-- Immagine per Desktop (default) -->
                    <img src="{{ asset('media/tagliata_di_carne.webp') }}" class=" img-scacchiera-custom"
                        alt="{{ __('ui.alt_homepage_ristorante') }}" loading="lazy" decoding="async"
                        width="1004" height="1004">
                </picture>
            </div>

            <!-- COLONNA TESTO -->
            <div class="col-12 col-md-5 d-flex align-items-center bg-white py-5 px-4 p-md-5 {{ $board(0)['text'] }}">
                <div>
                    <h2 class="fw-bold mb-3"> {{ __('ui.Ristorante') }} <span class="scritta_verde_medio">&</span>
                        {{ __('ui.Pizzeria') }}</h2>
                    <div class="divider-short mb-4 mt-0"></div>
                    <span
                        class="sub-label scritta_verde_medio d-block mb-2 fst-italic">{{ __('ui.Tradizione_Vulcanica') }}</span>

                    <p class="descrizione-scacchiera mb-4">
                        {{ __('ui.descrizione_scacchiera_1') }}
                    </p>

                    <p class="testo-radici-sul-vulcano mb-5 fst-italic fs-6 fs-md-5 fs-lg-4">
                        "{{ __('ui.descrizione_scacchiera_2') }}"
                    </p>

                    <a href="{{ localized_route('ristorazione') }}" class="link-scopri">
                        <span> {{ __('ui.esplora_la_nostra_cucina') }}</span>
                        <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- FINE TERZA SECTION --}}

    {{-- INIZIO QUARTA SECTION --}}
    <section class="container-fluid div-scacchiera px-0 overflow-hidden" data-aos="{{ $board(1)['aos'] }}" data-aos-duration="1500"
        data-aos-once="true">
        <div class="row g-0 align-items-stretch">

            <!-- COLONNA TESTO: sempre seconda su mobile; su desktop il lato dipende dall'alternanza -->
            <div class="col-12 col-md-5 d-flex align-items-center bg-white py-5 px-4 p-md-5 {{ $board(1)['text'] }}">
                <div>
                    <h2 class="fw-bold mb-3">Comfort <span class="scritta_verde_medio">&</span> Relax</h2>
                    <div class="divider-short mb-4 mt-0"></div>
                    <span class="sub-label scritta_verde_medio d-block mb-2 fst-italic">
                        {{ __('ui.Ospitalità_sicula') }} </span>

                    <p class="descrizione-scacchiera mb-4">
                        {{ __('ui.descrizione_scacchiera_3') }}
                    </p>

                    <p class="testo-radici-sul-vulcano mb-5 fst-italic fs-6 fs-md-5 fs-lg-4">
                        "{{ __('ui.descrizione_scacchiera_4') }}"
                    </p>

                    <a href="{{ localized_route('stanze') }}" class="link-scopri">
                        <span>{{ __('ui.Scopri_le_nostre_camere') }}</span>
                        <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>

            <!-- COLONNA IMMAGINE: sempre prima su mobile; su desktop il lato dipende dall'alternanza -->
            <div class="col-12 col-md-7 h-scacchiera {{ $board(1)['img'] }}">
                <picture>
                    <!-- Immagine per Mobile (schermi fino a 767px) -->
                    <source media="(max-width: 767px)" srcset="{{ asset('media/foto_telefono(12).webp') }}"
                        class="w-full h-screen object-cover">
                    <!-- Immagine per Desktop (default) -->
                    <img src="{{ asset('media/foto(12).webp') }}" class=" img-scacchiera-custom"
                        alt="{{ __('ui.alt_homepage_camere') }}" loading="lazy" decoding="async"
                        width="1920" height="1278">
                </picture>
            </div>
        </div>
    </section>
    {{-- FINE QUARTA SECTION --}}

    {{-- INIZIO QUINTA SECTION --}}

    <section class="container-fluid div-scacchiera px-0 overflow-hidden" data-aos="{{ $board(2)['aos'] }}" data-aos-duration="1500"
        data-aos-once="true">
        <div class="row g-0 align-items-stretch">
            <!-- COLONNA IMMAGINE -->
            <div class="col-12 col-md-7 h-scacchiera {{ $board(2)['img'] }}">
                <picture>
                    <!-- Immagine per Mobile (schermi fino a 767px) -->
                    <source media="(max-width: 767px)" srcset="{{ asset('media/nozze_tel.webp') }}"
                        class="w-full h-screen object-cover">
                    <!-- Immagine per Desktop (default) -->
                    <img src="{{ asset('media/nozze_pc.webp') }}" class=" img-scacchiera-custom"
                        alt="{{ __('ui.alt_homepage_eventi') }}" loading="lazy" decoding="async"
                        width="1066" height="600">
                </picture>
            </div>

            <!-- COLONNA TESTO -->
            <div class="col-12 col-md-5 d-flex align-items-center bg-white py-5 px-4 p-md-5 {{ $board(2)['text'] }}">
                <div>
                    <h2 class="fw-bold mb-3"> {{ __('ui.Matrimoni') }} </h2>
                    <div class="divider-short mb-4 mt-0"></div>
                    <span
                        class="sub-label scritta_verde_medio d-block mb-2 fst-italic">{{ __('ui.Sottotitolo_matrimoni_homepage') }}</span>

                    <p class="descrizione-scacchiera mb-4">
                        {{ __('ui.descrizione_scacchiera_nozze') }}
                    </p>

                    <p class="testo-radici-sul-vulcano mb-5 fst-italic fs-6 fs-md-5 fs-lg-4">
                        "{{ __('ui.descrizione_scacchiera_nozze_2') }}"
                    </p>

                    <a href="https://www.tenutadeiciliegi.it" class="link-scopri">
                        <span> {{ __('ui.Scopri_i_nostri_matrimoni') }}</span>
                        <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- FINE QUINTA SECTION --}}

    <!-- COLONNA IMMAGINE PARALLASSE -->
    <x-parallasse />
    {{-- INIZIO CAROSELLO --}}

    <div
        class="container-fluid altezza-div-carosello d-flex align-items-evenly justify-content-center larghezza-custom position-relative ">
        <div class="swiper mySwiper px-3 margin-top-reviews " data-aos="fade-down" data-aos-duration="1500"
            data-aos-easing="ease-in-out" data-aos-once="true">
            <div class="swiper-wrapper ">

                <!-- Slide 1 -->
                <div class="swiper-slide">
                    <div class="review-card">
                        <div class="avatar-container profilo-1">
                            M <div class="google-icon">G</div>
                        </div>
                        <div class="reviewer-name scritta_verde_scuro">Maria G.</div>
                        <div class="review-date">11-2026</div>
                        <div class="stars">★★★★★ <small>✔</small></div>
                        <p class="review-text scritta_verde_scuro">
                            {{ Str::limit('Ci sono luoghi che non si limitano a ospitarti, ma ti accolgono e ti restano nel cuore. Questa struttura è per noi un’autentica oasi, un posto in cui tornare significa ogni volta ritrovare il calore, l’armonia e la sensazione impagabile di sentirsi davvero a casa.', 100, '...') }}
                        </p>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="swiper-slide">
                    <div class="review-card">
                        <div class="avatar-container profilo-2">
                            F <div class="google-icon">G</div>
                        </div>
                        <div class="reviewer-name scritta_verde_scuro">Francesco T.</div>
                        <div class="review-date">11-2026</div>
                        <div class="stars">★★★★★ <small>✔</small></div>
                        <p class="review-text scritta_verde_scuro">
                            {{ Str::limit('Cibo ottimo... servizio impeccabile con la ragazza Marika che ci ha serviti con professionalità e disponibilissima.', 100, '...') }}
                        </p>
                    </div>
                </div>

                <!-- Slide 3 -->
                <div class="swiper-slide">
                    <div class="review-card">
                        <div class="avatar-container profilo-3">
                            M <div class="google-icon">G</div>
                        </div>
                        <div class="reviewer-name scritta_verde_scuro">Martino V.</div>
                        <div class="review-date">11-2026</div>
                        <div class="stars">★★★★★ <small>✔</small></div>
                        <p class="review-text scritta_verde_scuro">
                            {{ Str::limit('Posto stupendo, la vista dalle terrazze è mozzafiato, personale del ristorante e dell’agriturismo/albergo cordiali e gentili. Marika e Marco due giovanissimi camerieri super cordiali.', 100, '...') }}
                        </p>
                    </div>
                </div>

                <!-- Slide 4 -->
                <div class="swiper-slide">
                    <div class="review-card">
                        <div class="avatar-container profilo-4">
                            R <div class="google-icon">G</div>
                        </div>
                        <div class="reviewer-name scritta_verde_scuro">Roxi</div>
                        <div class="review-date">10-2026</div>
                        <div class="stars">★★★★★ <small>✔</small></div>
                        <p class="review-text scritta_verde_scuro">
                            {{ Str::limit('Location stupenda con vista panoramica fino alla costa calabrese. In ogni angolo di questa splendida struttura si sente la Sicilia vera, ma anche innovazione e peculiarità per i dettagli. Ottima la cucina, piatti preparati con cura e servizio ottimo. Sicuramente ritornerò.', 100, '...') }}
                        </p>
                    </div>
                </div>

                <!-- Slide 5 -->
                <div class="swiper-slide">
                    <div class="review-card">
                        <div class="avatar-container profilo-5">
                            M <div class="google-icon">G</div>
                        </div>
                        <div class="reviewer-name scritta_verde_scuro">Michele</div>
                        <div class="review-date">10-2026</div>
                        <div class="stars">★★★★★ <small>✔</small></div>
                        <p class="review-text scritta_verde_scuro">
                            {{ Str::limit('Abbiamo festeggiato il nostro matrimonio in questa bellissima location. Già la nostra impressione era stata positiva dall’inizio, ma la conferma è venuta dai nostri invitati.', 100, '...') }}
                        </p>
                    </div>
                </div>

                <!-- Slide 6 -->
                <div class="swiper-slide">
                    <div class="review-card">
                        <div class="avatar-container profilo-6">
                            A <div class="google-icon">G</div>
                        </div>
                        <div class="reviewer-name scritta_verde_scuro">Alessia Lizzio</div>
                        <div class="review-date">10-2026</div>
                        <div class="stars">★★★★★ <small>✔</small></div>
                        <p class="review-text scritta_verde_scuro">
                            {{ Str::limit('Una delle migliori pizze provate di recente. L’impasto è leggerissimo, incredibilmente digeribile e con un cornicione ben alveolato e fragrante. La qualità delle materie prime si percepisce al primo boccone.', 100, '...') }}
                        </p>
                    </div>
                </div>

                <!-- Slide 7 -->
                <div class="swiper-slide">
                    <div class="review-card">
                        <div class="avatar-container profilo-7">
                            F <div class="google-icon">G</div>
                        </div>
                        <div class="reviewer-name scritta_verde_scuro">Federica & Marco</div>
                        <div class="review-date">10-02-2025</div>
                        <div class="stars">★★★★★ <small>✔</small></div>
                        <p class="review-text scritta_verde_scuro">
                            {{ Str::limit('Il giorno più bello della nostra vita reso perfetto da questa location da sogno. Gestione professionale e buffet di benvenuto infinito. Grazie di cuore!', 100, '...') }}
                        </p>
                    </div>
                </div>

            </div>
        </div>

        <div class="swiper-button-next " id="button-next" data-aos="fade-left" data-aos-duration="1500"
            data-aos-once="true" aria-label="Recensione successiva">
            <i class="fa-light fa-chevron-right"></i>
        </div>
        <div class="swiper-button-prev" id="button-prev" data-aos="fade-right" data-aos-duration="1500"
            data-aos-once="true" aria-label="Recensione precedente">
            <i class="fa-light fa-chevron-left"></i>
        </div>

        {{-- FINE CAROSELLO --}}
    </div>

</x-layout>
