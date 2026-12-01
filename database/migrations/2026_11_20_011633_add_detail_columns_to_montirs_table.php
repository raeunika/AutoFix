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
        Schema::table('montirs', function (Blueprint $table) {
            $table->string('spesialisasi')->nullable()->after('nama');
            $table->string('no_hp', 20)->nullable()->after('spesialisasi');
            $table->string('status')->default('aktif')->after('no_hp');
            $table->string('foto')->nullable()->after('status');

            $table->dropColumn('aktif');   // <-- taruh di sini
        });
    }

    public function down(): void
    {
        Schema::table('montirs', function (Blueprint $table) {
            $table->dropColumn(['spesialisasi', 'no_hp', 'status', 'foto']);
            $table->boolean('aktif')->default(true);
        });
    }
};
