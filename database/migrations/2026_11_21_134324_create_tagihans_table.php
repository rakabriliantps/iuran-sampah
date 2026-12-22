<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tagihans', function (Blueprint $table) {
            $table->id();

            $table->string('nomor_tagihan', 50)->unique();

            $table->foreignId('warga_id')
                ->constrained('wargas')
                ->restrictOnDelete();

            $table->foreignId('iuran_id')
                ->constrained('iurans')
                ->restrictOnDelete();

            $table->date('periode');
            $table->unsignedBigInteger('nominal');

            $table->date('tanggal_jatuh_tempo')->nullable();

            $table->string('status', 30)
                ->default('belum_bayar')
                ->index();

            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->unique([
                'warga_id',
                'iuran_id',
                'periode'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihans');
    }
};