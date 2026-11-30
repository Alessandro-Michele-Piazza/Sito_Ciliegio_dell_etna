<nav class="navbar " id="navbar">
    <div class="navbar-left d-none d-md-block">
        <a class="navbar-brand" href="{{ localized_route('home') }}">
            <img src="{{ asset('images/logo_ciliegio.webp') }}" alt="Logo Il Ciliegio dell'Etna" class="icona_navbar"
                width="425" height="586" decoding="async" fetchpriority="high">
        </a>
    </div>

    <div class="navbar-right">
        <a class="btn btn-prenota" href="https://ilciliegiodelletna.beddy.io?lang={{ app()->getLocale() }}">
            {{ __('ui.Prenota_ora') }}
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#navbarOffcanvas"
            aria-controls="navbarOffcanvas" aria-label="Toggle navigation">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>
</nav>

<!-- Offcanvas Menu -->
<div class="offcanvas offcanvas-end navbar-offcanvas" tabindex="-1" id="navbarOffcanvas"
    aria-labelledby="navbarOffcanvasLabel" data-bs-backdrop="true">

    <div class="offcanvas-header">
        <a href="{{ localized_route('home') }}">
            <img src="{{ asset('images/logo_ciliegio.webp') }}" alt="Logo" class="offcanvas-logo" width="425"
                height="586" decoding="async">
        </a>
        <button type="button" class="btn-close-offcanvas" data-bs-dismiss="offcanvas" aria-label="Close">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <div class="offcanvas-body">
        <div class="offcanvas-nav-wrapper">
            <ul class="offcanvas-nav">
                <li class="d-sm-none">
                    <a class="offcanvas-link" href="{{ localized_route('home') }}">{{ __('ui.Homepage') }}</a>
                </li>
                <li><a class="offcanvas-link" href="{{ localized_route('stanze') }}">{{ __('ui.Camere') }}</a></li>
                {{-- Festività: nascosta ai visitatori se non ci sono festività attive; sempre visibile agli admin --}}
                @if (auth()->check() || \App\Models\Festivity::hasVisible())
                    <li><a class="offcanvas-link"
                            href="{{ localized_route('festivita') }}">{{ __('ui.Festivita') }}</a></li>
                @endif
                <li><a class="offcanvas-link"
                        href="{{ localized_route('ristorazione') }}">{{ __('ui.Ristorazione') }}</a></li>
                <li><a class="offcanvas-link" href="https://www.tenutadeiciliegi.it" rel="noopener noreferrer"
                        target="_blank">{{ __('ui.Matrimoni') }}</a></li>
                <li><a class="offcanvas-link"
                        href="{{ localized_route('menu_domenicale') }}">{{ __('ui.Menu_domenicale') }}</a>
                </li>
                <li><a class="offcanvas-link" href="{{ localized_route('blog.index') }}">Blog</a></li>
                <li><a class="offcanvas-link" href="{{ localized_route('esperienze') }}">{{ __('ui.Esperienze') }}</a>
                </li>
                <li><a class="offcanvas-link" href="{{ localized_route('eventi') }}">{{ __('ui.Eventi') }}</a></li>

                <li class="offcanvas-divider"></li>

                <li class="offcanvas-section-title">{{ __('ui.Servizi') }}</li>
                <li><a class="offcanvas-link offcanvas-link-sub"
                        href="{{ localized_route('corso_cucina') }}">{{ __('ui.Corsi_di_cucina') }}</a></li>
                <li><a class="offcanvas-link offcanvas-link-sub"
                        href="{{ localized_route('corso_pizzeria') }}">{{ __('ui.Corsi_di_pizzeria') }}</a></li>
                {{-- <li><a class="offcanvas-link offcanvas-link-sub" href="{{ localized_route('winetour') }}">{{ __('ui.Wine_Tour') }}</a></li> --}}

                <li class="offcanvas-divider"></li>

                <li><a class="offcanvas-link" href="{{ localized_route('contatti') }}">{{ __('ui.Contatti') }}</a>
                </li>

                @auth
                    <li class="offcanvas-divider"></li>
                    <li>
                        <a class="offcanvas-link" href="{{ route('blog.create') }}">
                            <i class="fas fa-plus-circle me-1"></i> {{ __('ui.blog_new_article') }}
                        </a>
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" id="form-logout">
                            @csrf
                        </form>
                        <a class="offcanvas-link offcanvas-link-logout" href="#" id="logout-link">
                            {{ __('ui.logout') }}
                        </a>
                    </li>
                @endauth
            </ul>
        </div>

        <div class="offcanvas-cta">
            <a class="btn btn-prenota w-100" href="https://ilciliegiodelletna.beddy.io?lang={{ app()->getLocale() }}">
                {{ __('ui.Prenota_ora') }}
            </a>
        </div>
    </div>
</div>
