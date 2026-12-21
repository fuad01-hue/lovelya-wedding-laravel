<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketLayanan extends Model
{
    protected $table = 'paket_layanan';
    protected $primaryKey = 'id_paket';
    public $timestamps = false;

    protected $fillable = [
        'nama_paket',
        'deskripsi',
        'harga',
    ];

    public static function officialCatalog(): array
    {
        return [
            [
                'id_paket'   => 1,
                'nama_paket' => 'Pelaminan Sedang (Ukuran 5 meter)',
                'deskripsi'  => "Dekorasi pelaminan ukuran 5 meter yang ideal untuk acara di rumah maupun gedung skala sedang.\n- Termasuk: Backdrop pelaminan, rangkaian bunga segar/artificial premium, kursi pengantin, dan tata cahaya hangat.",
                'harga'      => 10000000,
            ],
            [
                'id_paket'   => 2,
                'nama_paket' => 'Pelaminan Tinggi',
                'deskripsi'  => "Dekorasi pelaminan megah (Rp 25.000.000 - Rp 30.000.000 menyesuaikan desain dan kebutuhan gedung).\n- Termasuk: Panggung pelaminan tinggi, instalasi bunga melimpah, pencahayaan panggung dramatis, dan penataan area VIP.",
                'harga'      => 25000000,
            ],
            [
                'id_paket'   => 3,
                'nama_paket' => 'Rias Wedding',
                'deskripsi'  => "Layanan rias pengantin lengkap khusus acara resepsi pernikahan (adat maupun modern).\n- Termasuk: Makeup tahan lama, penataan hijab/sanggul, busana pengantin resepsi, serta aksesori lengkap.",
                'harga'      => 3500000,
            ],
            [
                'id_paket'   => 4,
                'nama_paket' => 'Rias Unduh Mantu',
                'deskripsi'  => "Rias pengantin lengkap untuk prosesi ngunduh mantu di kediaman keluarga mempelai pria.\n- Termasuk: Makeup dan hairdo/hijab styling, busana pengantin serasi, serta retouch selama acara berlangsung.",
                'harga'      => 3000000,
            ],
            [
                'id_paket'   => 5,
                'nama_paket' => 'Rias Akad Nikah',
                'deskripsi'  => "Rias pengantin bernuansa khidmat dan anggun khusus untuk momen sakral akad nikah.\n- Termasuk: Makeup natural-flawless, penataan busana akad, melati/aksesori kepala, dan persiapan sejak pagi.",
                'harga'      => 2000000,
            ],
            [
                'id_paket'   => 6,
                'nama_paket' => 'Makeup Wisuda',
                'deskripsi'  => "Makeup flawless, ringan, dan tahan lama seharian untuk momen kelulusan/wisuda.\n- Termasuk: Skin prep, soft-glam atau natural makeup, serta penataan hijab/rambut sesuai permintaan.",
                'harga'      => 300000,
            ],
            [
                'id_paket'   => 7,
                'nama_paket' => 'Dekor Photobooth Wedding & Tunangan',
                'deskripsi'  => "Dekorasi sudut photobooth estetik untuk area penyambutan tamu di acara wedding maupun tunangan.\n- Termasuk: Backdrop custom, rangkaian bunga sudut, properti foto, dan pencahayaan pendukung.",
                'harga'      => 1000000,
            ],
            [
                'id_paket'   => 8,
                'nama_paket' => 'Paket Akad Nikah Intimate (All-In)',
                'deskripsi'  => "Paket lengkap prosesi sakral: Rias Akad Nikah pengantin, dekorasi backdrop akad minimalis bunga segar/artificial, meja akad, dan sudut photobooth estetik.",
                'harga'      => 6500000,
            ],
        ];
    }

    public static function getCatalog(): array
    {
        $rows = self::orderBy('id_paket')->get()->toArray();
        $isLegacy = !empty($rows) && stripos((string) ($rows[0]['nama_paket'] ?? ''), 'Silver') !== false;
        if (empty($rows) || $isLegacy) {
            return self::officialCatalog();
        }
        return $rows;
    }

    public static function findCatalogItem(string $idOrName): ?array
    {
        foreach (self::getCatalog() as $item) {
            if ((string) ($item['id_paket'] ?? '') === $idOrName || strcasecmp((string) ($item['nama_paket'] ?? ''), $idOrName) === 0) {
                return $item;
            }
        }
        if (ctype_digit($idOrName)) {
            $db = self::find((int) $idOrName);
            if ($db && stripos((string) $db->nama_paket, 'Silver') === false) {
                return $db->toArray();
            }
        }
        return null;
    }
}
