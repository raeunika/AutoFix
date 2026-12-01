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
        if (Schema::hasColumn('produks', 'kategori_id')) {
            return;
        }
        Schema::table('produks', function (Blueprint $table) {
            $table->foreignId('kategori_id')
                ->nullable()
                ->after('id')
                ->constrained('kategoris')
                ->restrictOnDelete(); // database juga menolak hapus kategori yang masih dipakai
        });
    }

    public function down(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kategori_id');
        });
    }
};
