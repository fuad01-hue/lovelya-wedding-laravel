<?php

namespace Database\Seeders;

use App\Models\PaketLayanan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaketLayananSeeder extends Seeder
{
    public function run(): void
    {
        foreach (PaketLayanan::officialCatalog() as $item) {
            DB::table('paket_layanan')->updateOrInsert(
                ['id_paket' => (int) $item['id_paket']],
                [
                    'nama_paket' => (string) $item['nama_paket'],
                    'deskripsi'  => (string) $item['deskripsi'],
                    'harga'      => (float) $item['harga'],
                ]
            );
        }
    }
}
