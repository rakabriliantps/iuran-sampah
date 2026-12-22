<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('iurans', function (Blueprint $table) {
            $table->id();

            $table->string('nama_iuran', 100);
            $table->unsignedBigInteger('nominal');
            $table->text('deskripsi')->nullable();

            $table->date('berlaku_mulai')->nullable();
            $table->date('berlaku_sampai')->nullable();

            $table->boolean('aktif')->default(true)->index();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('iurans');
    }
};