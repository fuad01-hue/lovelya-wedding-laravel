<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('barang_inventaris') && !Schema::hasColumn('barang_inventaris', 'keterangan_kondisi')) {
            Schema::table('barang_inventaris', function (Blueprint $table) {
                $table->text('keterangan_kondisi')->nullable()->after('kondisi');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('barang_inventaris') && Schema::hasColumn('barang_inventaris', 'keterangan_kondisi')) {
            Schema::table('barang_inventaris', function (Blueprint $table) {
                $table->dropColumn('keterangan_kondisi');
            });
        }
    }
};
