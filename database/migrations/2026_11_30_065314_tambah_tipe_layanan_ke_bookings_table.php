<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // bengkel | jemput | home_service
        if (! Schema::hasColumn('bookings', 'tipe_layanan')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->string('tipe_layanan')->default('bengkel');
            });
        }

        if (! Schema::hasColumn('bookings', 'alamat_layanan')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->text('alamat_layanan')->nullable();
            });
        }

        // status khusus penjemputan: menunggu | dijemput | selesai
        if (! Schema::hasColumn('bookings', 'status_jemput')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->string('status_jemput')->nullable();
            });
        }

        // pindahkan data dari kolom migration lama (kalau sempat dijalankan)
        if (Schema::hasColumn('bookings', 'butuh_jemput')) {
            DB::table('bookings')->where('butuh_jemput', 1)->update([
                'tipe_layanan'   => 'jemput',
                'alamat_layanan' => DB::raw('alamat_jemput'),
            ]);

            Schema::table('bookings', function (Blueprint $table) {
                $table->dropColumn(['butuh_jemput', 'alamat_jemput']);
            });
        }
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['tipe_layanan', 'alamat_layanan', 'status_jemput']);
        });
    }
};