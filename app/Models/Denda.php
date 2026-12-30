<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Denda extends Model
{
    protected $table = 'denda';
    protected $primaryKey = 'id_denda';
    public $timestamps = false;

    protected $fillable = [
        'id_pesanan',
        'id_barang',
        'id_pergerakan',
        'jenis_denda',
        'jumlah_unit',
        'nominal',
        'catatan',
    ];

    public function barang()
    {
        return $this->belongsTo(BarangInventaris::class, 'id_barang', 'id_barang');
    }

    public function pesanan()
    {
        return $this->belongsTo(PesananJadwal::class, 'id_pesanan', 'id_pesanan');
    }

    public function pergerakan()
    {
        return $this->belongsTo(PergerakanBarang::class, 'id_pergerakan', 'id_pergerakan');
    }
}
