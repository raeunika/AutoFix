<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('pengaturans', 'jam_operasional')) {
            Schema::table('pengaturans', function (Blueprint $table) {
                $table->json('jam_operasional')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('pengaturans', 'jam_operasional')) {
            Schema::table('pengaturans', function (Blueprint $table) {
                $table->dropColumn('jam_operasional');
            });
        }
    }
};
