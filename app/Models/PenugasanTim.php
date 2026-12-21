<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenugasanTim extends Model
{
    protected $table = 'penugasan_tim';
    protected $primaryKey = 'id_penugasan';
    public $timestamps = false;

    protected $fillable = [
        'id_pesanan',
        'id_user',
        'peran_penugasan',
        'diterima_pada',
    ];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_user', 'id_user');
    }

    public function pesanan()
    {
        return $this->belongsTo(PesananJadwal::class, 'id_pesanan', 'id_pesanan');
    }
}
