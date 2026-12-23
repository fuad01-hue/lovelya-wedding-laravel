<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();
        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            if (Schema::hasColumn('pembayaran', 'metode_bayar')) {
                DB::statement('ALTER TABLE pembayaran MODIFY metode_bayar VARCHAR(60) NOT NULL');
            }
            if (Schema::hasColumn('pembayaran', 'status_pembayaran')) {
                DB::statement('ALTER TABLE pembayaran MODIFY status_pembayaran VARCHAR(30) NOT NULL');
            }
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();
        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            if (Schema::hasColumn('pembayaran', 'metode_bayar')) {
                DB::statement("ALTER TABLE pembayaran MODIFY metode_bayar VARCHAR(60) NOT NULL");
            }
            if (Schema::hasColumn('pembayaran', 'status_pembayaran')) {
                DB::statement("ALTER TABLE pembayaran MODIFY status_pembayaran VARCHAR(30) NOT NULL");
            }
        }
    }
};
