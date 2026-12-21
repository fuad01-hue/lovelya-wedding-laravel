<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('penugasan_tim') && !Schema::hasColumn('penugasan_tim', 'diterima_pada')) {
            Schema::table('penugasan_tim', function (Blueprint $table) {
                $table->dateTime('diterima_pada')->nullable()->after('peran_penugasan');
            });
        }

        if (Schema::hasTable('pengguna') && !Schema::hasColumn('pengguna', 'no_wa')) {
            Schema::table('pengguna', function (Blueprint $table) {
                $table->string('no_wa', 25)->nullable()->after('divisi');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('penugasan_tim') && Schema::hasColumn('penugasan_tim', 'diterima_pada')) {
            Schema::table('penugasan_tim', function (Blueprint $table) {
                $table->dropColumn('diterima_pada');
            });
        }

        if (Schema::hasTable('pengguna') && Schema::hasColumn('pengguna', 'no_wa')) {
            Schema::table('pengguna', function (Blueprint $table) {
                $table->dropColumn('no_wa');
            });
        }
    }
};