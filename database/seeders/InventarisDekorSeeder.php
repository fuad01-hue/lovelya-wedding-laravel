<?php

namespace Database\Seeders;

use App\Models\BarangInventaris;
use Illuminate\Database\Seeder;

class InventarisDekorSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['INV-042', 'Sofa Pelaminan Pengantin', 'Furnitur Pelaminan', 2],
            ['INV-043', 'Meja Akad & Kursi Saksi', 'Furnitur Pelaminan', 2],
            ['INV-044', 'Gebyok / Backdrop Kayu Pelaminan', 'Furnitur Pelaminan', 2],
            ['INV-045', 'Kursi Tamu (Futura / Chiavari)', 'Furnitur Resepsi', 100],
            ['INV-046', 'Meja Bulat / Meja Prasmanan', 'Furnitur Resepsi', 15],
            ['INV-047', 'Tenda Dekorasi (Sarnafil / Kerucut)', 'Alas & Tenda', 4],
            ['INV-048', 'Karpet Tamu / Karpet Roll', 'Alas & Tenda', 10],
            ['INV-049', 'Taplak Meja', 'Alas & Tenda', 50],
            ['INV-050', 'Cover Kursi & Pita Kursi', 'Alas & Tenda', 100],
            ['INV-051', 'Backdrop Panel / Kain Drapery', 'Backdrop & Panel', 6],
            ['INV-052', 'Gapura / Arch Pelaminan', 'Backdrop & Panel', 3],
            ['INV-053', 'Backdrop Photobooth & Neon Sign', 'Backdrop & Panel', 2],
            ['INV-054', 'Pagar Ayu / Pagar Pembatas', 'Backdrop & Panel', 20],
            ['INV-055', 'Bunga Artifisial (Rangkaian)', 'Bunga & Dekorasi', 50],
            ['INV-056', 'Floral Foam / Oasis', 'Bunga & Dekorasi', 30],
            ['INV-057', 'Vas Bunga Kaca / Keramik', 'Bunga & Dekorasi', 20],
            ['INV-058', 'Kain Tulle, Satin & Organza (roll)', 'Bunga & Dekorasi', 15],
            ['INV-059', 'Lilin & Candle Holder', 'Bunga & Dekorasi', 30],
            ['INV-060', 'Lampion & Hiasan Gantung', 'Bunga & Dekorasi', 20],
            ['INV-061', 'Lampu Par LED', 'Pencahayaan', 12],
            ['INV-062', 'Lampu String / Fairy Light', 'Pencahayaan', 25],
            ['INV-063', 'Lampu Gantung / Chandelier', 'Pencahayaan', 4],
            ['INV-064', 'Kabel Roll & Terminal Listrik', 'Kelistrikan', 10],
            ['INV-065', 'Stabilizer / Genset Portabel', 'Kelistrikan', 2],
            ['INV-066', 'Sound System & Mic', 'Audio', 2],
            ['INV-067', 'Meja Penerima Tamu', 'Perlengkapan Resepsi', 3],
            ['INV-068', 'Buku Tamu & Pulpen', 'Perlengkapan Resepsi', 5],
            ['INV-069', 'Kipas Angin Standing', 'Perlengkapan Resepsi', 6],
            ['INV-070', 'Tangga Lipat', 'Peralatan Kerja', 3],
            ['INV-071', 'Toolbox (Tang, Palu, Obeng, Bor)', 'Peralatan Kerja', 2],
            ['INV-072', 'Glue Gun & Lem Tembak', 'Peralatan Kerja', 4],
            ['INV-073', 'Lakban, Kabel Ties & Tali', 'Peralatan Kerja', 20],
            ['INV-074', 'Gunting, Cutter & Stapler', 'Peralatan Kerja', 6],
            ['INV-075', 'Troli Barang', 'Logistik', 2],
            ['INV-076', 'Terpal & Plastik Pembungkus', 'Logistik', 10],
            ['INV-077', 'Box / Peti Penyimpanan Dekor', 'Logistik', 10],
        ];

        foreach ($items as [$kode, $nama, $kategori, $stok]) {
            BarangInventaris::updateOrCreate(
                ['kode_barang' => $kode],
                [
                    'nama_barang' => $nama,
                    'kategori'    => $kategori,
                    'divisi'      => 'Dekor',
                    'jumlah_stok' => $stok,
                    'kondisi'     => 'Baik',
                ]
            );
        }
    }
}
