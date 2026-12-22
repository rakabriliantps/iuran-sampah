<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();

            $table->string('kode_transaksi', 50)->unique();

            $table->foreignId('tagihan_id')
                ->constrained('tagihans')
                ->restrictOnDelete();

            $table->dateTime('tanggal_bayar')->nullable();

            $table->unsignedBigInteger('jumlah_bayar');

            $table->string('metode', 30)->default('tunai');

            $table->string('status', 30)
                ->default('menunggu_verifikasi')
                ->index();

            $table->string('bukti_pembayaran')->nullable();

            $table->text('catatan')->nullable();

            $table->foreignId('diverifikasi_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('diverifikasi_pada')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};