<?php

namespace App\Services;

use App\Models\Post;
use App\Models\PostImage;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

/**
 * Gestisce la galleria di immagini allegate a un articolo del blog:
 * validazione, salvataggio (immagine grande + miniatura), didascalie,
 * rimozioni e ordinamento.
 *
 * Campi del form gestiti:
 *  - gallery[]                     nuovi file
 *  - gallery_captions[i]           didascalia del nuovo file con indice i
 *  - gallery_existing[id][caption] didascalia di un'immagine già salvata
 *  - gallery_remove[]              id delle immagini da eliminare
 *  - gallery_order                 ordine finale, es. "e12,n0,e7,n1"
 *                                  (e = esistente per id, n = nuovo per indice)
 */
class PostGallery
{
    private const INPUT_KEYS = [
        'gallery',
        'gallery_captions',
        'gallery_existing',
        'gallery_remove',
        'gallery_order',
    ];

    /**
     * Le migrazioni della galleria sono state eseguite?
     *
     * Finché mancano la tabella "post_images" o la colonna "posts.user_id"
     * la galleria resta disattivata e il blog funziona come prima, invece
     * di andare in errore. Il risultato positivo viene messo in cache
     * (svuotata da "php artisan optimize:clear" / "cache:clear").
     */
    public static function isReady(): bool
    {
        return once(function () {
            if (Cache::get('blog_gallery_schema_ready')) {
                return true;
            }

            $ready = Schema::hasTable('post_images') && Schema::hasColumn('posts', 'user_id');
            if ($ready) {
                Cache::forever('blog_gallery_schema_ready', true);
            }

            return $ready;
        });
    }

    /**
     * La richiesta contiene modifiche alla galleria?
     */
    public function hasInput(Request $request): bool
    {
        foreach (self::INPUT_KEYS as $key) {
            if ($request->hasFile($key) || filled($request->input($key))) {
                return true;
            }
        }

        return false;
    }

    public function rules(): array
    {
        $config = config('blog.gallery');

        return [
            'gallery' => ['nullable', 'array', 'max:' . $config['max_images']],
            'gallery.*' => [
                'file',
                'image',
                'mimes:' . implode(',', $config['mimes']),
                'max:' . $config['max_file_size_kb'],
            ],
            'gallery_captions' => ['nullable', 'array'],
            'gallery_captions.*' => ['nullable', 'string', 'max:255'],
            'gallery_existing' => ['nullable', 'array'],
            'gallery_existing.*.caption' => ['nullable', 'string', 'max:255'],
            'gallery_remove' => ['nullable', 'array'],
            'gallery_remove.*' => ['integer'],
            'gallery_order' => ['nullable', 'string', 'max:2000', 'regex:/^([en]\d+)?(,[en]\d+)*$/'],
        ];
    }

    public function messages(): array
    {
        $config = config('blog.gallery');
        $maxMb = rtrim(rtrim(number_format($config['max_file_size_kb'] / 1024, 1, ',', ''), '0'), ',');

        return [
            'gallery.max' => 'Puoi allegare al massimo ' . $config['max_images'] . ' immagini.',
            'gallery.*.uploaded' => 'Il caricamento di un\'immagine della galleria non è riuscito (file troppo grande per il server?).',
            'gallery.*.image' => 'Ogni file della galleria deve essere un\'immagine.',
            'gallery.*.mimes' => 'Formati ammessi per la galleria: ' . implode(', ', $config['mimes']) . '.',
            'gallery.*.max' => 'Ogni immagine della galleria può pesare al massimo ' . $maxMb . ' MB.',
            'gallery_captions.*.max' => 'La didascalia può contenere al massimo 255 caratteri.',
            'gallery_existing.*.caption.max' => 'La didascalia può contenere al massimo 255 caratteri.',
            'gallery_order.regex' => 'Ordine della galleria non valido.',
        ];
    }

    /**
     * Verifica che, dopo rimozioni e aggiunte, il totale non superi il limite.
     *
     * @throws ValidationException
     */
    public function ensureWithinLimit(Request $request, ?Post $post = null): void
    {
        $max = config('blog.gallery.max_images');
        $existingIds = $post ? $post->images()->pluck('id') : collect();
        $removing = $this->idsToRemove($request, $existingIds)->count();
        $adding = count($request->file('gallery', []));

        if ($existingIds->count() - $removing + $adding > $max) {
            throw ValidationException::withMessages([
                'gallery' => 'Puoi allegare al massimo ' . $max . ' immagini per articolo '
                    . '(attualmente ' . ($existingIds->count() - $removing) . ').',
            ]);
        }
    }

    /**
     * Applica al post rimozioni, didascalie, nuovi upload e ordine.
     */
    public function sync(Post $post, Request $request): void
    {
        $existing = $post->images()->get()->keyBy('id');

        // 1. Rimozioni (il modello PostImage cancella anche i file)
        foreach ($this->idsToRemove($request, $existing->keys()) as $id) {
            $existing->pull($id)->delete();
        }

        // 2. Didascalie delle immagini già presenti
        foreach ((array) $request->input('gallery_existing', []) as $id => $data) {
            $image = $existing->get((int) $id);
            if ($image) {
                $image->caption = $this->cleanCaption($data['caption'] ?? null);
                $image->save();
            }
        }

        // 3. Nuovi file
        $captions = (array) $request->input('gallery_captions', []);
        $nextPosition = ($existing->max('position') ?? -1) + 1;
        $new = [];
        foreach ($request->file('gallery', []) as $index => $file) {
            $new[$index] = $this->store($post, $file, $captions[$index] ?? null, $nextPosition++);
        }

        // 4. Ordine
        $this->applyOrder($existing, collect($new), (string) $request->input('gallery_order', ''));
    }

    public function store(Post $post, UploadedFile $file, ?string $caption, int $position): PostImage
    {
        $config = config('blog.gallery');
        $manager = new ImageManager(new Driver());
        $directory = 'blog_gallery/' . $post->id;
        $name = (string) Str::uuid();
        $disk = Storage::disk('public');

        if ($file->getMimeType() === 'image/gif') {
            // Le GIF vengono conservate così come sono, per non perdere l'animazione.
            $path = $directory . '/' . $name . '.gif';
            $disk->put($path, file_get_contents($file->getRealPath()));
        } else {
            $path = $directory . '/' . $name . '.webp';
            $image = $manager->read($file->getPathname());
            $image->scaleDown($config['full_max_dimension'], $config['full_max_dimension']);
            $disk->put($path, (string) $image->toWebp($config['quality']));
        }

        $thumbPath = $directory . '/thumbs/' . $name . '.webp';
        $thumb = $manager->read($file->getPathname());
        $thumb->cover($config['thumb_width'], $config['thumb_height']);
        $disk->put($thumbPath, (string) $thumb->toWebp($config['quality']));

        return $post->images()->create([
            'path' => $path,
            'thumb_path' => $thumbPath,
            'caption' => $this->cleanCaption($caption),
            'position' => $position,
        ]);
    }

    private function applyOrder(Collection $existing, Collection $new, string $order): void
    {
        $ordered = collect();

        foreach (array_filter(explode(',', $order)) as $token) {
            $id = (int) substr($token, 1);
            $image = $token[0] === 'e' ? $existing->get($id) : $new->get($id);
            if ($image && ! $ordered->contains(fn($item) => $item->is($image))) {
                $ordered->push($image);
            }
        }

        // Le immagini non citate nell'ordine finiscono in coda, nell'ordine attuale.
        $remaining = $existing->values()->merge($new->values())
            ->reject(fn($image) => $ordered->contains(fn($item) => $item->is($image)))
            ->sortBy('position');

        $ordered->merge($remaining)->values()->each(function (PostImage $image, int $position) {
            if ($image->position !== $position) {
                $image->position = $position;
                $image->save();
            }
        });
    }

    private function idsToRemove(Request $request, Collection $existingIds): Collection
    {
        return collect((array) $request->input('gallery_remove', []))
            ->map(fn($id) => (int) $id)
            ->unique()
            ->filter(fn($id) => $existingIds->contains($id))
            ->values();
    }

    private function cleanCaption(?string $caption): ?string
    {
        $caption = trim(strip_tags((string) $caption));

        return $caption === '' ? null : Str::limit($caption, 255, '');
    }
}
