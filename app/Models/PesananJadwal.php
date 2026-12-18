<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananJadwal extends Model
{
    protected $table = 'pesanan_jadwal';
    protected $primaryKey = 'id_pesanan';
    public $timestamps = false;

    protected $fillable = [
        'id_klien',
        'id_paket',
        'tanggal_acara',
        'slot_waktu',
        'lokasi_acara',
        'catatan_dekorasi',
        'status_pesanan',
        'total_tagihan',
        'status_pembayaran',
    ];

    public function klien()
    {
        return $this->belongsTo(Klien::class, 'id_klien', 'id_klien');
    }

    public function paket()
    {
        return $this->belongsTo(PaketLayanan::class, 'id_paket', 'id_paket');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'id_pesanan', 'id_pesanan');
    }

    public function penugasanTim()
    {
        return $this->hasMany(PenugasanTim::class, 'id_pesanan', 'id_pesanan');
    }
}
