<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1 paket catering bisa punya banyak gambar (one-to-many)
        Schema::create('paket_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paket_catering_id')
                  ->constrained('paket_caterings')
                  ->cascadeOnDelete();
            $table->string('path'); // contoh: paket-images/AbC123.jpg
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paket_images');
    }
};
