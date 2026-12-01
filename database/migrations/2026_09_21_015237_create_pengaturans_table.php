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
    if (!Schema::hasTable('pengaturans')) {
        Schema::create('pengaturans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bengkel');
            $table->string('telepon')->nullable();
            $table->text('alamat')->nullable();
            $table->string('email_bengkel')->nullable();
            $table->string('deskripsi')->nullable();
            $table->string('logo')->nullable();
            $table->json('jam_operasional')->nullable();
            $table->boolean('notif_email_booking')->default(true);
            $table->boolean('notif_whatsapp')->default(true);
            $table->boolean('auto_confirm_antrean')->default(true);
            $table->boolean('mode_maintenance')->default(false);
            $table->timestamps();
        });
    }
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaturans');
    }
};
