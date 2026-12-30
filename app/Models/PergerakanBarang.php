<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PergerakanBarang extends Model
{
    protected $table = 'pergerakan_barang';
    protected $primaryKey = 'id_pergerakan';
    public $timestamps = false;

    protected $fillable = [
        'id_pesanan',
        'id_barang',
        'id_penanggung_jawab',
        'jenis_pergerakan',
        'jumlah',
        'tanggal',
        'kondisi_kembali',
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

    public function penanggungJawab()
    {
        return $this->belongsTo(Pengguna::class, 'id_penanggung_jawab', 'id_user');
    }

    public function denda()
    {
        return $this->hasOne(Denda::class, 'id_pergerakan', 'id_pergerakan');
    }
}
