<?php

namespace App\Models;

use App\Services\PostGallery;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Post extends Model
{
    /**
     * I campi che possono essere scritti massivamente.
     * Senza questo, il metodo Post::create() o $post->save() 
     * potrebbe bloccare i dati per sicurezza.
     */
    protected $fillable = [
        'title',
        'slug',
        'content',
        'image'
    ];

    /**
     * Autore dell'articolo (null per i post creati prima dell'introduzione del campo).
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Immagini allegate (galleria), nell'ordine scelto dall'autore.
     */
    public function images(): HasMany
    {
        return $this->hasMany(PostImage::class)->orderBy('position')->orderBy('id');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class)->withTimestamps();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Il metodo "booted" viene richiamato automaticamente da Laravel.
     * Lo usiamo per agganciare degli "eventi" al ciclo di vita del modello.
     */
    protected static function booted()
    {
        /**
         * Evento "deleting": viene eseguito UN ISTANTE PRIMA 
         * che il record venga rimosso dal database.
         */
        static::deleting(function ($post) {
            // Elimina le immagini della galleria una per una, così scatta
            // l'evento del modello PostImage che rimuove i file dallo storage.
            if (PostGallery::isReady()) {
                $post->images()->get()->each->delete();
                Storage::disk('public')->deleteDirectory('blog_gallery/' . $post->id);
            }

            // Se il post ha un percorso immagine salvato...
            if ($post->image) {
                // ...elimina il file fisico dalla cartella storage/app/public/blog_images
                Storage::disk('public')->delete($post->image);
            }
        });

        static::deleted(function () {
            Tag::pruneOrphans();
        });
    }
}
