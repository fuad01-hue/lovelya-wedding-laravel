<?php

namespace App\Http\Controllers;

use App\Models\Klien;
use App\Models\PaketLayanan;
use App\Models\Pembayaran;
use App\Models\Pengguna;
use App\Models\PenugasanTim;
use App\Models\PesananJadwal;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public const SLOTS = [
        'Pagi (08:00 - 13:00)',
        'Siang/Sore (14:00 - 19:00)',
        'Full Day (08:00 - 21:00)',
    ];

    public const FILTER_LABELS = [
        'semua' => 'Semua',
        'belum_bayar' => 'Belum Bayar',
        'lewat_batas_dp' => 'Lewat Batas DP',
        'perlu_pelunasan' => 'Perlu Pelunasan (H-2)',
        'piutang' => 'Piutang',
        'lunas' => 'Lunas',
        'dibatalkan' => 'Dibatalkan',
    ];

    public function index(Request $request)
    {
        $user = Auth::user();
        $isOwner = $user && $user->hasRole(['Pemilik', 'Owner']);

        $semuaPesanan = PesananJadwal::with(['klien', 'paket', 'pembayaran'])
            ->orderByDesc('tanggal_acara')
            ->orderByDesc('id_pesanan')
            ->get();

        $counts = [
            'semua' => $semuaPesanan->count(),
            'belum_bayar' => 0,
            'lewat_batas_dp' => 0,
            'perlu_pelunasan' => 0,
            'piutang' => 0,
            'lunas' => 0,
            'dibatalkan' => 0,
        ];

        foreach ($semuaPesanan as $item) {
            $key = $item->status_tindak_lanjut_key;
            if (array_key_exists($key, $counts)) {
                $counts[$key]++;
            }
        }

        $activeFilter = (string) $request->query('filter', 'semua');
        if (!array_key_exists($activeFilter, self::FILTER_LABELS)) {
            $activeFilter = 'semua';
        }

        $pesananFiltered = $activeFilter === 'semua'
            ? $semuaPesanan
            : $semuaPesanan->filter(fn ($item) => $item->status_tindak_lanjut_key === $activeFilter)->values();

        // Ringkasan khusus Owner (tidak dibuka ke Admin)
        $rekapOwner = null;
        if ($isOwner) {
            $rekapOwner = [
                'total_piutang' => $semuaPesanan
                    ->where('status_tindak_lanjut_key', 'piutang')
                    ->sum(fn ($p) => $p->sisa_tagihan),
                'total_belum_lunas' => $semuaPesanan
                    ->whereIn('status_tindak_lanjut_key', ['belum_bayar', 'lewat_batas_dp', 'perlu_pelunasan', 'dp_aktif', 'piutang'])
                    ->sum(fn ($p) => $p->sisa_tagihan),
                'total_terkumpul' => $semuaPesanan
                    ->where('status_pesanan', '!=', 'Dibatalkan')
                    ->sum(fn ($p) => $p->total_dibayar),
            ];
        }

        return view('booking.index', [
            'pesananList'  => $pesananFiltered,
            'klienList'    => Klien::orderBy('nama_klien')->get(),
            'paketList'    => PaketLayanan::getCatalog(),
            'slots'        => self::SLOTS,
            'filterLabels' => self::FILTER_LABELS,
            'filterCounts' => $counts,
            'activeFilter' => $activeFilter,
            'isOwner'      => $isOwner,
            'rekapOwner'   => $rekapOwner,
        ]);
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'id_klien'      => 'required|integer|exists:klien,id_klien',
            'id_paket'      => 'required|integer',
            'tanggal_acara' => 'required|date',
            'slot_waktu'    => 'required|string',
            'lokasi_acara'  => 'required|string',
        ]);

        $bentrok = PesananJadwal::where('tanggal_acara', $request->input('tanggal_acara'))
            ->where('slot_waktu', $request->input('slot_waktu'))
            ->where('status_pesanan', 'Booked')
            ->exists();

        if ($bentrok) {
            return back()->withInput()->with('danger', 'Jadwal bentrok. Tanggal dan slot waktu tersebut sudah dipesan.');
        }

        [$paketId, $paket, $harga] = $this->resolvePaket((string) $request->input('id_paket'));
        if (!$paket) {
            return back()->withInput()->with('danger', 'Paket layanan tidak ditemukan. Silakan pilih ulang paket.');
        }

        $batasDp = PesananJadwal::hitungBatasDp((string) $request->input('tanggal_acara'), Carbon::now());

        PesananJadwal::create([
            'id_klien'          => (int) $request->input('id_klien'),
            'id_paket'          => $paketId,
            'tanggal_acara'     => $request->input('tanggal_acara'),
            'slot_waktu'        => $request->input('slot_waktu'),
            'lokasi_acara'      => trim($request->input('lokasi_acara')),
            'catatan_dekorasi'  => trim((string) $request->input('catatan_dekorasi', '')),
            'status_pesanan'    => 'Booked',
            'total_tagihan'     => $harga,
            'status_pembayaran' => 'Belum Bayar',
            'batas_dp'          => $batasDp,
        ]);

        return redirect()->route('pesanan.index')->with('success', 'Pesanan baru berhasil disimpan.');
    }

    public function detail($id)
    {
        $user = Auth::user();
        $isOwner = $user && $user->hasRole(['Pemilik', 'Owner']);

        $pesanan = PesananJadwal::with(['klien', 'paket', 'pembayaran', 'penugasanTim.pengguna'])->findOrFail($id);
        $timList = Pengguna::whereIn('peran', ['Tim Lapangan', 'MUA', 'Dekorasi'])
            ->where('status_aktif', 1)
            ->orderBy('nama_lengkap')
            ->get();

        return view('booking.detail', [
            'pesanan' => $pesanan,
            'timList' => $timList,
            'slots'   => self::SLOTS,
            'isOwner' => $isOwner,
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status_pesanan' => 'nullable|in:Booked,Selesai,Dibatalkan',
        ]);

        $pesanan = PesananJadwal::findOrFail($id);
        $statusBaru = $request->input('status_pesanan', $pesanan->status_pesanan);

        if ($statusBaru === 'Dibatalkan' && $pesanan->status_pesanan !== 'Dibatalkan') {
            $user = Auth::user();
            $isOwner = $user && $user->hasRole(['Pemilik', 'Owner']);
            if (in_array($pesanan->status_pembayaran, ['DP', 'Lunas'], true) && !$isOwner) {
                abort(403, 'Hanya Owner yang dapat membatalkan pesanan yang sudah DP atau Lunas.');
            }
        }

        // Izinkan mengubah status menjadi Selesai meskipun status bayar masih DP atau Belum Bayar
        $pesanan->update([
            'tanggal_acara'    => $request->input('tanggal_acara', $pesanan->tanggal_acara),
            'slot_waktu'       => $request->input('slot_waktu', $pesanan->slot_waktu),
            'lokasi_acara'     => trim((string) $request->input('lokasi_acara', $pesanan->lokasi_acara)),
            'catatan_dekorasi' => trim((string) $request->input('catatan_dekorasi', $pesanan->catatan_dekorasi)),
            'status_pesanan'   => $statusBaru,
        ]);

        return redirect()->route('pesanan.detail', $id)->with('success', 'Data pesanan berhasil diperbarui.');
    }

    public function batalkan(Request $request, $id)
    {
        $pesanan = PesananJadwal::findOrFail($id);
        $user = Auth::user();
        $isOwner = $user && $user->hasRole(['Pemilik', 'Owner']);

        // Pembatasan backend wajib: Admin tidak boleh membatalkan pesanan DP atau Lunas
        if (in_array($pesanan->status_pembayaran, ['DP', 'Lunas'], true) && !$isOwner) {
            abort(403, 'Akses ditolak. Pesanan yang sudah DP atau Lunas hanya dapat dibatalkan melalui keputusan Owner.');
        }

        $request->validate([
            'alasan_batal' => 'required|string|min:5|max:500',
        ], [
            'alasan_batal.required' => 'Alasan pembatalan wajib diisi.',
            'alasan_batal.min' => 'Alasan pembatalan minimal 5 karakter.',
        ]);

        $alasan = trim((string) $request->input('alasan_batal'));
        $pesanan->status_pesanan = 'Dibatalkan';
        $pesanan->alasan_batal = $alasan;
        $pesanan->dibatalkan_pada = Carbon::now();
        $pesanan->dibatalkan_oleh = $user ? ($user->nama_lengkap . ' (' . $user->peran . ')') : 'Sistem';
        $pesanan->save();

        return redirect()->route('pesanan.detail', $id)->with('warning', 'Pesanan #' . $id . ' telah dibatalkan.');
    }

    public function assignTim(Request $request, $id)
    {
        $request->validate([
            'id_user'         => 'required|integer|exists:pengguna,id_user',
            'peran_penugasan' => 'required|string|max:80',
        ]);

        PenugasanTim::create([
            'id_pesanan'      => (int) $id,
            'id_user'         => (int) $request->input('id_user'),
            'peran_penugasan' => trim($request->input('peran_penugasan')),
        ]);

        return redirect()->route('pesanan.detail', $id)->with('success', 'Anggota tim berhasil ditugaskan.');
    }

    public function jadwalTimLapangan()
    {
        $user = Auth::user();
        $tugas = PenugasanTim::with(['pesanan.klien', 'pesanan.paket'])
            ->where('id_user', $user->id_user)
            ->orderByDesc('id_penugasan')
            ->get();

        $belumDiterimaCount = $tugas
            ->filter(fn ($t) => empty($t->diterima_pada) && ($t->pesanan?->status_pesanan === 'Booked'))
            ->count();

        return view('booking.jadwal_tim', [
            'user'               => $user,
            'tugas'              => $tugas,
            'belumDiterimaCount' => $belumDiterimaCount,
        ]);
    }

    public function terimaTugas($id)
    {
        $user = Auth::user();
        $tugas = PenugasanTim::findOrFail($id);

        // Kunci backend: staf hanya bisa mengonfirmasi tugas miliknya sendiri
        if ((int) $tugas->id_user !== (int) $user->id_user) {
            abort(403, 'Akses ditolak: Anda hanya dapat mengonfirmasi tugas milik Anda sendiri.');
        }

        if (empty($tugas->diterima_pada)) {
            $tugas->diterima_pada = Carbon::now();
            $tugas->save();
        }

        return redirect()->route('jadwal.tim')
            ->with('success', 'Tugas berhasil dikonfirmasi. Terima kasih.');
    }

    public function orderCustomer(Request $request)
    {
        $paketList = PaketLayanan::getCatalog();
        $selectedPaketId = $request->query('paket', '');

        return view('order_customer', [
            'user'            => Auth::user(),
            'paketList'       => $paketList,
            'selectedPaketId' => $selectedPaketId,
            'slots'           => self::SLOTS,
        ]);
    }

    public function simpanCustomer(Request $request)
    {
        $request->validate([
            'nama_klien'       => 'required|string|max:100',
            'no_telepon'       => 'required|string|max:25',
            'alamat'           => 'required|string',
            'id_paket'         => 'required|integer',
            'tanggal_acara'    => 'required|date',
            'slot_waktu'       => 'required|string',
            'lokasi_acara'     => 'required|string',
            'skema_pembayaran' => ['required', 'in:dp,lunas'],
        ]);

        $tanggal = $request->input('tanggal_acara');
        $slot = $request->input('slot_waktu');

        $bentrok = PesananJadwal::where('tanggal_acara', $tanggal)
            ->where('slot_waktu', $slot)
            ->where('status_pesanan', 'Booked')
            ->exists();

        if ($bentrok) {
            $terpakai = PesananJadwal::where('tanggal_acara', $tanggal)
                ->where('status_pesanan', 'Booked')
                ->pluck('slot_waktu')
                ->toArray();
            $rekomendasi = array_values(array_diff(self::SLOTS, $terpakai));

            return back()->withInput()
                ->with('danger', 'Maaf, tanggal dan slot waktu tersebut sudah terisi.')
                ->with('rekomendasi_slot', $rekomendasi);
        }

        [$paketId, $paket, $harga] = $this->resolvePaket((string) $request->input('id_paket'));
        if (!$paket) {
            return back()->withInput()->with('danger', 'Paket layanan tidak ditemukan. Silakan pilih ulang paket.');
        }

        $isRange = stripos((string) ($paket['nama_paket'] ?? ''), 'Pelaminan Tinggi') !== false;
        $hargaMin = (float) $harga;
        $hargaMax = $isRange ? 30000000.0 : $hargaMin;
        $minimalDp = (int) ceil($hargaMin * 0.30);
        $maksimalBayar = (int) $hargaMax;

        $skema = (string) $request->input('skema_pembayaran', 'dp');
        if ($skema === 'lunas') {
            $persenDp = 100;
            $nominalRencana = $harga;
        } else {
            $rawNominal = (string) preg_replace('/\D/', '', (string) $request->input('nominal_dp', ''));
            $nominalDp = $rawNominal === '' ? 0 : (int) $rawNominal;
            if ($nominalDp < $minimalDp) {
                return back()->withInput()->withErrors([
                    'nominal_dp' => 'Nominal DP minimal 30% (Rp ' . number_format($minimalDp, 0, ',', '.') . ').',
                ]);
            }
            if ($nominalDp > $maksimalBayar) {
                return back()->withInput()->withErrors([
                    'nominal_dp' => 'Nominal DP tidak boleh melebihi total paket (Rp ' . number_format($maksimalBayar, 0, ',', '.') . ').',
                ]);
            }
            $nominalRencana = (float) $nominalDp;
            if (!$isRange && $nominalRencana >= $harga) {
                $skema = 'lunas';
                $persenDp = 100;
                $nominalRencana = $harga;
            } else {
                $persenDp = $harga > 0 ? (int) min(100, round(($nominalRencana / $harga) * 100)) : 30;
            }
        }

        $batasDp = PesananJadwal::hitungBatasDp((string) $tanggal, Carbon::now());

        $pesanan = DB::transaction(function () use ($request, $paketId, $harga, $batasDp, $skema, $persenDp, $nominalRencana) {
            $klien = Klien::create([
                'nama_klien' => trim($request->input('nama_klien')),
                'no_telepon' => trim($request->input('no_telepon')),
                'alamat'     => trim($request->input('alamat')),
            ]);

            $pesanan = PesananJadwal::create([
                'id_klien'           => $klien->id_klien,
                'id_paket'           => $paketId,
                'tanggal_acara'      => $request->input('tanggal_acara'),
                'slot_waktu'         => $request->input('slot_waktu'),
                'lokasi_acara'       => trim($request->input('lokasi_acara')),
                'catatan_dekorasi'   => trim((string) $request->input('catatan_dekorasi', '')),
                'status_pesanan'     => 'Booked',
                'total_tagihan'      => $harga,
                'status_pembayaran'  => 'Belum Bayar',
                'skema_pembayaran'   => $skema,
                'persen_dp'          => $persenDp,
                'nominal_rencana_dp' => $nominalRencana,
                'batas_dp'           => $batasDp,
            ]);

            if (config('payment.dummy_enabled', true) && $nominalRencana > 0) {
                $jenisBayar = $nominalRencana >= $harga ? 'Pelunasan' : 'DP';
                Pembayaran::create([
                    'id_pesanan'         => $pesanan->id_pesanan,
                    'tanggal_bayar'      => now(),
                    'nominal'            => $nominalRencana,
                    'metode_bayar'       => 'Simulasi Pembayaran',
                    'no_kuitansi'        => 'KWT-' . date('Ymd') . '-' . strtoupper(Str::random(6)),
                    'status_pembayaran'  => $jenisBayar,
                    'status_verifikasi'  => 'Terverifikasi',
                    'sumber_input'       => 'dummy_customer',
                    'gateway_order_id'   => 'SIM-' . $pesanan->id_pesanan . '-' . strtoupper(Str::random(6)),
                    'diverifikasi_pada'  => now(),
                    'catatan_verifikasi' => 'Otomatis saat pemesanan (mode simulasi)',
                    'keterangan'         => 'Pembayaran ' . $jenisBayar . ' (Mode Simulasi)',
                ]);
                $pesanan->syncStatusPembayaran();
            }

            return $pesanan;
        });

        return redirect()->route('booking.bukti', $pesanan->id_pesanan)
            ->with('success', 'Pemesanan berhasil dibuat dan pembayaran simulasi telah tercatat.');
    }

    public function bukti($id)
    {
        $user = Auth::user();
        $pesanan = PesananJadwal::with(['klien', 'paket', 'pembayaran'])->findOrFail($id);

        $isAdminOrOwner = $user && $user->hasRole(['Pemilik', 'Owner', 'Administrator', 'Admin']);
        $isOwnerCustomer = $user && $user->isCustomer()
            && strcasecmp(trim((string) ($pesanan->klien->nama_klien ?? '')), trim((string) $user->nama_lengkap)) === 0;

        if (!$isAdminOrOwner && !$isOwnerCustomer) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk melihat bukti pemesanan ini.');
        }

        return view('booking.bukti', [
            'pesanan' => $pesanan,
        ]);
    }

    /**
     * Menyamakan ID paket, item katalog, dan harga agar form pelanggan & admin konsisten.
     *
     * @return array{0:int, 1:?array, 2:float}
     */
    private function resolvePaket(string $rawId): array
    {
        $paket = PaketLayanan::findCatalogItem($rawId);
        if (!$paket) {
            return [(int) $rawId, null, 0.0];
        }

        $paketId = (int) ($paket['id_paket'] ?? $paket['id'] ?? $rawId);
        $harga = (float) ($paket['harga'] ?? 0);

        if (!PaketLayanan::where('id_paket', $paketId)->exists()) {
            DB::table('paket_layanan')->updateOrInsert(
                ['id_paket' => $paketId],
                [
                    'nama_paket' => (string) ($paket['nama_paket'] ?? ('Paket #' . $paketId)),
                    'deskripsi'  => (string) ($paket['deskripsi'] ?? ''),
                    'harga'      => $harga,
                ]
            );
        }

        return [$paketId, $paket, $harga];
    }
}