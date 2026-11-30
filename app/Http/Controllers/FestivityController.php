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

        return view('festivita', ['festivities' => $festivities]);
    }

    /**
     * Pannello di gestione (solo admin, rotta protetta da "auth").
     */
    public function edit(): View
    {
        Festivity::purgeExpiredThrottled();

        $schemaReady = Festivity::isReady();

        return view('festivita-edit', [
            // Tutte le festività salvate (anche quelle già scadute ma non ancora ripulite)
            'managed' => $schemaReady ? Festivity::query()->ordered()->get() : collect(),
            'schemaReady' => $schemaReady,
        ]);
    }

    /**
     * Salvataggio globale del pannello admin, con un solo pulsante:
     *  - new[...]          nuova festività (opzionale: se compilata servono titolo e due immagini)
     *  - items[id][...]    modifiche alle festività esistenti (titolo, sostituzione immagini, scadenza)
     *
     * Se un campo non è valido non viene salvato nulla.
     */
    public function save(Request $request): RedirectResponse
    {
        abort_unless(Festivity::isReady(), 503, 'Migrazioni da eseguire.');

        $today = Festivity::today();
        // Festività presenti nel form, indicizzate per id (quelle eliminate nel frattempo vengono ignorate)
        $submitted = Festivity::query()
            ->whereIn('id', array_map('intval', array_keys((array) $request->input('items', []))))
            ->get()
            ->keyBy('id');

        $rules = [];
        foreach ($submitted as $id => $festivity) {
            $rules["items.$id.title"] = ['required', 'string', 'max:120'];
            $rules["items.$id.left_image"] = ['nullable', ...$this->imageRules()];
            $rules["items.$id.right_image"] = ['nullable', ...$this->imageRules()];
            $rules["items.$id.expires_on"] = [
                'nullable',
                'date',
                // Una data già passata è ammessa solo se non è stata cambiata
                // (festività scaduta non ancora ripulita): non blocca il salvataggio delle altre.
                function (string $attribute, mixed $value, \Closure $fail) use ($festivity, $today) {
                    if ($value && $value !== $festivity->expires_on?->toDateString() && $value < $today) {
                        $fail('La data di scadenza non può essere nel passato.');
                    }
                },
            ];
        }

        $hasNew = filled($request->input('new.title'))
            || filled($request->input('new.expires_on'))
            || $request->hasFile('new.left_image')
            || $request->hasFile('new.right_image');

        if ($hasNew) {
            $rules['new.title'] = ['required', 'string', 'max:120'];
            $rules['new.left_image'] = ['required', ...$this->imageRules()];
            $rules['new.right_image'] = ['required', ...$this->imageRules()];
            $rules['new.expires_on'] = ['nullable', 'date', 'after_or_equal:' . $today];
        }

        $validated = $request->validate($rules, $this->messages());

        // Modifiche alle festività esistenti
        $oldPaths = [];
        foreach ($submitted as $id => $festivity) {
            foreach (Festivity::SIDES as $side) {
                $file = $request->file("items.$id.{$side}_image");
                if ($file) {
                    $oldPaths[] = $festivity->imagePath($side);
                    $festivity->{$side . '_image'} = $this->storeImage($file);
                }
            }

            $festivity->title = $this->cleanTitle($validated['items'][$id]['title']);
            $festivity->expires_on = $validated['items'][$id]['expires_on'] ?? null;
            $festivity->save();
        }

        // Nuova festività
        if ($hasNew) {
            Festivity::create([
                'title' => $this->cleanTitle($validated['new']['title']),
                'left_image' => $this->storeImage($request->file('new.left_image')),
                'right_image' => $this->storeImage($request->file('new.right_image')),
                'expires_on' => $validated['new']['expires_on'] ?? null,
            ]);
        }

        $oldPaths = array_filter($oldPaths);
        if ($oldPaths !== []) {
            Storage::disk('public')->delete($oldPaths);
        }

        return back()->with('success', $hasNew ? 'Modifiche salvate e nuova festività pubblicata.' : 'Modifiche salvate.');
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

        $messages = [
            'title.required' => 'Inserisci il titolo della festività.',
            'title.max' => 'Il titolo può contenere al massimo 120 caratteri.',
            '*_image.uploaded' => 'Caricamento non riuscito (file troppo grande per il server?).',
            '*_image.image' => 'Il file deve essere un\'immagine.',
            '*_image.mimes' => 'Formati ammessi: ' . implode(', ', config('festivita.mimes')) . '.',
            '*_image.max' => 'Ogni immagine può pesare al massimo ' . $maxMb . ' MB.',
            'expires_on.date' => 'Data di scadenza non valida.',
            'expires_on.after_or_equal' => 'La data di scadenza non può essere nel passato.',
        ];

        // Stessi messaggi per la nuova festività ("new.") e per quelle esistenti ("items.{id}.").
        // In Laravel "*" non attraversa i punti, quindi servono entrambi i prefissi.
        $result = [
            'new.left_image.required' => 'Carica l\'immagine di sinistra.',
            'new.right_image.required' => 'Carica l\'immagine di destra.',
        ];
        foreach ($messages as $key => $message) {
            $result['new.' . $key] = $message;
            $result['items.*.' . $key] = $message;
        }

        return $result;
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
