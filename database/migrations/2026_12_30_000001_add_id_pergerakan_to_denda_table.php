<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('denda') && !Schema::hasColumn('denda', 'id_pergerakan')) {
            Schema::table('denda', function (Blueprint $table) {
                $table->integer('id_pergerakan')->nullable()->index()->after('id_barang');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('denda') && Schema::hasColumn('denda', 'id_pergerakan')) {
            Schema::table('denda', function (Blueprint $table) {
                $table->dropIndex(['id_pergerakan']);
                $table->dropColumn('id_pergerakan');
            });
        }
    }
};
