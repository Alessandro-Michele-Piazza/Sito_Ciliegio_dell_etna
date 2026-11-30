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
                        {{--
                            Un unico form per tutto: nuova festività (opzionale) e modifiche a quelle esistenti,
                            con un solo pulsante "Salva tutte le modifiche". Le eliminazioni usano form separati
                            (in fondo, fuori da questo form) collegati ai pulsanti tramite l'attributo "form".
                        --}}
                        <form id="festivita-admin-form" action="{{ route('festivita.save') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            @if ($errors->any())
                                <div class="alert alert-danger border-0 shadow-sm" role="alert">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    Nessuna modifica è stata salvata: correggi i campi evidenziati e salva di nuovo
                                    (le immagini selezionate vanno riselezionate).
                                </div>
                            @endif

                            {{-- Nuova festività (opzionale) --}}
                            <div class="festivita-admin__new p-3 p-md-4 rounded-4 mb-4">
                                <h3 class="h6 text-uppercase fw-bold text-muted mb-1">Nuova festività</h3>
                                <p class="small text-muted mb-3">Lascia vuoto se non devi aggiungerne una.</p>
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label for="new-title" class="form-label fw-semibold">Titolo</label>
                                        <input type="text" name="new[title]" id="new-title" maxlength="120"
                                            value="{{ old('new.title') }}" placeholder="Es. Pranzo di Natale 2026"
                                            class="form-control @error('new.title') is-invalid @enderror">
                                        @error('new.title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    @foreach (\App\Models\Festivity::SIDES as $side)
                                        <div class="col-md-6">
                                            <label for="new-{{ $side }}-image" class="form-label fw-semibold">
                                                Immagine {{ $side === 'left' ? 'sinistra' : 'destra' }}
                                            </label>
                                            <input type="file" name="new[{{ $side }}_image]" id="new-{{ $side }}-image"
                                                accept="{{ $mimesAccept }}"
                                                class="form-control @error('new.' . $side . '_image') is-invalid @enderror">
                                            @error('new.' . $side . '_image')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    @endforeach
                                    <div class="col-md-6">
                                        <label for="new-expires-on" class="form-label fw-semibold">Data di scadenza
                                            <span class="text-muted fw-normal">(opzionale)</span></label>
                                        <input type="date" name="new[expires_on]" id="new-expires-on" min="{{ $today }}"
                                            value="{{ old('new.expires_on') }}"
                                            class="form-control @error('new.expires_on') is-invalid @enderror">
                                        @error('new.expires_on')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Ultimo giorno in cui la festività resta visibile.</div>
                                    </div>
                                </div>
                            </div>

                            {{-- Festività esistenti --}}
                            <h3 class="h6 text-uppercase fw-bold text-muted mb-1">Festività caricate ({{ $managed->count() }})</h3>
                            @if ($managed->isNotEmpty())
                                <p class="small text-muted mb-3">
                                    Le eliminazioni sono immediate: salva prima le altre modifiche.
                                </p>
                            @endif

                            @forelse ($managed as $festivity)
                                @php
                                    $id = $festivity->id;
                                    $isExpired = $festivity->expires_on && $festivity->expires_on->toDateString() < $today;
                                @endphp
                                <div class="card festivita-admin__item border-0 shadow-sm rounded-4 mb-3">
                                    <div class="card-body p-3 p-md-4">
                                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                            <span class="small fw-semibold text-muted text-uppercase">
                                                Festività {{ $loop->iteration }}
                                                @if ($festivity->expires_on)
                                                    <span class="badge rounded-pill ms-1 {{ $isExpired ? 'text-bg-danger' : 'text-bg-light border' }}">
                                                        <i class="far fa-calendar-alt me-1"></i>
                                                        {{ $isExpired ? 'Scaduta il' : 'Visibile fino al' }}
                                                        {{ $festivity->expires_on->format('d/m/Y') }}
                                                    </span>
                                                @else
                                                    <span class="badge rounded-pill text-bg-light border ms-1">Nessuna scadenza</span>
                                                @endif
                                            </span>
                                            <button type="submit" form="festivita-delete-{{ $id }}"
                                                class="btn btn-sm btn-outline-danger rounded-pill"
                                                data-confirm="Eliminare l'intera festività (entrambe le immagini)?">
                                                <i class="fas fa-trash-alt me-1"></i>Elimina coppia
                                            </button>
                                        </div>

                                        {{-- Titolo, sopra le immagini --}}
                                        <div class="mb-3">
                                            <label for="f{{ $id }}-title" class="form-label fw-semibold">Titolo</label>
                                            <input type="text" name="items[{{ $id }}][title]" id="f{{ $id }}-title"
                                                maxlength="120" required
                                                value="{{ old('items.' . $id . '.title', $festivity->title) }}"
                                                class="form-control @error('items.' . $id . '.title') is-invalid @enderror">
                                            @error('items.' . $id . '.title')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- Immagini: anteprima, sostituzione ed eliminazione --}}
                                        <div class="row g-3">
                                            @foreach (\App\Models\Festivity::SIDES as $side)
                                                @php
                                                    $path = $festivity->imagePath($side);
                                                    $sideLabel = $side === 'left' ? 'sinistra' : 'destra';
                                                    $field = 'items.' . $id . '.' . $side . '_image';
                                                @endphp
                                                <div class="col-md-6">
                                                    <div class="festivita-admin__thumb">
                                                        @if ($path)
                                                            <img src="{{ route('uploads.serve', $path) }}"
                                                                alt="Immagine {{ $sideLabel }}" loading="lazy">
                                                        @else
                                                            <span class="text-muted small"><i class="far fa-image me-1"></i>Nessuna immagine</span>
                                                        @endif
                                                    </div>
                                                    <div class="d-flex justify-content-between align-items-center mt-2 mb-1">
                                                        <label for="f{{ $id }}-{{ $side }}" class="form-label small mb-0">
                                                            {{ $path ? 'Sostituisci' : 'Carica' }} immagine {{ $sideLabel }}
                                                        </label>
                                                        @if ($path)
                                                            <button type="submit" form="festivita-delete-{{ $id }}-{{ $side }}"
                                                                class="btn btn-sm btn-outline-danger"
                                                                aria-label="Elimina immagine {{ $sideLabel }}"
                                                                data-confirm="Eliminare questa immagine?">
                                                                <i class="fas fa-trash-alt" aria-hidden="true"></i>
                                                            </button>
                                                        @endif
                                                    </div>
                                                    <input type="file" name="items[{{ $id }}][{{ $side }}_image]"
                                                        id="f{{ $id }}-{{ $side }}" accept="{{ $mimesAccept }}"
                                                        class="form-control form-control-sm @error($field) is-invalid @enderror">
                                                    @error($field)
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            @endforeach
                                        </div>

                                        <div class="mt-3" style="max-width: 16rem">
                                            <label for="f{{ $id }}-expires" class="form-label small mb-1">Data di scadenza</label>
                                            <input type="date" name="items[{{ $id }}][expires_on]" id="f{{ $id }}-expires"
                                                value="{{ old('items.' . $id . '.expires_on', $festivity->expires_on?->toDateString()) }}"
                                                class="form-control form-control-sm @error('items.' . $id . '.expires_on') is-invalid @enderror">
                                            @error('items.' . $id . '.expires_on')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted">
                                    Nessuna festività caricata: finché la pagina è vuota, la voce "Festività" e la sezione in
                                    home sono visibili solo a te.
                                </p>
                            @endforelse

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-success btn-lg rounded-pill shadow">
                                    <i class="fas fa-save me-2"></i>Salva tutte le modifiche
                                </button>
                            </div>
                        </form>

                        {{-- Form di eliminazione (fuori dal form principale: i form non possono essere annidati) --}}
                        @foreach ($managed as $festivity)
                            <form id="festivita-delete-{{ $festivity->id }}" method="POST" class="d-none"
                                action="{{ route('festivita.destroy', $festivity) }}">
                                @csrf
                                @method('DELETE')
                            </form>
                            @foreach (\App\Models\Festivity::SIDES as $side)
                                @if ($festivity->imagePath($side))
                                    <form id="festivita-delete-{{ $festivity->id }}-{{ $side }}" method="POST" class="d-none"
                                        action="{{ route('festivita.destroy_image', [$festivity, $side]) }}">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                @endif
                            @endforeach
                        @endforeach
                    @endif
                </div>
            </section>

            @if ($schemaReady)
                {{-- Salvataggio globale, sempre a portata di mano mentre si scorre --}}
                <button type="submit" form="festivita-admin-form" class="btn btn-warning edit-fab shadow">
                    💾 SALVA TUTTO
                </button>
            @endif
        @endauth
    </div>
</x-layout>
