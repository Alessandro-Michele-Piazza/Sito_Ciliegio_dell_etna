<?php

namespace App\Console\Commands;

use App\Models\Festivity;
use Illuminate\Console\Command;

class PurgeExpiredFestivities extends Command
{
    protected $signature = 'festivita:pulisci';

    protected $description = 'Elimina le festività scadute (record e immagini nello storage)';

    public function handle(): int
    {
        $count = Festivity::purgeExpired();

        $this->info("Festività scadute eliminate: {$count}");

        return self::SUCCESS;
    }
}
