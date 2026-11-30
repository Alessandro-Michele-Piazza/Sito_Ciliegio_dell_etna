<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('festivities', function (Blueprint $table) {
            // Titolo della festività (mostrato sopra la coppia di immagini).
            // Nullable solo per le eventuali festività create prima di questo campo.
            $table->string('title', 120)->nullable()->after('id');
        });
    }

    public function down(): void
    {
        Schema::table('festivities', function (Blueprint $table) {
            $table->dropColumn('title');
        });
    }
};
