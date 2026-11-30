@props(['post' => null])

{{--
    Gestione della galleria immagini di un articolo (form di creazione e modifica).
    Logica lato client in resources/js/blog-gallery-admin.js; lato server in App\Services\PostGallery.
--}}
@php
    $config = config('blog.gallery');
    $images = $post?->images ?? collect();
    $accept = collect($config['mimes'])
        ->map(fn($ext) => 'image/' . ($ext === 'jpg' ? 'jpeg' : $ext))
        ->unique()
        ->implode(',');
    $maxMb = rtrim(rtrim(number_format($config['max_file_size_kb'] / 1024, 1, ',', ''), '0'), ',');
    $galleryErrors = collect($errors->get('gallery'))
        ->merge(collect($errors->get('gallery.*'))->flatten())
        ->merge(collect($errors->get('gallery_*'))->flatten())
        ->unique();
@endphp

@if (! \App\Services\PostGallery::isReady())
    <div class="mb-4">
        <span class="form-label fw-semibold d-block">Galleria immagini</span>
        <p class="form-text text-muted mt-0">
            <i class="fas fa-info-circle me-1" aria-hidden="true"></i>
            La galleria sarà disponibile dopo l'aggiornamento del database (migrazioni da eseguire).
        </p>
    </div>
@else
<fieldset class="mb-4 blog-gallery-manager" data-gallery-manager
    data-max-images="{{ $config['max_images'] }}"
    data-max-size="{{ $config['max_file_size_kb'] * 1024 }}"
    data-max-size-label="{{ $maxMb }} MB"
    data-mimes="{{ $accept }}">

    <legend class="form-label fw-semibold fs-6 mb-1">Galleria immagini</legend>
    <p class="form-text text-muted mt-0 mb-2" id="gallery-help">
        Opzionale. Fino a {{ $config['max_images'] }} immagini ({{ implode(', ', $config['mimes']) }}),
        max {{ $maxMb }} MB ciascuna. Trascinale o usa le frecce per riordinarle.
        La didascalia viene usata anche come testo alternativo.
        @if ($post)
            Le modifiche alla galleria vengono salvate quando aggiorni l'articolo.
        @endif
    </p>

    <div class="input-group">
        <span class="input-group-text bg-light"><i class="fas fa-images text-muted" aria-hidden="true"></i></span>
        <input type="file" name="gallery[]" id="gallery" multiple accept="{{ $accept }}"
            aria-describedby="gallery-help gallery-feedback"
            class="form-control @if ($galleryErrors->isNotEmpty()) is-invalid @endif" data-gallery-input>
    </div>

    <div id="gallery-feedback" class="small text-danger mt-1" data-gallery-feedback role="status" aria-live="polite"></div>
    @foreach ($galleryErrors as $message)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @endforeach

    <p class="small text-muted mt-2 mb-1">
        <span data-gallery-count>{{ $images->count() }}</span> / {{ $config['max_images'] }} immagini
    </p>

    <ul class="blog-gallery-manager__list" data-gallery-list aria-label="Immagini della galleria">
        @foreach ($images as $image)
            <li class="blog-gallery-manager__item" data-token="e{{ $image->id }}">
                <span class="blog-gallery-manager__handle" data-gallery-handle title="Trascina per riordinare" aria-hidden="true">
                    <i class="fas fa-grip-vertical"></i>
                </span>
                <img src="{{ route('uploads.serve', $image->thumb_path) }}" alt="" class="blog-gallery-manager__thumb"
                    loading="lazy" width="96" height="72">
                <div class="blog-gallery-manager__fields">
                    <label class="visually-hidden" for="gallery-caption-e{{ $image->id }}">Didascalia dell'immagine</label>
                    <input type="text" id="gallery-caption-e{{ $image->id }}" class="form-control form-control-sm"
                        name="gallery_existing[{{ $image->id }}][caption]"
                        value="{{ old('gallery_existing.' . $image->id . '.caption', $image->caption) }}"
                        maxlength="255" placeholder="Didascalia / testo alternativo (opzionale)">
                </div>
                <div class="blog-gallery-manager__actions">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-gallery-move="up" aria-label="Sposta prima">
                        <i class="fas fa-arrow-up" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-gallery-move="down" aria-label="Sposta dopo">
                        <i class="fas fa-arrow-down" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" data-gallery-remove aria-label="Rimuovi immagine">
                        <i class="fas fa-trash-alt" aria-hidden="true"></i>
                    </button>
                </div>
            </li>
        @endforeach
    </ul>

    <input type="hidden" name="gallery_order" value="" data-gallery-order>
    <div data-gallery-removed></div>
    <div class="visually-hidden" aria-live="polite" data-gallery-announcer></div>

    {{-- Modello per le immagini appena selezionate (non ancora caricate) --}}
    <template data-gallery-template>
        <li class="blog-gallery-manager__item blog-gallery-manager__item--new">
            <span class="blog-gallery-manager__handle" data-gallery-handle title="Trascina per riordinare" aria-hidden="true">
                <i class="fas fa-grip-vertical"></i>
            </span>
            <img src="" alt="" class="blog-gallery-manager__thumb" width="96" height="72">
            <div class="blog-gallery-manager__fields">
                <span class="badge text-bg-light border mb-1 blog-gallery-manager__badge">Nuova</span>
                <label class="visually-hidden" data-gallery-caption-label>Didascalia dell'immagine</label>
                <input type="text" class="form-control form-control-sm" data-gallery-caption maxlength="255"
                    placeholder="Didascalia / testo alternativo (opzionale)">
            </div>
            <div class="blog-gallery-manager__actions">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-gallery-move="up" aria-label="Sposta prima">
                    <i class="fas fa-arrow-up" aria-hidden="true"></i>
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" data-gallery-move="down" aria-label="Sposta dopo">
                    <i class="fas fa-arrow-down" aria-hidden="true"></i>
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger" data-gallery-remove aria-label="Rimuovi immagine">
                    <i class="fas fa-trash-alt" aria-hidden="true"></i>
                </button>
            </div>
        </li>
    </template>
</fieldset>
@endif
