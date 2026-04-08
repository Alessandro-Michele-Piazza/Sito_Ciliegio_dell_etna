<x-layout title="{{ __('ui.wine_tour_page_title') }}" metaDescription="{{ __('ui.wine_tour_meta_description') }}"
    ogTitle="{{ __('ui.wine_tour_og_title') }}" ogDescription="{{ __('ui.wine_tour_og_description') }}"
    ogImage="{{ asset('media/vino_og.jpg') }}" canonical="{{ localized_route('winetour') }}">

    @php
        $wineTourStructuredData = [
            '@context' => 'https://schema.org',
            '@type' => 'FoodEvent',
            'name' => __('ui.wine_tour_og_title'),
            'description' => __('ui.wine_tour_meta_description'),
            'url' => localized_route('winetour'),
            'image' => [asset('media/vino.webp')],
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
            'organizer' => [
                '@type' => 'Organization',
                'name' => "Il Ciliegio dell'Etna",
                'url' => url('/'),
            ],
            'offers' => [
                '@type' => 'AggregateOffer',
                'lowPrice' => '10',
                'highPrice' => '30',
                'priceCurrency' => 'EUR',
            ],
        ];
    @endphp
    <script type="application/ld+json">
        {!! json_encode($wineTourStructuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>

    <x-header title="{{ __('ui.Wine_Tour') }}" />

    <main class="wine-page">
        <section class="hero">
            <div class="hero-grid">
                <div>
                    <span class="sub-label scritta_verde_medio">{{ __('ui.Degustazioni_Sottotitolo') }}</span>
                    <h1 class="wine-title">
                        <span class="line-1">{{ __('ui.Degustazioni_H1_Line1') }}</span>
                        <span class="line-2">{{ __('ui.Degustazioni_H1_Line2') }}</span>
                    </h1>
                    <p class="lead scritta_verde_scuro">
                        {{ __('ui.Degustazioni_Lead') }}
                    </p>
                    <a class="btn btn-prenota" href="{{ localized_route('contatti') }}">{{ __('ui.Contattaci') }}</a>
                </div>
                <img class="hero-img" src="{{ asset('media/vino.webp') }}" alt="{{ __('ui.Degustazioni_Alt1') }}" />
            </div>
        </section>

        <section id="pacchetti" class="section">
            <div class="cards">
                <article class="card">
                    <span class="badge">{{ __('ui.Degustazione_A_Badge') }}</span>
                    <h3>{{ __('ui.Degustazione_A_Titolo') }}</h3>
                    <div class="price">€ 10,00</div>
                    <ul class="list">
                        <li>{{ __('ui.Degustazione_A_Item1') }}</li>
                        <li>{{ __('ui.Degustazione_A_Item2') }}</li>
                    </ul>
                </article>

                <article class="card">
                    <span class="badge">{{ __('ui.Degustazione_B_Badge') }}</span>
                    <h3>{{ __('ui.Degustazione_B_Titolo') }}</h3>
                    <div class="price">€ 15,00</div>
                    <ul class="list">
                        <li>{{ __('ui.Degustazione_B_Item1') }}</li>
                        <li>{{ __('ui.Degustazione_B_Item2') }}</li>
                        <li>{{ __('ui.Degustazione_B_Item3') }}</li>
                        <li>{{ __('ui.Degustazione_B_Item4') }}</li>
                        <li>{{ __('ui.Degustazione_B_Item5') }}</li>
                        <li>{{ __('ui.Degustazione_B_Item6') }}</li>
                    </ul>
                </article>

                <article class="card">
                    <span class="badge">{{ __('ui.Degustazione_C_Badge') }}</span>
                    <h3>{{ __('ui.Degustazione_C_Titolo') }}</h3>
                    <div class="price">€ 20,00</div>
                    <ul class="list">
                        <li>{{ __('ui.Degustazione_C_Item1') }}</li>
                        <li>{{ __('ui.Degustazione_C_Item2') }}</li>
                        <li>{{ __('ui.Degustazione_C_Item3') }}</li>
                        <li>{{ __('ui.Degustazione_C_Item4') }}</li>
                        <li>{{ __('ui.Degustazione_C_Item5') }}</li>
                        <li>{{ __('ui.Degustazione_C_Item6') }}</li>
                        <li>{{ __('ui.Degustazione_C_Item7') }}</li>
                        <li>{{ __('ui.Degustazione_C_Item8') }}</li>
                    </ul>
                </article>

                <article class="card">
                    <span class="badge">{{ __('ui.Degustazione_D_Badge') }}</span>
                    <h3>{{ __('ui.Degustazione_D_Titolo') }}</h3>
                    <div class="price">€ 30,00</div>
                    <ul class="list">
                        <li>{{ __('ui.Degustazione_D_Item1') }}</li>
                        <li>{{ __('ui.Degustazione_D_Item2') }}</li>
                        <li>{{ __('ui.Degustazione_D_Item3') }}</li>
                        <li>{{ __('ui.Degustazione_D_Item4') }}</li>
                        <li>{{ __('ui.Degustazione_D_Item5') }}</li>
                        <li>{{ __('ui.Degustazione_D_Item6') }}</li>
                        <li>{{ __('ui.Degustazione_D_Item7') }}</li>
                        <li>{{ __('ui.Degustazione_D_Item8') }}</li>
                    </ul>
                </article>
            </div>

            <div class="split wine-split">
                <img class="hero-img" src="{{ asset('media/vino2.webp') }}" alt="{{ __('ui.Degustazioni_Alt2') }}" />
                <div>
                    <h2 class="scritta_verde_scuro">{{ __('ui.Degustazioni_Sezione_Titolo') }}</h2>
                    <p class="lead">
                        {{ __('ui.Degustazioni_Sezione_Lead') }}
                    </p>
                    <p class="note">{{ __('ui.Degustazioni_Nota') }}</p>
                </div>
            </div>
        </section>

        <footer class="wine-footer">
            {{ __('ui.Degustazioni_Footer') }}
        </footer>
    </main>
</x-layout>