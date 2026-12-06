<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MULTIPLE UPLOAD: 1 menu bisa punya banyak gambar -> tabel terpisah (relasi one-to-many)
        Schema::create('menu_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_makanan_id')
                  ->constrained('menu_makanans')
                  ->cascadeOnDelete();
            $table->string('path'); // contoh: menu-images/XyZ789.jpg
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_images');
    }
};
