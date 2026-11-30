@php
    $firstImage = optional($festivities->first())->images();
    $ogImagePath = $firstImage ? reset($firstImage) : null;
    $mimesAccept = collect(config('festivita.mimes'))
        ->map(fn($ext) => 'image/' . ($ext === 'jpg' ? 'jpeg' : $ext))
        ->unique()
        ->implode(',');
    $maxMb = rtrim(rtrim(number_format(config('festivita.max_file_size_kb') / 1024, 1, ',', ''), '0'), ',');
    $today = \App\Models\Festivity::today();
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

        {{-- GESTIONE (solo admin) --}}
        @auth
            <section id="gestione-festivita" class="festivita-admin mt-5">
                <div class="edit-card">
                    <h2 class="h4 fw-bold mb-1 scritta_verde_scuro">
                        <i class="fas fa-images me-2 text-success"></i>Gestione festività
                    </h2>
                    <p class="text-muted small mb-4">
                        Ogni festività è una coppia di immagini (sinistra e destra). Formati {{ implode(', ', config('festivita.mimes')) }},
                        max {{ $maxMb }} MB ciascuna. Dopo la data di scadenza (inclusa) la festività viene nascosta ed
                        eliminata automaticamente insieme alle immagini.
                    </p>

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Chiudi"></button>
                        </div>
                    @endif

                    @if (! $schemaReady)
                        <div class="alert alert-warning border-0 shadow-sm mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            La gestione delle festività sarà disponibile dopo l'aggiornamento del database (migrazioni da eseguire).
                        </div>
                    @else
                        {{-- Nuova festività --}}
                        @php $createErrors = $errors->festivityCreate; @endphp
                        <form action="{{ route('festivita.store') }}" method="POST" enctype="multipart/form-data"
                            class="festivita-admin__new p-3 p-md-4 rounded-4 mb-4">
                            @csrf
                            <h3 class="h6 text-uppercase fw-bold text-muted mb-3">Nuova festività</h3>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="new-title" class="form-label fw-semibold">Titolo</label>
                                    <input type="text" name="title" id="new-title" maxlength="120" required
                                        value="{{ $createErrors->any() ? old('title') : '' }}"
                                        placeholder="Es. Pranzo di Natale 2026"
                                        class="form-control @if ($createErrors->has('title')) is-invalid @endif">
                                    @foreach ($createErrors->get('title') as $message)
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @endforeach
                                    <div class="form-text">Mostrato sopra la coppia di immagini.</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="new-left-image" class="form-label fw-semibold">Immagine sinistra</label>
                                    <input type="file" name="left_image" id="new-left-image" accept="{{ $mimesAccept }}" required
                                        class="form-control @if ($createErrors->has('left_image')) is-invalid @endif">
                                    @foreach ($createErrors->get('left_image') as $message)
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @endforeach
                                </div>
                                <div class="col-md-6">
                                    <label for="new-right-image" class="form-label fw-semibold">Immagine destra</label>
                                    <input type="file" name="right_image" id="new-right-image" accept="{{ $mimesAccept }}" required
                                        class="form-control @if ($createErrors->has('right_image')) is-invalid @endif">
                                    @foreach ($createErrors->get('right_image') as $message)
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @endforeach
                                </div>
                                <div class="col-md-6">
                                    <label for="new-expires-on" class="form-label fw-semibold">Data di scadenza
                                        <span class="text-muted fw-normal">(opzionale)</span></label>
                                    <input type="date" name="expires_on" id="new-expires-on" min="{{ $today }}"
                                        value="{{ $createErrors->any() ? old('expires_on') : '' }}"
                                        class="form-control @if ($createErrors->has('expires_on')) is-invalid @endif">
                                    @foreach ($createErrors->get('expires_on') as $message)
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @endforeach
                                    <div class="form-text">Ultimo giorno in cui la festività resta visibile.</div>
                                </div>
                                <div class="col-md-6 d-flex align-items-end">
                                    <button type="submit" class="btn btn-success rounded-pill shadow w-100">
                                        <i class="fas fa-cloud-upload-alt me-2"></i>Pubblica festività
                                    </button>
                                </div>
                            </div>
                        </form>

                        {{-- Festività esistenti --}}
                        <h3 class="h6 text-uppercase fw-bold text-muted mb-3">Festività caricate ({{ $managed->count() }})</h3>

                        @forelse ($managed as $festivity)
                            @php $bag = $errors->{'festivity' . $festivity->id}; @endphp
                            <div class="card festivita-admin__item border-0 shadow-sm rounded-4 mb-3">
                                <div class="card-body p-3 p-md-4">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                        <span class="fw-semibold scritta_verde_scuro">
                                            {{ $festivity->title ?: 'Festività #' . $loop->iteration . ' (senza titolo)' }}
                                            @if ($festivity->expires_on)
                                                <span class="badge rounded-pill ms-1 {{ $festivity->expires_on->toDateString() < $today ? 'text-bg-danger' : 'text-bg-light border' }}">
                                                    <i class="far fa-calendar-alt me-1"></i>
                                                    {{ $festivity->expires_on->toDateString() < $today ? 'Scaduta il' : 'Visibile fino al' }}
                                                    {{ $festivity->expires_on->format('d/m/Y') }}
                                                </span>
                                            @else
                                                <span class="badge rounded-pill text-bg-light border ms-1">Nessuna scadenza</span>
                                            @endif
                                        </span>
                                        <form action="{{ route('festivita.destroy', $festivity) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill"
                                                data-confirm="Eliminare l'intera festività (entrambe le immagini)?">
                                                <i class="fas fa-trash-alt me-1"></i>Elimina coppia
                                            </button>
                                        </form>
                                    </div>

                                    <div class="row g-3">
                                        @foreach (\App\Models\Festivity::SIDES as $side)
                                            @php $path = $festivity->imagePath($side); @endphp
                                            <div class="col-6">
                                                <div class="festivita-admin__thumb">
                                                    @if ($path)
                                                        <img src="{{ route('uploads.serve', $path) }}"
                                                            alt="Immagine {{ $side === 'left' ? 'sinistra' : 'destra' }}" loading="lazy">
                                                    @else
                                                        <span class="text-muted small"><i class="far fa-image me-1"></i>Nessuna immagine</span>
                                                    @endif
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center mt-2">
                                                    <span class="small text-muted">{{ $side === 'left' ? 'Sinistra' : 'Destra' }}</span>
                                                    @if ($path)
                                                        <form action="{{ route('festivita.destroy_image', [$festivity, $side]) }}"
                                                            method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                                aria-label="Elimina immagine {{ $side === 'left' ? 'sinistra' : 'destra' }}"
                                                                data-confirm="Eliminare questa immagine?">
                                                                <i class="fas fa-trash-alt" aria-hidden="true"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    {{-- Modifica titolo, sostituzione immagini e data di scadenza --}}
                                    <form action="{{ route('festivita.update', $festivity) }}" method="POST"
                                        enctype="multipart/form-data" class="mt-3 pt-3 border-top">
                                        @csrf
                                        @method('PUT')
                                        <div class="row g-2 align-items-end">
                                            <div class="col-12">
                                                <label for="f{{ $festivity->id }}-title" class="form-label small mb-1">Titolo</label>
                                                <input type="text" name="title" id="f{{ $festivity->id }}-title" maxlength="120" required
                                                    value="{{ $bag->any() ? old('title') : $festivity->title }}"
                                                    class="form-control form-control-sm @if ($bag->has('title')) is-invalid @endif">
                                                @foreach ($bag->get('title') as $message)
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @endforeach
                                            </div>
                                            @foreach (\App\Models\Festivity::SIDES as $side)
                                                <div class="col-md-4">
                                                    <label for="f{{ $festivity->id }}-{{ $side }}" class="form-label small mb-1">
                                                        {{ $festivity->imagePath($side) ? 'Sostituisci' : 'Carica' }}
                                                        {{ $side === 'left' ? 'sinistra' : 'destra' }}
                                                    </label>
                                                    <input type="file" name="{{ $side }}_image" id="f{{ $festivity->id }}-{{ $side }}"
                                                        accept="{{ $mimesAccept }}"
                                                        class="form-control form-control-sm @if ($bag->has($side . '_image')) is-invalid @endif">
                                                    @foreach ($bag->get($side . '_image') as $message)
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @endforeach
                                                </div>
                                            @endforeach
                                            <div class="col-md-2">
                                                <label for="f{{ $festivity->id }}-expires" class="form-label small mb-1">Scadenza</label>
                                                <input type="date" name="expires_on" id="f{{ $festivity->id }}-expires"
                                                    min="{{ $today }}" value="{{ $festivity->expires_on?->toDateString() }}"
                                                    class="form-control form-control-sm @if ($bag->has('expires_on')) is-invalid @endif">
                                                @foreach ($bag->get('expires_on') as $message)
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @endforeach
                                            </div>
                                            <div class="col-md-2">
                                                <button type="submit" class="btn btn-sm btn-success rounded-pill w-100">
                                                    <i class="fas fa-save me-1"></i>Salva
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted mb-0">
                                Nessuna festività caricata: finché la pagina è vuota, la voce "Festività" e la sezione in
                                home sono visibili solo a te.
                            </p>
                        @endforelse
                    @endif
                </div>
            </section>

            <a href="#gestione-festivita" class="btn btn-warning edit-fab shadow">
                🔧 GESTISCI FESTIVITÀ
            </a>
        @endauth
    </div>
</x-layout>
