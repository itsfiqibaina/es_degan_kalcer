<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi')->unique();
            $table->foreignId('id_menu')
                ->constrained('menu')
                ->cascadeOnDelete();
            $table->json('menu');
            $table->integer('total_harga');
            $table->enum('metode_pembayaran', [
                'Cash',
                'QRIS'
            ]);
            $table->string('dana_reference_no')->nullable();
            $table->string('dana_partner_reference_no')->nullable();
            $table->string('dana_payment_status')->nullable();
            $table->dateTime('dana_expired_at')->nullable();
            $table->dateTime('tanggal');
            $table->enum('status', [
                'Diproses',
                'Selesai',
                'Dibatalkan'
            ])->default('Diproses');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};