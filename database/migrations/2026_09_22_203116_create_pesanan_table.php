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
        Schema::create('pesanan', function (Blueprint $table) {
    $table->id();
    $table->string('kode_pesanan')->unique();
    $table->foreignId('user_id')->constrained('users');
    $table->string('nama_penerima');
    $table->string('no_telepon');
    $table->text('alamat');
    $table->unsignedInteger('total');
    $table->enum('status', ['menunggu_pembayaran', 'dibayar', 'dibatalkan'])->default('menunggu_pembayaran');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
