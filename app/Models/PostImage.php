<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class PostImage extends Model
{
    protected $fillable = [
        'path',
        'thumb_path',
        'caption',
        'position',
    ];

    protected function casts(): array
    {
        return [
            'position' => 'integer',
        ];
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    /**
     * Testo alternativo: la didascalia se presente, altrimenti un testo generico.
     */
    public function altText(int $number, string $postTitle): string
    {
        return filled($this->caption)
            ? $this->caption
            : html_entity_decode($postTitle) . ' – immagine ' . $number;
    }

    protected static function booted()
    {
        // Quando un'immagine viene eliminata, rimuoviamo anche i file fisici.
        static::deleted(function (PostImage $image) {
            Storage::disk('public')->delete(array_filter([$image->path, $image->thumb_path]));
        });
    }
}
