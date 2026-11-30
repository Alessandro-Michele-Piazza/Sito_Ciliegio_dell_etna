<?php

namespace App\Http\Controllers;

use App\Models\Festivity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class FestivityController extends Controller
{
    /**
     * Pagina pubblica: carosello delle coppie di immagini.
     * Senza festività attive la pagina è accessibile solo agli admin
     * (per caricare la prima); i visitatori tornano alla home.
     */
    public function index(): View|RedirectResponse
    {
        Festivity::purgeExpiredThrottled();

        $festivities = Festivity::visible()->filter->hasImages()->values();

        if ($festivities->isEmpty() && ! auth()->check()) {
            return redirect(localized_route('home'));
        }

        return view('festivita', [
            'festivities' => $festivities,
            // Per l'admin: tutte le festività salvate (anche quelle già scadute ma non ancora ripulite)
            'managed' => auth()->check() && Festivity::isReady()
                ? Festivity::query()->ordered()->get()
                : collect(),
            'schemaReady' => Festivity::isReady(),
        ]);
    }

    /**
     * Nuova festività: entrambe le immagini obbligatorie.
     */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(Festivity::isReady(), 503, 'Migrazioni da eseguire.');

        $validated = $request->validateWithBag('festivityCreate', [
            'title' => ['required', 'string', 'max:120'],
            'left_image' => ['required', ...$this->imageRules()],
            'right_image' => ['required', ...$this->imageRules()],
            'expires_on' => ['nullable', 'date', 'after_or_equal:' . Festivity::today()],
        ], $this->messages());

        Festivity::create([
            'title' => $this->cleanTitle($validated['title']),
            'left_image' => $this->storeImage($request->file('left_image')),
            'right_image' => $this->storeImage($request->file('right_image')),
            'expires_on' => $validated['expires_on'] ?? null,
        ]);

        return back()->with('success', 'Festività pubblicata.');
    }

    /**
     * Modifica: sostituzione di una o entrambe le immagini e/o della data di scadenza.
     */
    public function update(Request $request, Festivity $festivity): RedirectResponse
    {
        $validated = $request->validateWithBag('festivity' . $festivity->id, [
            'title' => ['required', 'string', 'max:120'],
            'left_image' => ['nullable', ...$this->imageRules()],
            'right_image' => ['nullable', ...$this->imageRules()],
            'expires_on' => ['nullable', 'date', 'after_or_equal:' . Festivity::today()],
        ], $this->messages());

        $oldPaths = [];
        foreach (Festivity::SIDES as $side) {
            $file = $request->file($side . '_image');
            if ($file) {
                $oldPaths[] = $festivity->imagePath($side);
                $festivity->{$side . '_image'} = $this->storeImage($file);
            }
        }

        $festivity->title = $this->cleanTitle($validated['title']);
        $festivity->expires_on = $validated['expires_on'] ?? null;
        $festivity->save();

        $oldPaths = array_filter($oldPaths);
        if ($oldPaths !== []) {
            Storage::disk('public')->delete($oldPaths);
        }

        return back()->with('success', 'Festività aggiornata.');
    }

    /**
     * Elimina l'intera coppia (il modello rimuove anche i file).
     */
    public function destroy(Festivity $festivity): RedirectResponse
    {
        $festivity->delete();

        return back()->with('success', 'Festività eliminata.');
    }

    /**
     * Elimina una sola immagine della coppia. Se non ne resta nessuna,
     * la festività viene eliminata del tutto.
     */
    public function destroyImage(Festivity $festivity, string $side): RedirectResponse
    {
        abort_unless(in_array($side, Festivity::SIDES, true), 404);

        $path = $festivity->imagePath($side);
        if ($path) {
            $festivity->{$side . '_image'} = null;

            if ($festivity->hasImages()) {
                $festivity->save();
                Storage::disk('public')->delete($path);
            } else {
                $festivity->delete();
                Storage::disk('public')->delete($path);

                return back()->with('success', 'Festività eliminata (non conteneva altre immagini).');
            }
        }

        return back()->with('success', 'Immagine eliminata.');
    }

    private function imageRules(): array
    {
        return [
            'file',
            'image',
            'mimes:' . implode(',', config('festivita.mimes')),
            'max:' . config('festivita.max_file_size_kb'),
        ];
    }

    private function messages(): array
    {
        $maxMb = rtrim(rtrim(number_format(config('festivita.max_file_size_kb') / 1024, 1, ',', ''), '0'), ',');

        return [
            'title.required' => 'Inserisci il titolo della festività.',
            'title.max' => 'Il titolo può contenere al massimo 120 caratteri.',
            'left_image.required' => 'Carica l\'immagine di sinistra.',
            'right_image.required' => 'Carica l\'immagine di destra.',
            '*.uploaded' => 'Caricamento non riuscito (file troppo grande per il server?).',
            '*.image' => 'Il file deve essere un\'immagine.',
            '*.mimes' => 'Formati ammessi: ' . implode(', ', config('festivita.mimes')) . '.',
            '*.max' => 'Ogni immagine può pesare al massimo ' . $maxMb . ' MB.',
            'expires_on.date' => 'Data di scadenza non valida.',
            'expires_on.after_or_equal' => 'La data di scadenza non può essere nel passato.',
        ];
    }

    private function cleanTitle(string $title): string
    {
        return Str::limit(trim(strip_tags($title)), 120, '');
    }

    /**
     * Ridimensiona e converte l'immagine in WebP sul disco "public".
     */
    private function storeImage(UploadedFile $file): string
    {
        $path = 'festivita/' . Str::uuid() . '.webp';

        $image = (new ImageManager(new Driver()))->read($file->getPathname());
        $image->scaleDown(config('festivita.max_dimension'), config('festivita.max_dimension'));
        Storage::disk('public')->put($path, (string) $image->toWebp(config('festivita.quality')));

        return $path;
    }
}
