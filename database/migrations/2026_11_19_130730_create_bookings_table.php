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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('montir_id')->nullable()->constrained('montirs')->nullOnDelete();
            $table->date('tanggal');
            $table->string('waktu', 5); // contoh: "09:00"
            $table->string('status')->default('menunggu'); // menunggu, dikonfirmasi, selesai, dibatalkan
            $table->timestamps();

            // mempercepat hitungan job montir per hari
            $table->index(['montir_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
