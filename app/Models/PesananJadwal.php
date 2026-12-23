<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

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
        'skema_pembayaran',
        'persen_dp',
        'nominal_rencana_dp',
        'batas_dp',
        'alasan_batal',
        'dibatalkan_pada',
        'dibatalkan_oleh',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'batas_dp' => 'datetime',
        'dibatalkan_pada' => 'datetime',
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

    /**
     * Hitung batas waktu DP: 24 jam sejak pesanan dibuat.
     * Jika tanggal_acara kurang dari 3 hari dari waktu pesan, dipangkas agar tidak
     * melewati H-2 acara (atau sebelum akhir hari-H jika sudah H-1 / hari-H).
     */
    public static function hitungBatasDp(string $tanggalAcara, ?Carbon $waktuPesan = null): Carbon
    {
        $pesan = $waktuPesan ? $waktuPesan->copy() : Carbon::now();
        $acara = Carbon::parse($tanggalAcara)->startOfDay();
        $defaultBatas = $pesan->copy()->addHours(24);

        $selisihHari = (int) $pesan->copy()->startOfDay()->diffInDays($acara, false);
        if ($selisihHari < 3) {
            if ($selisihHari >= 2) {
                $batasAcara = $acara->copy()->subDays(2)->endOfDay();
            } else {
                $batasAcara = $acara->copy()->subDay()->endOfDay();
                if ($batasAcara->lt($pesan)) {
                    $batasAcara = $acara->copy()->endOfDay();
                }
            }
            return $defaultBatas->lt($batasAcara) ? $defaultBatas : $batasAcara;
        }

        return $defaultBatas;
    }

    /**
     * Ambil batas DP efektif untuk tampilan & pengecekan.
     * Untuk data lama tanpa created_at/batas_dp, kembalikan null (fallback berbasis tanggal_acara).
     */
    public function getBatasDpEfektifAttribute(): ?Carbon
    {
        if ($this->batas_dp) {
            return $this->batas_dp instanceof Carbon ? $this->batas_dp : Carbon::parse($this->batas_dp);
        }

        if ($this->created_at) {
            $created = $this->created_at instanceof Carbon ? $this->created_at : Carbon::parse($this->created_at);
            return self::hitungBatasDp((string) $this->tanggal_acara, $created);
        }

        return null;
    }

    public function getTotalDibayarAttribute(): float
    {
        if ($this->relationLoaded('pembayaran')) {
            return (float) $this->pembayaran
                ->where('status_verifikasi', 'Terverifikasi')
                ->sum('nominal');
        }
        return (float) $this->pembayaran()
            ->where('status_verifikasi', 'Terverifikasi')
            ->sum('nominal');
    }

    public function syncStatusPembayaran(): void
    {
        $totalTerverifikasi = (float) Pembayaran::where('id_pesanan', $this->id_pesanan)
            ->where('status_verifikasi', 'Terverifikasi')
            ->sum('nominal');
        $totalTagihan = (float) $this->total_tagihan;

        if ($totalTerverifikasi <= 0) {
            $this->status_pembayaran = 'Belum Bayar';
        } elseif ($totalTagihan > 0 && $totalTerverifikasi >= $totalTagihan) {
            $this->status_pembayaran = 'Lunas';
        } else {
            $this->status_pembayaran = 'DP';
        }

        $this->save();
    }

    public function getSisaTagihanAttribute(): float
    {
        return max(0.0, (float) $this->total_tagihan - $this->total_dibayar);
    }

    public function getNamaPaketTampilAttribute(): string
    {
        $catalog = PaketLayanan::findCatalogItem((string) $this->id_paket);
        if (!empty($catalog['nama_paket'])) {
            return $catalog['nama_paket'];
        }

        if (!empty($this->paket?->nama_paket)) {
            return $this->paket->nama_paket;
        }

        return 'Paket #' . $this->id_paket;
    }

    /**
     * Tentukan kunci & label status tindak lanjut secara dinamis tanpa mengubah ENUM DB.
     *
     * Nilai kunci:
     * - dibatalkan
     * - lunas
     * - piutang
     * - lewat_batas_dp
     * - belum_bayar
     * - perlu_pelunasan
     * - dp_aktif
     */
    public function getStatusTindakLanjutKeyAttribute(): string
    {
        if ($this->status_pesanan === 'Dibatalkan') {
            return 'dibatalkan';
        }

        if ($this->status_pembayaran === 'Lunas') {
            return 'lunas';
        }

        if ($this->status_pesanan === 'Selesai') {
            return 'piutang';
        }

        $now = Carbon::now();
        $acara = Carbon::parse($this->tanggal_acara)->startOfDay();
        $hariIni = $now->copy()->startOfDay();
        $selisihHari = (int) $hariIni->diffInDays($acara, false);

        if ($this->status_pembayaran === 'Belum Bayar') {
            if ($acara->lt($hariIni)) {
                return 'lewat_batas_dp';
            }

            $batas = $this->batas_dp_efektif;
            if ($batas !== null && $now->gt($batas)) {
                return 'lewat_batas_dp';
            }

            return 'belum_bayar';
        }

        // status_pembayaran === 'DP' dan status_pesanan === 'Booked'
        if ($selisihHari <= 2) {
            return 'perlu_pelunasan';
        }

        return 'dp_aktif';
    }

    public function getStatusTindakLanjutLabelAttribute(): string
    {
        return match ($this->status_tindak_lanjut_key) {
            'dibatalkan' => 'Dibatalkan',
            'lunas' => 'Lunas',
            'piutang' => 'Piutang',
            'lewat_batas_dp' => 'Lewat Batas DP',
            'belum_bayar' => 'Belum Bayar',
            'perlu_pelunasan' => 'Perlu Pelunasan (H-2)',
            default => 'DP Masuk',
        };
    }

    public function getStatusPelangganLabelAttribute(): string
    {
        return match ($this->status_tindak_lanjut_key) {
            'dibatalkan' => 'Dibatalkan',
            'lunas' => 'Lunas',
            'lewat_batas_dp' => 'Lewat Batas DP',
            'belum_bayar' => 'Belum Bayar',
            default => 'Menunggu Pelunasan',
        };
    }

    /**
     * Kembalikan CSS warna dengan kontras WCAG AA minimal 4.5:1.
     */
    public function getStatusBadgeStyleAttribute(): string
    {
        return match ($this->status_tindak_lanjut_key) {
            'lunas' => 'background:#E6F4EA; color:#135E32; border:1px solid #B7DEC5;',
            'belum_bayar' => 'background:#FFF4E5; color:#7A4200; border:1px solid #F0CFA0;',
            'lewat_batas_dp' => 'background:#FDECEC; color:#8B1E1E; border:1px solid #F2BDBD;',
            'perlu_pelunasan' => 'background:#FEF0E6; color:#8A340F; border:1px solid #F2C9AF;',
            'piutang' => 'background:#F3E8FF; color:#5B21B6; border:1px solid #D8B4FE;',
            'dibatalkan' => 'background:#F3F4F6; color:#374151; border:1px solid #D1D5DB;',
            default => 'background:#E8F1FB; color:#1E4273; border:1px solid #BDD4F2;',
        };
    }

    /**
     * URL Follow-Up WA ke nomor pelanggan, atau null bila tidak tersedia.
     */
    public function getFollowUpWaUrlAttribute(): ?string
    {
        $rawPhone = (string) ($this->klien->no_telepon ?? '');
        $digits = preg_replace('/[^0-9]/', '', $rawPhone);
        if (!$digits || strlen($digits) < 8) {
            return null;
        }
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (!str_starts_with($digits, '62')) {
            $digits = '62' . $digits;
        }

        $nama = $this->klien->nama_klien ?? 'Pelanggan';
        $paket = $this->paket->nama_paket ?? ('Paket #' . $this->id_paket);
        $tgl = \App\Support\WeddingConfig::tanggalIndo((string) $this->tanggal_acara);
        $sisa = \App\Support\WeddingConfig::rupiah($this->sisa_tagihan);
        $minDp = \App\Support\WeddingConfig::rupiah(round((float) $this->total_tagihan * 0.30));

        $pesan = match ($this->status_tindak_lanjut_key) {
            'perlu_pelunasan', 'piutang' => "Halo {$nama}, kami dari Lovelya Wedding ingin mengingatkan pelunasan untuk pesanan #{$this->id_pesanan} ({$paket}) tanggal {$tgl}. Sisa tagihan: {$sisa}. Mohon konfirmasi bukti pembayaran ke WhatsApp ini. Terima kasih.",
            'lewat_batas_dp' => "Halo {$nama}, kami dari Lovelya Wedding menginformasikan bahwa batas waktu DP untuk pesanan #{$this->id_pesanan} ({$paket}) tanggal {$tgl} telah lewat. Bila acara tetap dilanjutkan, mohon segera konfirmasi DP 30% ({$minDp}). Terima kasih.",
            default => "Halo {$nama}, kami dari Lovelya Wedding ingin mengingatkan pembayaran DP 30% ({$minDp}) untuk pesanan #{$this->id_pesanan} ({$paket}) tanggal {$tgl} dalam waktu 24 jam agar jadwal dapat terkunci. Terima kasih.",
        };

        return 'https://wa.me/' . $digits . '?text=' . rawurlencode($pesan);
    }
}
