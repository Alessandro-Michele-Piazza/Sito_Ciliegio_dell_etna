@php
    $mimesAccept = collect(config('festivita.mimes'))
        ->map(fn($ext) => 'image/' . ($ext === 'jpg' ? 'jpeg' : $ext))
        ->unique()
        ->implode(',');
    $maxMb = rtrim(rtrim(number_format(config('festivita.max_file_size_kb') / 1024, 1, ',', ''), '0'), ',');
    $today = \App\Models\Festivity::today();
@endphp

{{-- Pannello di gestione delle festività: accessibile solo agli admin (rotta protetta da "auth") --}}
<x-layout title="Gestione festività">
    <x-header title="Pannello di Controllo Festività" />

    <div class="edit-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="mb-3">
                        <a href="{{ localized_route('festivita') }}" class="btn btn-outline-secondary rounded-pill">
                            <i class="fas fa-arrow-left me-2"></i>Torna alla pagina Festività
                        </a>
                    </div>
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
                </div>
            </div>
        </div>
    </div>

    @if ($schemaReady)
        {{-- Salvataggio globale, sempre a portata di mano mentre si scorre --}}
        <button type="submit" form="festivita-admin-form" class="btn btn-warning edit-fab shadow">
            💾 SALVA TUTTO
        </button>
    @endif
</x-layout>
