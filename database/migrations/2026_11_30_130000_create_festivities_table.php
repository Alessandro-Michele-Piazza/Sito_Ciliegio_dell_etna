<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('festivities', function (Blueprint $table) {
            $table->id();
            // Coppia di immagini: una a sinistra e una a destra.
            // Nullable perché l'admin può eliminare una singola immagine.
            $table->string('left_image')->nullable();
            $table->string('right_image')->nullable();
            // Ultimo giorno di visibilità (incluso). Null = nessuna scadenza.
            $table->date('expires_on')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('festivities');
    }
};
