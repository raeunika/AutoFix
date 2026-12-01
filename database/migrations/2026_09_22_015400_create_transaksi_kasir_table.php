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
    if (!Schema::hasTable('transaksi_kasir')) {
        Schema::create('transaksi_kasir', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_transaksi');
            $table->string('nama_pembeli')->nullable();
            $table->enum('metode_bayar', ['tunai', 'qris']);
            $table->unsignedInteger('total');
            $table->unsignedInteger('uang_dibayar')->nullable();
            $table->unsignedInteger('kembalian')->nullable();
            $table->unsignedBigInteger('admin_id');
            $table->timestamps();
        });
    }
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_kasir');
    }
};
