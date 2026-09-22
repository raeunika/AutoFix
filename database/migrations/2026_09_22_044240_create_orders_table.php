<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();          // dipakai sebagai order_id Midtrans
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('nama');
            $table->string('telepon', 20);
            $table->string('alamat');
            $table->string('kota');
            $table->string('kode_pos', 10);
            $table->string('metode_pengiriman', 20);

            $table->string('kode_promo')->nullable();
            $table->unsignedBigInteger('subtotal');
            $table->unsignedBigInteger('ongkir');
            $table->unsignedBigInteger('diskon')->default(0);
            $table->unsignedBigInteger('total');

            $table->string('status', 20)->default('pending')->index();
            $table->string('snap_token')->nullable();
            $table->string('payment_type', 50)->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('produk_id');
            $table->string('nama');
            $table->unsignedBigInteger('harga');       // snapshot harga saat checkout
            $table->unsignedInteger('qty');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};