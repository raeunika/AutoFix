<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->string('kurir', 20)->nullable();
            $table->string('layanan', 50)->nullable();
            $table->unsignedInteger('ongkir')->default(0);
            $table->string('tujuan_id', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->dropColumn(['kurir', 'layanan', 'ongkir', 'tujuan_id']);
        });
    }
};