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
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('plat_nomor', 12)->after('waktu');
            $table->string('jenis_motor', 20)->after('plat_nomor');
            $table->text('keluhan')->nullable()->after('jenis_motor');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['plat_nomor', 'jenis_motor', 'keluhan']);
        });
    }
};
