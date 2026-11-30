<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Festività
    |--------------------------------------------------------------------------
    |
    | Ogni festività è una coppia di immagini (sinistra / destra) con una data
    | di scadenza opzionale. Le immagini vengono convertite in WebP e salvate
    | sul disco "public" (servite dalla rotta "uploads.serve").
    |
    */

    // Dimensione massima di ogni file caricato, in kilobyte (5120 = 5 MB)
    'max_file_size_kb' => (int) env('FESTIVITA_MAX_FILE_SIZE_KB', 5120),

    // Formati accettati
    'mimes' => ['jpg', 'jpeg', 'png', 'webp'],

    // Lato massimo dell'immagine salvata
    'max_dimension' => 1600,

    // Qualità WebP (0-100)
    'quality' => 82,

    // Fuso orario usato per stabilire quando una festività è scaduta
    // (l'applicazione lavora in UTC, la struttura è in Italia).
    'timezone' => 'Europe/Rome',

];
