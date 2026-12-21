<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangInventaris extends Model
{
    protected $table = 'barang_inventaris';
    protected $primaryKey = 'id_barang';
    public $timestamps = false;

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'kategori',
        'divisi',
        'jumlah_stok',
        'kondisi',
    ];
}
