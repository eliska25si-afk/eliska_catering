<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();               // contoh: INV-20261221-0001
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nama_penerima', 100);
            $table->string('no_hp', 20);
            $table->text('alamat');
            $table->date('tanggal_antar');
            $table->text('catatan')->nullable();
            $table->unsignedBigInteger('total');
            $table->string('status', 20)->default('Menunggu');
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('menu_makanan_id')->nullable()->constrained('menu_makanans')->nullOnDelete();
            $table->string('nama_menu', 100);                   // snapshot, supaya struk tidak berubah
            $table->unsignedInteger('harga');                   // snapshot harga saat pesan
            $table->unsignedInteger('qty');
            $table->unsignedBigInteger('subtotal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
