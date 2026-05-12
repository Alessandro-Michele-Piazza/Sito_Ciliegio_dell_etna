<footer class="footer-modern">
    <div class="container-fluid px-4 px-lg-5 pt-5">
        <!-- RIGA SUPERIORE: LOGO E INFO -->
        <div class="row g-4 mb-2">
            <!-- COLONNA BRAND -->
            <div class="col-lg-4 col-md-12">
                <a href="{{ localized_route('home') }}"> <img src="{{ asset('images/logo_ciliegio.webp') }}"
                        alt="Logo Il Ciliegio dell'Etna" class="footer-logo mb-3" width="425" height="586"
                        loading="lazy" decoding="async"></a>
                <p class="footer-description mb-3">
                    {{ __('ui.footer_scritta') }}
                </p>
                <ul class="footer-commercial list-unstyled">
                    <li>
                        <span class="footer-commercial__title">IL CILIEGIO DELL’ETNA Soc. Agricola S.R.L.</span>
                    </li>

                    <li>
                        <i class="fas fa-id-card"></i>
                        <span>P. IVA e C.F. 05388700873</span>
                    </li>

                    <li>
                        <i class="fas fa-clipboard-list"></i>
                        <span>Iscrizione REA CT - 362901</span>
                    </li>
                    <li>
                        <i class="fas fa-shield-halved"></i>
                        <span>PEC: ciliegiodelletna@pec.it</span>
                    </li>
                </ul>

            </div>

            <!-- COLONNA LINK RAPIDI -->
            <div class="col-lg-2 col-md-6 ms-lg-auto">
                <h5 class="footer-title">{{ __('ui.esplora') }}</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="{{ localized_route('ristorazione') }}">{{ __('ui.ristorazione_footer') }}</a></li>
                    <li><a href="{{ localized_route('stanze') }}">{{ __('ui.le_camere') }}</a></li>
                    <li><a href="{{ localized_route('blog.index') }}">Blog</a></li>
                    <li><a href="{{ localized_route('esperienze') }}">{{ __('ui.Esperienze') }}</a></li>
                    <li><a href="{{ localized_route('eventi') }}">{{ __('ui.Eventi') }}</a></li>
                    <li><a href="{{ localized_route('menu_domenicale') }}">{{ __('ui.Menu_domenicale') }}</a></li>
                    <li><a href="{{ localized_route('corso_cucina') }}">{{ __('ui.Corsi_di_cucina') }}</a></li>
                    <li><a href="{{ localized_route('corso_pizzeria') }}">{{ __('ui.Corsi_di_pizzeria') }}</a></li>
                    <li><a href="https://www.tenutadeiciliegi.it" rel="noopener noreferrer"
                            target="_blank">{{ __('ui.Matrimoni') }}</a></li>
                </ul>
            </div>

            <!-- COLONNA CONTATTI -->
            <div class="col-lg-4 col-md-6">
                <a href="{{ localized_route('contatti') }}">
                    <h5 class="footer-title" id="contatti">{{ __('ui.contatti') }}</h5>
                </a>
                <ul class="list-unstyled footer-contact">
                    <a href="https://maps.app.goo.gl/3xSpixaTwDHq2xfP6">
                        <li id="indicazione_mappa_footer"> <i class="fas fa-map-marker-alt"></i> <span>Via Filippo Meda,
                                88 - 95014 - Giarre (CT)</span></li>
                    </a>
                    <li><i class="fas fa-phone-alt"></i> <span>095 969109 | +39 391 168 6078</span></li>
                    <li><i class="fas fa-envelope"></i> <span>info@ilciliegiodelletna.it</span></li>
                    <li><i class="fas fa-clock"></i> <span>{{ __('ui.orari') }}</span></li>
                </ul>
            </div>
        </div>

        <!-- RIGA INFERIORE: SOCIAL A SINISTRA, LINGUA A DESTRA -->
        <hr class="footer-divider">
        <div class="row align-items-center py-3">
            <div class="col-auto">
                <div class="footer-socials d-flex gap-3">
                    <a href="https://www.facebook.com/ilciliegiodelletna/?locale=it_IT" class="icona_facebook"
                        rel="noopener noreferrer" target="_blank" aria-label="{{ __('ui.footer_facebook_aria') }}"><i
                            class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/ilciliegiodelletna/" class="icona_instagram"
                        rel="noopener noreferrer" target="_blank" aria-label="{{ __('ui.footer_instagram_aria') }}"><i
                            class="fab fa-instagram"></i></a>
                    <a href="https://www.tiktok.com/@il.ciliegio.delle" class="icona_tiktok" rel="noopener noreferrer"
                        target="_blank" aria-label="{{ __('ui.footer_tiktok_aria') }}"><i class="fab fa-tiktok"></i></a>
                    <a href="https://www.youtube.com/watch?v=D07m6Y-4lrc" class="icona_youtube"
                        rel="noopener noreferrer" target="_blank" aria-label="{{ __('ui.footer_youtube_aria') }}"><i
                            class="fab fa-youtube"></i></a>
                </div>
            </div>

            <div class="col-auto ms-auto">
                @php
                    $baseName = current_route_base_name();
                    $routeParams = request()->route() ? request()->route()->parameters() : [];
                    unset($routeParams['locale']);
                    $currentLocale = App::getLocale();
                    $locales = ['it', 'en', 'es', 'fr', 'de'];
                    $countryMap = ['it' => 'it', 'en' => 'gb', 'es' => 'es', 'fr' => 'fr', 'de' => 'de'];
                @endphp

                {{-- Desktop: tutte le bandiere in riga --}}
                <div class="footer-lang-switcher d-none d-md-flex align-items-center gap-2">
                    @foreach ($locales as $loc)
                        @php
                            $countryCode = $countryMap[$loc];
                            $localizedUrl = $baseName ? localized_route_for($loc, $baseName, $routeParams) : url($loc);
                        @endphp
                        <a href="{{ $localizedUrl }}"
                            class="footer-flag{{ $currentLocale === $loc ? ' footer-flag--active' : '' }}"
                            title="{{ strtoupper($loc) }}">
                            <img src="https://flagcdn.com/w40/{{ $countryCode }}.png" alt="{{ strtoupper($loc) }}"
                                width="24" height="18" loading="lazy" decoding="async">
                        </a>
                    @endforeach
                </div>

                {{-- Mobile: dropdown con solo la lingua attiva visibile --}}
                <details class="footer-lang-dropdown d-md-none">
                    <summary class="footer-lang-trigger footer-flag footer-flag--active">
                        <img src="https://flagcdn.com/w40/{{ $countryMap[$currentLocale] }}.png"
                            alt="{{ strtoupper($currentLocale) }}" width="24" height="18" loading="lazy"
                            decoding="async">
                        <span class="footer-lang-caret">&#9650;</span>
                    </summary>
                    <div class="footer-lang-dropdown-menu">
                        @foreach ($locales as $loc)
                            @php
                                $countryCode = $countryMap[$loc];
                                $localizedUrl = $baseName ? localized_route_for($loc, $baseName, $routeParams) : url($loc);
                            @endphp
                            <a href="{{ $localizedUrl }}"
                                class="footer-flag{{ $currentLocale === $loc ? ' footer-flag--active' : '' }}"
                                title="{{ strtoupper($loc) }}">
                                <img src="https://flagcdn.com/w40/{{ $countryCode }}.png"
                                    alt="{{ strtoupper($loc) }}" width="24" height="18" loading="lazy"
                                    decoding="async">
                            </a>
                        @endforeach
                    </div>
                </details>
            </div>
        </div>
    </div>

    <!-- COPYRIGHT -->
    <div class="footer-bottom text-center py-4 mt-4">
        <div class="container">
            <p class="mb-2">
                © {{ date('Y') }} <strong>Il Ciliegio dell'Etna</strong>. {{ __('ui.footer_copyright') }}
                <span class="ms-md-3 d-block d-md-inline">
                    <a href="https://www.iubenda.com/privacy-policy/55795456"
                        class="iubenda-white iubenda-noiframe iubenda-embed" title="Privacy Policy">Privacy Policy</a> |
                    <a href="https://www.iubenda.com/privacy-policy/55795456/cookie-policy"
                        class="iubenda-white iubenda-noiframe iubenda-embed" title="Cookie Policy">Cookie Policy</a>
                </span>
            </p>
            <p class="small opacity-75 mb-0 my-3 ">
                Powered by <a href="https://www.linkedin.com/in/alessandro-michele-piazza-13b751171/" target="_blank"
                    rel="noopener noreferrer" class="text-decoration-none" id="il_mio_nome">Alessandro Michele
                    Piazza</a>
            </p>
        </div>
    </div>

    {{-- Iubenda embed script (per apertura modale dei link Privacy/Cookie Policy) --}}
    <script type="text/javascript">
        (function(w, d) {
            var loader = function() {
                var s = d.createElement("script"),
                    tag = d.getElementsByTagName("script")[0];
                s.src = "https://cdn.iubenda.com/iubenda.js";
                tag.parentNode.insertBefore(s, tag);
            };
            if (w.addEventListener) {
                w.addEventListener("load", loader, false);
            } else if (w.attachEvent) {
                w.attachEvent("onload", loader);
            } else {
                w.onload = loader;
            }
        })(window, document);
    </script>
</footer>
