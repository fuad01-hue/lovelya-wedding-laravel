<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('barang_inventaris', 'divisi')) {
            Schema::table('barang_inventaris', function (Blueprint $table) {
                $table->enum('divisi', ['Dekor', 'MUA'])->default('Dekor')->after('kategori');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('barang_inventaris', 'divisi')) {
            Schema::table('barang_inventaris', function (Blueprint $table) {
                $table->dropColumn('divisi');
            });
        }
    }
};
