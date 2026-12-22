<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('iurans', 'tanggal_jatuh_tempo')) {
            Schema::table('iurans', function (Blueprint $table) {
                $table->date('tanggal_jatuh_tempo')->nullable();
            });
        }

        if (!Schema::hasColumn('iurans', 'cakupan')) {
            Schema::table('iurans', function (Blueprint $table) {
                $table->string('cakupan', 180)->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('iurans', 'tanggal_jatuh_tempo')) {
            Schema::table('iurans', function (Blueprint $table) {
                $table->dropColumn('tanggal_jatuh_tempo');
            });
        }

        if (Schema::hasColumn('iurans', 'cakupan')) {
            Schema::table('iurans', function (Blueprint $table) {
                $table->dropColumn('cakupan');
            });
        }
    }
};