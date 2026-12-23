<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanan_jadwal', function (Blueprint $table) {
            if (!Schema::hasColumn('pesanan_jadwal', 'skema_pembayaran')) {
                $table->string('skema_pembayaran', 20)->default('dp')->after('status_pembayaran');
            }
            if (!Schema::hasColumn('pesanan_jadwal', 'persen_dp')) {
                $table->unsignedTinyInteger('persen_dp')->nullable()->default(30)->after('skema_pembayaran');
            }
            if (!Schema::hasColumn('pesanan_jadwal', 'nominal_rencana_dp')) {
                $table->unsignedBigInteger('nominal_rencana_dp')->nullable()->after('persen_dp');
            }
            if (!Schema::hasColumn('pesanan_jadwal', 'batas_dp')) {
                $table->dateTime('batas_dp')->nullable()->after('nominal_rencana_dp');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pesanan_jadwal', function (Blueprint $table) {
            $drops = [];
            foreach (['skema_pembayaran', 'persen_dp', 'nominal_rencana_dp', 'batas_dp'] as $col) {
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
