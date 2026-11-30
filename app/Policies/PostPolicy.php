<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    /**
     * Può aggiungere, rimuovere, riordinare e modificare le immagini della galleria?
     *
     * Solo l'autore dell'articolo. I post creati prima dell'introduzione
     * del campo "user_id" non hanno un autore: restano gestibili da
     * qualunque utente autenticato (come il resto dell'articolo).
     */
    public function manageGallery(User $user, Post $post): bool
    {
        if ($post->user_id === null) {
            return true;
        }

        return $post->user_id === $user->id;
    }
}
