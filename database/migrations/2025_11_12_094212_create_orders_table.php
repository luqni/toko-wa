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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel users
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');

            // Total jumlah pesanan
            $table->decimal('total_amount', 15, 2);

            // Nomor WhatsApp pelanggan
            $table->string('whatsapp_number', 20);

            // Status pesanan: pending, completed, cancelled
            $table->enum('status', ['pending', 'completed', 'cancelled'])
                  ->default('pending');

            // Waktu pembuatan dan pembaruan otomatis
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
