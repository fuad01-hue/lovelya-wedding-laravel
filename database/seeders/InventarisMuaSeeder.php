<?php

namespace Database\Seeders;

use App\Models\BarangInventaris;
use Illuminate\Database\Seeder;

class InventarisMuaSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['INV-006', 'Set Kuas Make Up Profesional', 'Alat Rias', 4],
            ['INV-007', 'Spons Make Up / Beauty Blender', 'Alat Rias', 20],
            ['INV-008', 'Penjepit Bulu Mata (Eyelash Curler)', 'Alat Rias', 4],
            ['INV-009', 'Pinset Alis', 'Alat Rias', 4],
            ['INV-010', 'Palet Pencampur & Spatula Make Up', 'Alat Rias', 4],
            ['INV-011', 'Rautan Pensil Kosmetik', 'Alat Rias', 6],
            ['INV-012', 'Primer', 'Kosmetik Wajah', 5],
            ['INV-013', 'Foundation', 'Kosmetik Wajah', 6],
            ['INV-014', 'Concealer Palette', 'Kosmetik Wajah', 4],
            ['INV-015', 'Bedak Tabur', 'Kosmetik Wajah', 6],
            ['INV-016', 'Bedak Padat', 'Kosmetik Wajah', 6],
            ['INV-017', 'Contour & Highlighter Palette', 'Kosmetik Wajah', 4],
            ['INV-018', 'Blush On', 'Kosmetik Wajah', 5],
            ['INV-019', 'Setting Spray', 'Kosmetik Wajah', 5],
            ['INV-020', 'Eyeshadow Palette', 'Kosmetik Mata & Alis', 5],
            ['INV-021', 'Eyeliner', 'Kosmetik Mata & Alis', 8],
            ['INV-022', 'Maskara', 'Kosmetik Mata & Alis', 8],
            ['INV-023', 'Pensil / Pomade Alis', 'Kosmetik Mata & Alis', 6],
            ['INV-024', 'Bulu Mata Palsu (pasang)', 'Kosmetik Mata & Alis', 30],
            ['INV-025', 'Lem Bulu Mata', 'Kosmetik Mata & Alis', 6],
            ['INV-026', 'Lipstik Set', 'Kosmetik Bibir', 6],
            ['INV-027', 'Lip Liner', 'Kosmetik Bibir', 6],
            ['INV-028', 'Hair Dryer', 'Perlengkapan Rambut', 2],
            ['INV-029', 'Catokan / Curling Iron', 'Perlengkapan Rambut', 3],
            ['INV-030', 'Hairspray', 'Perlengkapan Rambut', 6],
            ['INV-031', 'Jepit, Bobby Pin & Hairnet (box)', 'Perlengkapan Rambut', 10],
            ['INV-032', 'Hairpiece / Sanggul & Hair Extension', 'Perlengkapan Rambut', 3],
            ['INV-033', 'Aksesoris Rambut (Siger, Tiara, Veil, Melati)', 'Perlengkapan Rambut', 10],
            ['INV-034', 'Pembersih Make Up (Micellar / Remover)', 'Perawatan & Kebersihan', 6],
            ['INV-035', 'Kapas, Cotton Bud & Tisu Wajah', 'Perawatan & Kebersihan', 20],
            ['INV-036', 'Alkohol 70% & Hand Sanitizer', 'Perawatan & Kebersihan', 6],
            ['INV-037', 'Jubah Rias / Apron MUA', 'Perawatan & Kebersihan', 6],
            ['INV-038', 'Cermin Rias Berlampu (Ring Light)', 'Perlengkapan Pendukung', 2],
            ['INV-039', 'Kursi Rias', 'Perlengkapan Pendukung', 2],
            ['INV-040', 'Koper / Organizer Make Up', 'Perlengkapan Pendukung', 3],
            ['INV-041', 'Kipas Portabel & Handuk Kecil', 'Perlengkapan Pendukung', 4],
        ];

        foreach ($items as [$kode, $nama, $kategori, $stok]) {
            BarangInventaris::updateOrCreate(
                ['kode_barang' => $kode],
                [
                    'nama_barang' => $nama,
                    'kategori'    => $kategori,
                    'divisi'      => 'MUA',
                    'jumlah_stok' => $stok,
                    'kondisi'     => 'Baik',
                ]
            );
        }
    }
}
