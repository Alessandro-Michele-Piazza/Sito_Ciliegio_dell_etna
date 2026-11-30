<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/**
 * Una festività: coppia di immagini (sinistra / destra) mostrata nel
 * carosello della pagina "Festività", con data di scadenza opzionale.
 *
 * @property string|null $title
 * @property string|null $left_image
 * @property string|null $right_image
 * @property Carbon|null $expires_on
 */
class Festivity extends Model
{
    public const SIDES = ['left', 'right'];

    protected $fillable = [
        'title',
        'left_image',
        'right_image',
        'expires_on',
    ];

    protected function casts(): array
    {
        return [
            'expires_on' => 'date',
        ];
    }

    /**
     * Data odierna nel fuso orario della struttura (Y-m-d).
     */
    public static function today(): string
    {
        return Carbon::now(config('festivita.timezone'))->toDateString();
    }

    /**
     * Festività visibili: senza scadenza o con scadenza da oggi in poi.
     * L'esclusione avviene in query, quindi una festività scaduta non viene
     * mostrata nemmeno prima che la pulizia automatica la elimini.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where(function (Builder $query) {
            $query->whereNull('expires_on')->orWhereDate('expires_on', '>=', self::today());
        });
    }

    public function scopeExpired(Builder $query): Builder
    {
        return $query->whereNotNull('expires_on')->whereDate('expires_on', '<', self::today());
    }

    /**
     * Ordine di visualizzazione: prima quelle che scadono prima,
     * poi quelle senza scadenza, a parità di data la più vecchia.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderByRaw('expires_on is null')->orderBy('expires_on')->orderBy('id');
    }

    /**
     * Le migrazioni sono state eseguite? Finché manca la tabella (o il titolo) la funzionalità
     * resta spenta invece di mandare in errore il sito (il deploy non esegue
     * le migrazioni). Il risultato positivo resta in cache.
     */
    public static function isReady(): bool
    {
        return once(function () {
            if (Cache::get('festivities_schema_ready_v2')) {
                return true;
            }

            $ready = Schema::hasTable('festivities') && Schema::hasColumn('festivities', 'title');
            if ($ready) {
                Cache::forever('festivities_schema_ready_v2', true);
            }

            return $ready;
        });
    }

    /**
     * Festività attive, nell'ordine di visualizzazione (vuota se la tabella non esiste).
     */
    public static function visible(): Collection
    {
        if (! self::isReady()) {
            return new Collection();
        }

        return static::query()->active()->ordered()->get();
    }

    /**
     * Esiste almeno una festività da mostrare? (sidebar e home)
     */
    public static function hasVisible(): bool
    {
        return self::isReady() && static::query()->active()->exists();
    }

    /**
     * Elimina le festività scadute (record e file). Restituisce quante ne ha eliminate.
     */
    public static function purgeExpired(): int
    {
        if (! self::isReady()) {
            return 0;
        }

        $expired = static::query()->expired()->get();
        $expired->each->delete();

        return $expired->count();
    }

    /**
     * Pulizia "opportunistica" eseguita al massimo una volta all'ora durante
     * le visite, utile se sul server non è attivo lo scheduler (cron).
     */
    public static function purgeExpiredThrottled(): void
    {
        if (self::isReady() && Cache::add('festivities_purge_lock', true, now()->addHour())) {
            self::purgeExpired();
        }
    }

    /**
     * Titolo da mostrare (per le festività create prima del campo "title" usa quello generico).
     */
    public function displayTitle(): string
    {
        return filled($this->title) ? $this->title : __('ui.Festivita');
    }

    public function imagePath(string $side): ?string
    {
        return $this->{$side . '_image'};
    }

    /**
     * Immagini presenti, nell'ordine sinistra → destra.
     *
     * @return array<string, string> lato => percorso
     */
    public function images(): array
    {
        return collect(self::SIDES)
            ->mapWithKeys(fn(string $side) => [$side => $this->imagePath($side)])
            ->filter()
            ->all();
    }

    public function hasImages(): bool
    {
        return $this->images() !== [];
    }

    protected static function booted(): void
    {
        // Eliminando la festività si eliminano anche i file dallo storage.
        static::deleted(function (Festivity $festivity) {
            $paths = array_values($festivity->images());
            if ($paths !== []) {
                Storage::disk('public')->delete($paths);
            }
        });
    }
}
