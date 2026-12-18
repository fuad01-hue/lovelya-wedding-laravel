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
        'keterangan',
    ];

    public function pesanan()
    {
        return $this->belongsTo(PesananJadwal::class, 'id_pesanan', 'id_pesanan');
    }
}
