<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Pulizia delle festività scadute (record + immagini). Se sul server non è
// attivo il cron dello scheduler, la stessa pulizia avviene comunque durante
// le visite (vedi Festivity::purgeExpiredThrottled).
Schedule::command('festivita:pulisci')->dailyAt('00:10')->timezone(config('festivita.timezone'));
