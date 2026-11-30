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
                <!-- COLONNA IMMAGINE: le due immagini della prossima festività, affiancate -->
                <div class="col-12 col-md-7 h-scacchiera order-1 order-md-1">
                    @if ($festivityPreview)
                        <a href="{{ localized_route('festivita') }}" class="festivita-home-pair" tabindex="-1"
                            aria-hidden="true">
                            @foreach (array_values($festivityPreview->images()) as $index => $path)
                                <img src="{{ route('uploads.serve', $path) }}" class="img-scacchiera-custom"
                                    alt=""
                                    loading="lazy" decoding="async">
                            @endforeach
                        </a>
                    @else
                        {{-- Solo admin: nessuna festività attiva --}}
                        <div class="festivita-home-empty">
                            <i class="far fa-images fa-3x mb-3" aria-hidden="true"></i>
                            <p class="mb-0">Nessuna festività attiva.<br>Questa sezione è visibile solo agli admin.</p>
                        </div>
                    @endif
                </div>

                <!-- COLONNA TESTO -->
                <div class="col-12 col-md-5 d-flex align-items-center bg-white py-5 px-4 p-md-5 order-2 order-md-2">
                    <div>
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
                            N <div class="google-icon">G</div>
                        </div>
                        <div class="reviewer-name scritta_verde_scuro">Mariella Di Bella</div>
                        <div class="review-date">05-04-2025</div>
                        <div class="stars">★★★★★ <small>✔</small></div>
                        <p class="review-text scritta_verde_scuro">
                            {{ Str::limit('Il Posto è favoloso, il personale eccellente, la cucina da Dio! Merita davvero! Lo stra-consiglio!!!', 100, '...') }}
                        </p>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="swiper-slide">
                    <div class="review-card">
                        <div class="avatar-container profilo-2">
                            M <div class="google-icon">G</div>
                        </div>
                        <div class="reviewer-name scritta_verde_scuro"> Elisa Licciardello</div>
                        <div class="review-date">12-01-2026</div>
                        <div class="stars">★★★★★ <small>✔</small></div>
                        <p class="review-text scritta_verde_scuro">
                            {{ Str::limit(
                                'Cibo buonissimo.Ottima organizzazione.Personale cortese.Vista stupenda. Struttura bellissima e pulita.',
                                100,
                                '...',
                            ) }}
                        </p>
                    </div>
                </div>

                <!-- Slide 3 -->
                <div class="swiper-slide">
                    <div class="review-card">
                        <div class="avatar-container profilo-3">
                            R <div class="google-icon">G</div>
                        </div>
                        <div class="reviewer-name scritta_verde_scuro">Riccardo Carmeci</div>
                        <div class="review-date">06-12-2025</div>
                        <div class="stars">★★★★★ <small>✔</small></div>
                        <p class="review-text scritta_verde_scuro">
                            {{ Str::limit(
                                'Locale molto accogliente e personale efficiente. La pizza era buonissima. Completamente soddisfatta tornerò sicuramente.',
                                100,
                                '...',
                            ) }}
                        </p>
                    </div>
                </div>

                <!-- Slide 4 -->
                <div class="swiper-slide">
                    <div class="review-card">
                        <div class="avatar-container profilo-4">
                            S <div class="google-icon">G</div>
                        </div>
                        <div class="reviewer-name scritta_verde_scuro">Stefania Arcidiacono</div>
                        <div class="review-date">20-10-2025</div>
                        <div class="stars">★★★★★ <small>✔</small></div>
                        <p class="review-text scritta_verde_scuro">
                            {{ Str::limit(
                                'Cucina raffinata che esalta i sapori del territorio. I primi piatti sono un’esplosione di gusto, impiattamento curatissimo. Un plauso allo chef!',
                                100,
                                '...',
                            ) }}
                        </p>
                    </div>
                </div>

                <!-- Slide 5 -->
                <div class="swiper-slide">
                    <div class="review-card">
                        <div class="avatar-container profilo-5">
                            L <div class="google-icon">G</div>
                        </div>
                        <div class="reviewer-name scritta_verde_scuro">Luca Contarino</div>
                        <div class="review-date">08-05-2025</div>
                        <div class="stars">★★★★★ <small>✔</small></div>
                        <p class="review-text scritta_verde_scuro">
                            {{ Str::limit('Soggiorno indimenticabile. Camere pulitissime, silenziose e arredate con gusto. Svegliarsi immersi in questa pace non ha prezzo. Personale gentilissimo.', 100, '...') }}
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
                        <div class="review-date">14-09-2025</div>
                        <div class="stars">★★★★★ <small>✔</small></div>
                        <p class="review-text scritta_verde_scuro">
                            {{ Str::limit('Ho festeggiato qui i miei 18 anni ed è stato tutto perfetto! Musica, cibo ottimo e un’organizzazione impeccabile che ha reso la festa magica.', 100, '...') }}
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
