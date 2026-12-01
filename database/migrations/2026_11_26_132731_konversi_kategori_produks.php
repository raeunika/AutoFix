<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Ambil semua nama kategori teks lama, jadikan baris di tabel kategoris
        $namaLama = DB::table('produks')
            ->whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->pluck('kategori');

        foreach ($namaLama as $asli) {
            $nama = trim($asli);

            $id = DB::table('kategoris')->where('nama', $nama)->value('id');

            if (! $id) {
                $slugDasar = Str::slug($nama) ?: 'kategori';
                $slug = $slugDasar;
                $counter = 1;

                while (DB::table('kategoris')->where('slug', $slug)->exists()) {
                    $slug = "{$slugDasar}-{$counter}";
                    $counter++;
                }

                $id = DB::table('kategoris')->insertGetId([
                    'nama' => $nama,
                    'slug' => $slug,
                    'status' => 'aktif',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // 2. Hubungkan produk lama ke kategori barunya
            DB::table('produks')->where('kategori', $asli)->update(['kategori_id' => $id]);
        }

        // 3. Kolom teks lama sudah tidak dipakai
        Schema::table('produks', function (Blueprint $table) {
            $table->dropColumn('kategori');
        });
    }

    public function down(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->string('kategori')->nullable();
        });
    }
};