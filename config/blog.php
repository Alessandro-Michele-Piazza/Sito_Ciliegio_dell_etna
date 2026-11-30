<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Galleria immagini degli articoli
    |--------------------------------------------------------------------------
    |
    | Limiti per le immagini allegate agli articoli del blog. I file vengono
    | salvati sul disco "public" (serviti dalla rotta "uploads.serve").
    |
    */

    'gallery' => [
        // Numero massimo di immagini per articolo
        'max_images' => (int) env('BLOG_GALLERY_MAX_IMAGES', 20),

        // Dimensione massima di ogni file caricato, in kilobyte (5120 = 5 MB)
        'max_file_size_kb' => (int) env('BLOG_GALLERY_MAX_FILE_SIZE_KB', 5120),

        // Formati accettati
        'mimes' => ['jpg', 'jpeg', 'png', 'webp', 'gif'],

        // Lato massimo dell'immagine grande (ridimensionata in WebP)
        'full_max_dimension' => 1920,

        // Dimensioni della miniatura (ritaglio "cover")
        'thumb_width' => 480,
        'thumb_height' => 360,

        // Qualità WebP (0-100)
        'quality' => 80,
    ],

];
