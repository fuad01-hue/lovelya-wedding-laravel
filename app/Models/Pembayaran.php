<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';
    public $timestamps = false;

    protected $fillable = [
        'id_pesanan',
        'tanggal_bayar',
        'nominal',
        'metode_bayar',
        'no_kuitansi',
        'status_pembayaran',
        'status_verifikasi',
        'sumber_input',
        'gateway_order_id',
        'gateway_transaction_status',
        'gateway_payment_type',
        'bukti_transfer',
        'diverifikasi_oleh',
        'diverifikasi_pada',
        'catatan_verifikasi',
        'keterangan',
    ];

    public function pesanan()
    {
        return $this->belongsTo(PesananJadwal::class, 'id_pesanan', 'id_pesanan');
    }
}
