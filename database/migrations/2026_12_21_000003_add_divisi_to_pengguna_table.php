<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('pengguna', 'divisi')) {
            Schema::table('pengguna', function (Blueprint $table) {
                $table->enum('divisi', ['Dekor', 'MUA'])->nullable()->default(null)->after('peran');
            });
        }

        // Pengisian idempoten berdasarkan username (tanpa ID hardcoded)
        DB::table('pengguna')->where('username', 'mua_rina')->update(['divisi' => 'MUA']);
        DB::table('pengguna')->where('username', 'dekor_andi')->update(['divisi' => 'Dekor']);
    }

    public function down(): void
    {
        if (Schema::hasColumn('pengguna', 'divisi')) {
            Schema::table('pengguna', function (Blueprint $table) {
                $table->dropColumn('divisi');
            });
        }
    }
};
