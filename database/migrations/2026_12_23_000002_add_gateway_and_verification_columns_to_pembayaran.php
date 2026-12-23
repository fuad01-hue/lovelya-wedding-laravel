<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            if (!Schema::hasColumn('pembayaran', 'status_verifikasi')) {
                $table->string('status_verifikasi', 25)->default('Terverifikasi')->after('status_pembayaran');
            }
            if (!Schema::hasColumn('pembayaran', 'sumber_input')) {
                $table->string('sumber_input', 20)->default('admin')->after('status_verifikasi');
            }
            if (!Schema::hasColumn('pembayaran', 'gateway_order_id')) {
                $table->string('gateway_order_id', 100)->nullable()->unique()->after('sumber_input');
            }
            if (!Schema::hasColumn('pembayaran', 'gateway_transaction_status')) {
                $table->string('gateway_transaction_status', 40)->nullable()->after('gateway_order_id');
            }
            if (!Schema::hasColumn('pembayaran', 'gateway_payment_type')) {
                $table->string('gateway_payment_type', 40)->nullable()->after('gateway_transaction_status');
            }
            if (!Schema::hasColumn('pembayaran', 'bukti_transfer')) {
                $table->string('bukti_transfer', 255)->nullable()->after('gateway_payment_type');
            }
            if (!Schema::hasColumn('pembayaran', 'diverifikasi_oleh')) {
                $table->unsignedBigInteger('diverifikasi_oleh')->nullable()->after('bukti_transfer');
            }
            if (!Schema::hasColumn('pembayaran', 'diverifikasi_pada')) {
                $table->dateTime('diverifikasi_pada')->nullable()->after('diverifikasi_oleh');
            }
            if (!Schema::hasColumn('pembayaran', 'catatan_verifikasi')) {
                $table->text('catatan_verifikasi')->nullable()->after('diverifikasi_pada');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $drops = [];
            $cols = [
                'status_verifikasi',
                'sumber_input',
                'gateway_order_id',
                'gateway_transaction_status',
                'gateway_payment_type',
                'bukti_transfer',
                'diverifikasi_oleh',
                'diverifikasi_pada',
                'catatan_verifikasi',
            ];
            foreach ($cols as $col) {
                if (Schema::hasColumn('pembayaran', $col)) {
                    $drops[] = $col;
                }
            }
            if (!empty($drops)) {
                $table->dropColumn($drops);
            }
        });
    }
};
