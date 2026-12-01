<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jam_bookings', function (Blueprint $table) {
            $table->id();
            $table->time('jam')->unique();
            $table->unsignedTinyInteger('kuota')->default(5);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        // isi awal sesuai tampilan sekarang
        foreach (['09:00', '09:30', '10:00', '10:30', '11:00', '11:30', '14:00', '14:30', '15:00', '15:30'] as $jam) {
            DB::table('jam_bookings')->insert([
                'jam'        => $jam . ':00',
                'kuota'      => 5,
                'aktif'      => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('jam_bookings');
    }
};