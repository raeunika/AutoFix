<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('detail_transaksi_kasir', function (Blueprint $table) {
    $table->id();
    $table->foreignId('transaksi_kasir_id')->constrained('transaksi_kasir')->cascadeOnDelete();
    $table->foreignId('sparepart_id')->constrained('produks');
    $table->string('nama_sparepart');
    $table->unsignedInteger('harga_satuan');
    $table->unsignedInteger('qty');
    $table->unsignedInteger('subtotal');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_transaksi_kasir');
    }
};
