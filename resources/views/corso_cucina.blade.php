<x-layout title="{{ __('ui.corso_cucina_title') }}" metaDescription="{{ __('ui.corso_cucina_meta_description') }}"
    ogTitle="{{ __('ui.corso_cucina_og_title') }}" ogDescription="{{ __('ui.corso_cucina_og_description') }}"
    canonical="{{ localized_route('corso_cucina') }}">

    @php
        $corsoCucinaStructuredData = [
            '@context' => 'https://schema.org',
            '@type' => 'Course',
            'name' => __('ui.corso_cucina_h1'),
            'description' => __('ui.corso_cucina_meta_description'),
            'url' => localized_route('corso_cucina'),
            'provider' => [
                '@type' => 'Organization',
                'name' => "Il Ciliegio dell'Etna",
                'url' => url('/'),
            ],
            'offers' => [
                '@type' => 'Offer',
                'price' => '70',
                'priceCurrency' => 'EUR',
            ],
            'hasCourseInstance' => [
                '@type' => 'CourseInstance',
                'courseMode' => 'onsite',
                'courseWorkload' => 'PT3H',
                'location' => [
                    '@type' => 'Place',
                    'name' => "Il Ciliegio dell'Etna",
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => 'Via Filippo Meda, 88',
                        'addressLocality' => 'Giarre',
                        'addressRegion' => 'CT',
                        'postalCode' => '95014',
                        'addressCountry' => 'IT',
                    ],
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">
        {!! json_encode($corsoCucinaStructuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>

    <x-header title="{{ __('ui.corso_cucina_title') }}" />

    {{-- Hero --}}
    <section class="container py-4 py-lg-5">
        <div class="text-center mb-4">
            <span class="badge rounded-pill bg-success-subtle text-success mb-3">
                <i class="fa-solid fa-star me-2"></i>{{ __('ui.corso_cucina_badge') }}
            </span>
            <h1 class="display-5 fw-bold mb-3">{{ __('ui.corso_cucina_h1') }}</h1>
            <p class="lead text-muted mb-4 mx-auto" style="max-width: 700px;">
                {{ __('ui.corso_cucina_lead') }}
            </p>
        </div>

        <div class="row g-3 justify-content-center mb-4">
            <div class="col-auto">
                <div class="info-tile">
                    <i class="fa-solid fa-clock scritta_verde_medio"></i>
                    <div>
                        <h6 class="mb-1">{{ __('ui.corso_cucina_durata_label') }}</h6>
                        <p class="mb-0">{{ __('ui.corso_cucina_durata_value') }}</p>
                    </div>
                </div>
            </div>
            <div class="col-auto">
                <div class="info-tile">
                    <i class="fa-solid fa-tag scritta_verde_medio"></i>
                    <div>
                        <h6 class="mb-1">{{ __('ui.corso_cucina_costo_label') }}</h6>
                        <p class="mb-0"><strong>{{ __('ui.corso_cucina_costo_value') }}</strong> <small
                                class="text-muted">{{ __('ui.corso_cucina_costo_suffix') }}</small></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center">
            <a href="{{ localized_route('contatti') }}" class="btn btn-prenota">
                <i class="fa-solid fa-envelope me-2"></i> {{ __('ui.corso_cucina_prenota_email') }}
            </a>
        </div>
    </section>

    {{-- Contenuti principali --}}
    <section class="container pb-5">
        <div class="row g-4 align-items-stretch">
            {{-- Card Programma --}}
            <div class="col-lg-5">
                <div class="card-corso p-4 p-lg-5 shadow-sm h-100">
                    <h3 class="h4 mb-3"><i
                            class="fa-solid fa-list-check me-2"></i>{{ __('ui.corso_cucina_programma_title') }}</h3>
                    <ul class="corso-list ">
                        <li>{{ __('ui.corso_cucina_programma_1') }}</li>
                        <li>{{ __('ui.corso_cucina_programma_2') }}</li>
                        <li>{{ __('ui.corso_cucina_programma_3') }}</li>
                        <li>{{ __('ui.corso_cucina_programma_4') }}</li>
                        <li>{{ __('ui.corso_cucina_programma_5') }}</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card-corso p-4 p-lg-5 h-100 shadow-sm">
                    <h2 class="mb-3">{{ __('ui.corso_cucina_esperienza_title') }}</h2>
                    <p class="descrizione-mission ">
                        {{ __('ui.corso_cucina_esperienza_text') }}
                    </p>

                    <div class="row g-3 mt-4">
                        <div class="col-md-4">
                            <div class="card p-3 border-0 bg-light h-100">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="fa-solid fa-utensils text-success"></i>
                                    <strong>{{ __('ui.corso_cucina_feature_1_title') }}</strong>
                                </div>
                                <p class="mb-0 text-muted small">{{ __('ui.corso_cucina_feature_1_text') }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card p-3 border-0 bg-light h-100">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="fa-solid fa-wheat-awn text-warning"></i>
                                    <strong>{{ __('ui.corso_cucina_feature_2_title') }}</strong>
                                </div>
                                <p class="mb-0 text-muted small">{{ __('ui.corso_cucina_feature_2_text') }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card p-3 border-0 bg-light h-100">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="fa-solid fa-wine-glass text-danger"></i>
                                    <strong>{{ __('ui.corso_cucina_feature_3_title') }}</strong>
                                </div>
                                <p class="mb-0 text-muted small">{{ __('ui.corso_cucina_feature_3_text') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Sezione Contatti e Dettagli Finali --}}
    <section class="container pb-5">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card-corso p-4 h-100 shadow-sm">
                    <h3 class=" mb-3"><i
                            class="fa-solid fa-location-dot me-2"></i>{{ __('ui.corso_cucina_contatti_title') }}</h3>
                    <p>{{ __('ui.corso_cucina_contatti_text') }}</p>

                    <ul class="corso-list mt-3">
                        <li>
                            <i class="fa-solid fa-location-dot me-2 text-danger"></i>
                            {{ __('ui.corso_cucina_indirizzo') }}
                        </li>
                        <li>
                            <i class="fa-solid fa-phone me-2 text-success"></i>
                            {{ __('ui.corso_cucina_telefono') }}
                        </li>
                        <li>
                            <i class="fa-solid fa-envelope me-2 text-primary"></i>
                            {{ __('ui.corso_cucina_email') }}
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card-corso p-4 h-100 shadow-sm">
                    <h4 class="mb-2"><i
                            class="fa-solid fa-circle-question me-2"></i>{{ __('ui.corso_cucina_domande_title') }}</h4>
                    <p class="text-muted mb-0">{{ __('ui.corso_cucina_domande_text') }}</p>

                    <div id="prenota" class="mt-4 p-3 bg-light rounded">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="fa-solid fa-calendar-check text-success"></i>
                            <strong>{{ __('ui.corso_cucina_prenota_title') }}</strong>
                        </div>
                        <p class="mb-2 text-muted small">{{ __('ui.corso_cucina_prenota_text') }}</p>
                        <a href="{{ localized_route('contatti') }}" class="btn btn-prenota w-100">
                            {{ __('ui.corso_cucina_prenota_cta') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layout>
