<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('post_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            $table->string('path');        // immagine grande (disco public)
            $table->string('thumb_path');  // miniatura (disco public)
            $table->string('caption')->nullable(); // didascalia, usata anche come alt text
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();          // created_at = data di caricamento

            $table->index(['post_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('post_images');
    }
};
