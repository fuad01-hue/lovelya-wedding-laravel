<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanan_jadwal', function (Blueprint $table) {
            if (!Schema::hasColumn('pesanan_jadwal', 'batas_dp')) {
                $table->dateTime('batas_dp')->nullable()->after('created_at');
            }
            if (!Schema::hasColumn('pesanan_jadwal', 'alasan_batal')) {
                $table->text('alasan_batal')->nullable()->after('batas_dp');
            }
            if (!Schema::hasColumn('pesanan_jadwal', 'dibatalkan_pada')) {
                $table->dateTime('dibatalkan_pada')->nullable()->after('alasan_batal');
            }
            if (!Schema::hasColumn('pesanan_jadwal', 'dibatalkan_oleh')) {
                $table->string('dibatalkan_oleh', 100)->nullable()->after('dibatalkan_pada');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pesanan_jadwal', function (Blueprint $table) {
            $drops = [];
            foreach (['batas_dp', 'alasan_batal', 'dibatalkan_pada', 'dibatalkan_oleh'] as $col) {
                if (Schema::hasColumn('pesanan_jadwal', $col)) {
                    $drops[] = $col;
                }
            }
            if (!empty($drops)) {
                $table->dropColumn($drops);
            }
        });
    }
};
