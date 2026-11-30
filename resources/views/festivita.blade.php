@php
    $firstImage = optional($festivities->first())->images();
    $ogImagePath = $firstImage ? reset($firstImage) : null;
@endphp

<x-layout title="{{ __('ui.festivita_page_title') }}" metaDescription="{{ __('ui.festivita_meta_description') }}"
    ogTitle="{{ __('ui.Festivita') }} | Il Ciliegio dell'Etna" ogDescription="{{ __('ui.festivita_meta_description') }}"
    ogImage="{{ $ogImagePath ? route('uploads.serve', $ogImagePath) : asset('images/logo_ciliegio_og.jpg') }}"
    canonical="{{ localized_route('festivita') }}">
    <x-header title="{{ __('ui.Festivita') }}" />

    <div class="festivita-page container py-5">

        {{-- CAROSELLO: una slide per festività, con le due immagini affiancate --}}
        @if ($festivities->isNotEmpty())
            <div id="festivitaCarousel" class="carousel slide festivita-carousel" data-bs-ride="false"
                data-bs-interval="false" data-bs-touch="true" data-bs-keyboard="true" data-aos="fade-up"
                data-aos-duration="1500" data-aos-once="true">

                <div class="carousel-inner">
                    @foreach ($festivities as $festivity)
                        @php $images = $festivity->images(); @endphp
                        <div class="carousel-item @if ($loop->first) active @endif"
                            role="group" aria-roledescription="slide"
                            aria-label="{{ $festivity->displayTitle() }} ({{ $loop->iteration }} / {{ $loop->count }})">
                            <h2 class="festivita-title text-center">{{ $festivity->displayTitle() }}</h2>
                            <div class="divider-short mx-auto mb-4"></div>
                            <div class="row g-3 g-md-4 justify-content-center align-items-center">
                                @foreach (array_values($images) as $index => $path)
                                    <div class="col-12 col-md-6">
                                        <div class="festivita-frame">
                                            <img src="{{ route('uploads.serve', $path) }}" class="festivita-img"
                                                alt="{{ $festivity->displayTitle() }}@if (count($images) > 1) – {{ $index + 1 }}/{{ count($images) }}@endif"
                                                @if ($loop->parent->first) fetchpriority="high" loading="eager" @else loading="lazy" @endif
                                                decoding="async">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($festivities->count() > 1)
                    <button class="carousel-control-prev festivita-control" type="button"
                        data-bs-target="#festivitaCarousel" data-bs-slide="prev">
                        <span class="festivita-control__icon" aria-hidden="true"><i class="fas fa-chevron-left"></i></span>
                        <span class="visually-hidden">{{ __('ui.festivita_prev') }}</span>
                    </button>
                    <button class="carousel-control-next festivita-control" type="button"
                        data-bs-target="#festivitaCarousel" data-bs-slide="next">
                        <span class="festivita-control__icon" aria-hidden="true"><i class="fas fa-chevron-right"></i></span>
                        <span class="visually-hidden">{{ __('ui.festivita_next') }}</span>
                    </button>

                    <div class="carousel-indicators festivita-indicators">
                        @foreach ($festivities as $festivity)
                            <button type="button" data-bs-target="#festivitaCarousel"
                                data-bs-slide-to="{{ $loop->index }}" @if ($loop->first) class="active" aria-current="true" @endif
                                aria-label="{{ __('ui.festivita_goto', ['number' => $loop->iteration]) }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        {{-- Pagina ancora vuota: la vede solo l'admin --}}
        @auth
            @if ($festivities->isEmpty())
                <div class="alert alert-light border text-center shadow-sm rounded-4 py-4">
                    <i class="fas fa-eye-slash me-2" aria-hidden="true"></i>
                    Nessuna festività attiva: la pagina è visibile solo agli admin.
                    Usa il pulsante <strong>Gestisci festività</strong> per caricarne una.
                </div>
            @endif
        @endauth
    </div>

    @auth
        <a href="{{ route('festivita.edit') }}" class="btn btn-warning edit-fab shadow">
            🔧 GESTISCI FESTIVITÀ
        </a>
    @endauth
</x-layout>
