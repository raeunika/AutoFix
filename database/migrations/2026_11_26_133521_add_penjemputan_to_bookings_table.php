<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->boolean('butuh_jemput')->default(false)->after('status');
            $table->text('alamat_jemput')->nullable()->after('butuh_jemput');
            // menunggu | dijemput | selesai (null jika tidak pakai jemput)
            $table->string('status_jemput')->nullable()->after('alamat_jemput');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['butuh_jemput', 'alamat_jemput', 'status_jemput']);
        });
    }
};