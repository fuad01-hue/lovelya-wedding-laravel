<?php

namespace App\Http\Controllers;

use App\Models\BarangInventaris;
use App\Models\Denda;
use App\Models\PenugasanTim;
use App\Models\PergerakanBarang;
use App\Models\PesananJadwal;
use App\Support\WeddingConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    private const MANAGER_ROLES = ['Administrator', 'Admin', 'Pemilik', 'Owner'];

    private function authorizeManager(): void
    {
        $user = Auth::user();
        abort_unless(
            $user && $user->hasRole(self::MANAGER_ROLES),
            403,
            'Akses ditolak: Hanya Owner atau Admin yang dapat menambah atau mengubah data inventaris.'
        );
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $bisaKelola = $user && $user->hasRole(self::MANAGER_ROLES);
        $isTimLapangan = $user && $user->isTimLapangan();
        $userDivisi = $user ? ($user->divisi ?: null) : null;
        $divisiBelumDitetapkan = $isTimLapangan && !in_array($userDivisi, ['Dekor', 'MUA'], true);

        $semuaBarang = BarangInventaris::orderBy('kode_barang')->orderBy('nama_barang')->get();

        if ($isTimLapangan) {
            if ($divisiBelumDitetapkan) {
                $barangBasis = collect();
                $activeDivisi = 'Tidak Ditetapkan';
            } else {
                // Wajib dikunci di backend: abaikan parameter URL ?divisi=...
                $activeDivisi = $userDivisi;
                $barangBasis = $semuaBarang->filter(fn ($b) => ($b->divisi ?? 'Dekor') === $userDivisi)->values();
            }
        } else {
            $activeDivisi = (string) $request->query('divisi', 'Semua');
            if (!in_array($activeDivisi, ['Semua', 'Dekor', 'MUA'], true)) {
                $activeDivisi = 'Semua';
            }
            $barangBasis = $semuaBarang;
        }

        $activeKategori = trim((string) $request->query('kategori', ''));
        $search = trim((string) $request->query('q', ''));

        $dekorItems = $semuaBarang->filter(fn ($b) => ($b->divisi ?? 'Dekor') === 'Dekor');
        $muaItems = $semuaBarang->filter(fn ($b) => ($b->divisi ?? 'Dekor') === 'MUA');

        $counts = [
            'Semua' => $semuaBarang->count(),
            'Dekor' => $dekorItems->count(),
            'MUA'   => $muaItems->count(),
        ];

        $ringkasan = [
            'Dekor' => [
                'jenis'     => $dekorItems->count(),
                'stok'      => (int) $dekorItems->sum('jumlah_stok'),
                'perlu_cek' => $dekorItems->whereIn('kondisi', ['Perlu Perbaikan', 'Rusak'])->count(),
            ],
            'MUA' => [
                'jenis'     => $muaItems->count(),
                'stok'      => (int) $muaItems->sum('jumlah_stok'),
                'perlu_cek' => $muaItems->whereIn('kondisi', ['Perlu Perbaikan', 'Rusak'])->count(),
            ],
        ];

        $sumberKategori = $isTimLapangan
            ? $barangBasis
            : match ($activeDivisi) {
                'Dekor' => $dekorItems,
                'MUA'   => $muaItems,
                default => $semuaBarang,
            };
        $kategoriOptions = $sumberKategori->pluck('kategori')->filter()->unique()->sort()->values()->toArray();

        $barangFiltered = $barangBasis->filter(function ($b) use ($isTimLapangan, $activeDivisi, $activeKategori, $search) {
            $div = $b->divisi ?? 'Dekor';
            if (!$isTimLapangan && $activeDivisi !== 'Semua' && $div !== $activeDivisi) {
                return false;
            }
            if ($activeKategori !== '' && (string) $b->kategori !== $activeKategori) {
                return false;
            }
            if ($search !== '') {
                $q = mb_strtolower($search, 'UTF-8');
                $matchKode = str_contains(mb_strtolower((string) $b->kode_barang, 'UTF-8'), $q);
                $matchNama = str_contains(mb_strtolower((string) $b->nama_barang, 'UTF-8'), $q);
                if (!$matchKode && !$matchNama) {
                    return false;
                }
            }
            return true;
        })->values();

        // Checklist perlengkapan tugas khusus untuk Tim Lapangan (terkunci divisi & pesanan aktif)
        $tugasPerlengkapan = collect();
        if ($isTimLapangan && !$divisiBelumDitetapkan && $user) {
            $pesananIds = PenugasanTim::where('id_user', $user->id_user)
                ->pluck('id_pesanan')
                ->unique()
                ->toArray();

            if (!empty($pesananIds)) {
                $tugasPerlengkapan = PergerakanBarang::with(['barang', 'pesanan.klien'])
                    ->whereIn('id_pesanan', $pesananIds)
                    ->where('jenis_pergerakan', 'Keluar')
                    ->whereHas('pesanan', fn ($q) => $q->where('status_pesanan', 'Booked'))
                    ->whereHas('barang', fn ($q) => $q->where('divisi', $userDivisi))
                    ->orderByDesc('tanggal')
                    ->get();
            }
        }

        // Log Barang Keluar & Pengembalian (Admin & Owner)
        $activeLogStatus = strtolower(trim((string) $request->query('log_status', 'semua')));
        if (!in_array($activeLogStatus, ['semua', 'keluar', 'baik', 'rusak', 'hilang'], true)) {
            $activeLogStatus = 'semua';
        }

        $logCounts = [
            'semua'  => 0,
            'keluar' => 0,
            'baik'   => 0,
            'rusak'  => 0,
            'hilang' => 0,
        ];
        $pergerakanList = collect();
        $legacyDendaMap = collect();
        $barangRusakIds = [];
        $barangCatatanIds = [];

        if ($bisaKelola) {
            $barangRusakIds = PergerakanBarang::where('jenis_pergerakan', 'Masuk')
                ->where('kondisi_kembali', 'Rusak')
                ->distinct()
                ->pluck('id_barang')
                ->map(fn ($id) => (int) $id)
                ->all();

            $barangCatatanIds = PergerakanBarang::whereNotNull('catatan')
                ->where('catatan', '!=', '')
                ->distinct()
                ->pluck('id_barang')
                ->map(fn ($id) => (int) $id)
                ->all();

            $logCounts = [
                'semua'  => PergerakanBarang::count(),
                'keluar' => PergerakanBarang::where('jenis_pergerakan', 'Keluar')->count(),
                'baik'   => PergerakanBarang::where('jenis_pergerakan', 'Masuk')->where('kondisi_kembali', 'Baik')->count(),
                'rusak'  => PergerakanBarang::where('jenis_pergerakan', 'Masuk')->where('kondisi_kembali', 'Rusak')->count(),
                'hilang' => PergerakanBarang::where('jenis_pergerakan', 'Masuk')->where('kondisi_kembali', 'Hilang')->count(),
            ];

            $logQuery = PergerakanBarang::with(['barang', 'pesanan.klien', 'penanggungJawab', 'denda']);
            if ($activeLogStatus === 'keluar') {
                $logQuery->where('jenis_pergerakan', 'Keluar');
            } elseif ($activeLogStatus === 'baik') {
                $logQuery->where('jenis_pergerakan', 'Masuk')->where('kondisi_kembali', 'Baik');
            } elseif ($activeLogStatus === 'rusak') {
                $logQuery->where('jenis_pergerakan', 'Masuk')->where('kondisi_kembali', 'Rusak');
            } elseif ($activeLogStatus === 'hilang') {
                $logQuery->where('jenis_pergerakan', 'Masuk')->where('kondisi_kembali', 'Hilang');
            }

            $pergerakanList = $logQuery
                ->orderByDesc('tanggal')
                ->orderByDesc('id_pergerakan')
                ->limit(50)
                ->get();

            $legacyDendaMap = Denda::whereNull('id_pergerakan')
                ->orderByDesc('id_denda')
                ->get()
                ->groupBy(fn ($d) => $d->id_pesanan . '|' . $d->id_barang . '|' . $d->jenis_denda);
        }

        return view('inventory.index', [
            'bisaKelola'            => $bisaKelola,
            'isTimLapangan'         => $isTimLapangan,
            'userDivisi'            => $userDivisi,
            'divisiBelumDitetapkan' => $divisiBelumDitetapkan,
            'barangList'            => $barangFiltered,
            'allBarangList'         => $bisaKelola ? $semuaBarang : collect(),
            'counts'                => $counts,
            'ringkasan'             => $ringkasan,
            'activeDivisi'          => $activeDivisi,
            'activeKategori'        => $activeKategori,
            'kategoriOptions'       => $kategoriOptions,
            'search'                => $search,
            'tugasPerlengkapan'     => $tugasPerlengkapan,
            'activeLogStatus'       => $activeLogStatus,
            'logCounts'             => $logCounts,
            'pergerakanList'        => $pergerakanList,
            'legacyDendaMap'        => $legacyDendaMap,
            'barangRusakIds'        => $barangRusakIds,
            'barangCatatanIds'      => $barangCatatanIds,
            'pesananList'           => $bisaKelola
                ? PesananJadwal::with('klien')->where('status_pesanan', 'Booked')->orderBy('tanggal_acara')->get()
                : collect(),
        ]);
    }

    public function detail($id)
    {
        $this->authorizeManager();

        $barang = BarangInventaris::findOrFail((int) $id);

        $pergerakan = PergerakanBarang::with(['denda', 'pesanan.klien', 'penanggungJawab'])
            ->where('id_barang', $barang->id_barang)
            ->orderByDesc('tanggal')
            ->orderByDesc('id_pergerakan')
            ->limit(50)
            ->get();

        $legacyDenda = Denda::where('id_barang', $barang->id_barang)
            ->whereNull('id_pergerakan')
            ->orderByDesc('id_denda')
            ->get()
            ->groupBy(fn ($d) => $d->id_pesanan . '|' . $d->id_barang . '|' . $d->jenis_denda);

        $riwayat = $pergerakan->map(function ($log) use ($legacyDenda) {
            $isKeluar = $log->jenis_pergerakan === 'Keluar';
            $kondisiRaw = $log->kondisi_kembali;

            if ($isKeluar) {
                $statusKey = 'keluar';
                $statusLabel = 'Keluar';
            } elseif ($kondisiRaw === 'Baik') {
                $statusKey = 'baik';
                $statusLabel = 'Kembali (Baik)';
            } elseif ($kondisiRaw === 'Normal') {
                $statusKey = 'normal';
                $statusLabel = 'Kembali (Normal)';
            } elseif ($kondisiRaw === 'Rusak') {
                $statusKey = 'rusak';
                $statusLabel = 'Kembali (Rusak)';
            } elseif ($kondisiRaw === 'Hilang') {
                $statusKey = 'hilang';
                $statusLabel = 'Hilang';
            } else {
                $statusKey = 'normal';
                $statusLabel = 'Kembali';
            }

            $linkedDenda = $log->denda;
            if (!$linkedDenda && in_array($kondisiRaw, ['Rusak', 'Hilang'], true)) {
                $legacyKey = $log->id_pesanan . '|' . $log->id_barang . '|' . $kondisiRaw;
                $linkedDenda = $legacyDenda->get($legacyKey)?->first();
            }

            $nominal = ($linkedDenda && (float) $linkedDenda->nominal > 0)
                ? (float) $linkedDenda->nominal
                : null;
            $catatan = trim((string) ($log->catatan ?? ''));

            return [
                'id_pergerakan'   => $log->id_pergerakan,
                'tanggal'         => $log->tanggal ? \Carbon\Carbon::parse($log->tanggal)->format('d/m/Y H:i') : '-',
                'status_key'      => $statusKey,
                'status_label'    => $statusLabel,
                'jumlah'          => (int) $log->jumlah,
                'catatan'         => $catatan !== '' ? $catatan : null,
                'denda_nominal'   => $nominal,
                'denda_formatted' => $nominal !== null ? WeddingConfig::rupiah($nominal) : null,
                'id_pesanan'      => $log->id_pesanan,
                'nama_klien'      => $log->pesanan?->klien?->nama_klien,
                'petugas'         => $log->penanggungJawab?->nama_lengkap,
            ];
        })->values();

        return response()->json([
            'barang' => [
                'id_barang'          => $barang->id_barang,
                'kode_barang'        => $barang->kode_barang,
                'nama_barang'        => $barang->nama_barang,
                'divisi'             => ($barang->divisi ?? 'Dekor') === 'MUA' ? 'MUA' : 'Dekor',
                'kategori'           => $barang->kategori,
                'jumlah_stok'        => (int) $barang->jumlah_stok,
                'kondisi'            => $barang->kondisi,
                'keterangan_kondisi' => trim((string) ($barang->keterangan_kondisi ?? '')) !== ''
                    ? trim((string) $barang->keterangan_kondisi)
                    : null,
            ],
            'riwayat' => $riwayat,
        ]);
    }

    public function simpanBarang(Request $request)
    {
        $this->authorizeManager();

        $request->validate([
            'kode_barang' => 'required|string|max:30|unique:barang_inventaris,kode_barang',
            'nama_barang' => 'required|string|max:100',
            'kategori'    => 'required|string|max:60',
            'divisi'      => 'required|in:Dekor,MUA',
            'jumlah_stok' => 'required|integer|min:0',
            'kondisi'     => 'required|in:Baik,Perlu Perbaikan,Rusak',
        ]);

        BarangInventaris::create([
            'kode_barang' => trim($request->input('kode_barang')),
            'nama_barang' => trim($request->input('nama_barang')),
            'kategori'    => trim($request->input('kategori')),
            'divisi'      => $request->input('divisi'),
            'jumlah_stok' => (int) $request->input('jumlah_stok'),
            'kondisi'     => $request->input('kondisi'),
        ]);

        return redirect()->route('inventaris.index')->with('success', 'Barang inventaris baru berhasil ditambahkan.');
    }

    public function barangKeluar(Request $request)
    {
        $this->authorizeManager();

        $request->validate([
            'id_pesanan' => 'required|integer|exists:pesanan_jadwal,id_pesanan',
            'id_barang'  => 'required|integer|exists:barang_inventaris,id_barang',
            'jumlah'     => 'required|integer|min:1',
            'catatan'    => 'nullable|string|max:255',
        ]);

        $barang = BarangInventaris::findOrFail((int) $request->input('id_barang'));
        $jumlah = (int) $request->input('jumlah');

        if ($barang->jumlah_stok < $jumlah) {
            return back()->with('danger', 'Stok barang tidak mencukupi (tersedia: ' . $barang->jumlah_stok . ').');
        }

        $catatan = trim((string) $request->input('catatan', ''));

        DB::transaction(function () use ($request, $barang, $jumlah, $catatan) {
            $barang->jumlah_stok -= $jumlah;
            $barang->save();

            PergerakanBarang::create([
                'id_pesanan'          => (int) $request->input('id_pesanan'),
                'id_barang'           => $barang->id_barang,
                'id_penanggung_jawab' => Auth::id(),
                'jenis_pergerakan'    => 'Keluar',
                'jumlah'              => $jumlah,
                'tanggal'             => now(),
                'kondisi_kembali'     => null,
                'catatan'             => $catatan !== '' ? $catatan : null,
            ]);
        });

        return redirect()->route('inventaris.index')->with('success', 'Pergerakan barang keluar berhasil dicatat.');
    }

    public function barangKembali(Request $request)
    {
        $this->authorizeManager();

        $rawNominal = (string) $request->input('nominal_denda', '');
        $cleanNominal = trim(preg_replace('/\D+/', '', $rawNominal) ?? '');
        $request->merge([
            'nominal_denda' => $cleanNominal === '' ? null : $cleanNominal,
            'jumlah_rusak'  => trim((string) $request->input('jumlah_rusak', '')) === '' ? null : $request->input('jumlah_rusak'),
            'catatan'       => trim((string) $request->input('catatan', '')),
        ]);

        $kondisiInput = (string) $request->input('kondisi_kembali', '');

        $request->validate([
            'id_pesanan'      => 'required|integer|exists:pesanan_jadwal,id_pesanan',
            'id_barang'       => 'required|integer|exists:barang_inventaris,id_barang',
            'jumlah'          => 'required|integer|min:1',
            'kondisi_kembali' => 'required|in:Baik,Rusak,Hilang',
            'jumlah_rusak'    => 'nullable|integer|min:1|lte:jumlah',
            'nominal_denda'   => 'nullable|numeric|min:0',
            'catatan'         => $kondisiInput === 'Rusak' ? 'required|string|max:255' : 'nullable|string|max:255',
        ], [
            'id_pesanan.required'      => 'Pesanan wajib dipilih.',
            'id_barang.required'       => 'Barang wajib dipilih.',
            'jumlah.required'          => 'Jumlah pengembalian wajib diisi.',
            'jumlah.min'               => 'Jumlah pengembalian minimal 1 unit.',
            'kondisi_kembali.required' => 'Kondisi pengembalian wajib dipilih.',
            'kondisi_kembali.in'       => 'Kondisi pengembalian harus Baik, Rusak, atau Hilang.',
            'jumlah_rusak.integer'     => 'Jumlah barang rusak harus berupa angka bulat.',
            'jumlah_rusak.min'         => 'Jumlah barang rusak minimal 1 unit.',
            'jumlah_rusak.lte'         => 'Jumlah barang rusak tidak boleh melebihi jumlah total pengembalian.',
            'nominal_denda.numeric'    => 'Nominal denda harus berupa angka yang valid.',
            'nominal_denda.min'        => 'Nominal denda tidak boleh negatif.',
            'catatan.required'         => 'Catatan kerusakan wajib diisi saat barang dikembalikan dalam kondisi rusak.',
            'catatan.max'              => 'Catatan maksimal 255 karakter.',
        ]);

        DB::transaction(function () use ($request) {
            $barang = BarangInventaris::findOrFail((int) $request->input('id_barang'));
            $idPesanan = (int) $request->input('id_pesanan');
            $jumlah = (int) $request->input('jumlah');
            $kondisi = (string) $request->input('kondisi_kembali');
            $catatan = trim((string) $request->input('catatan', ''));
            $nominalDenda = (float) ($request->input('nominal_denda') ?? 0);
            $jumlahRusakInput = $request->input('jumlah_rusak');
            $isPartialRusak = $kondisi === 'Rusak'
                && $jumlahRusakInput !== null
                && (int) $jumlahRusakInput < $jumlah;
            $now = now();

            if ($isPartialRusak) {
                $qtyRusak = (int) $jumlahRusakInput;
                $qtyBaik = $jumlah - $qtyRusak;
                $ringkasanParsial = "Pengembalian parsial: {$qtyBaik} baik, {$qtyRusak} rusak.";

                $barang->jumlah_stok += $jumlah;
                $barang->save();

                PergerakanBarang::create([
                    'id_pesanan'          => $idPesanan,
                    'id_barang'           => $barang->id_barang,
                    'id_penanggung_jawab' => Auth::id(),
                    'jenis_pergerakan'    => 'Masuk',
                    'jumlah'              => $qtyBaik,
                    'tanggal'             => $now,
                    'kondisi_kembali'     => 'Baik',
                    'catatan'             => $ringkasanParsial,
                ]);

                $catatanRusak = mb_substr($ringkasanParsial . ' ' . $catatan, 0, 255, 'UTF-8');
                $pergerakanRusak = PergerakanBarang::create([
                    'id_pesanan'          => $idPesanan,
                    'id_barang'           => $barang->id_barang,
                    'id_penanggung_jawab' => Auth::id(),
                    'jenis_pergerakan'    => 'Masuk',
                    'jumlah'              => $qtyRusak,
                    'tanggal'             => $now,
                    'kondisi_kembali'     => 'Rusak',
                    'catatan'             => $catatanRusak,
                ]);

                Denda::create([
                    'id_pesanan'    => $idPesanan,
                    'id_barang'     => $barang->id_barang,
                    'id_pergerakan' => $pergerakanRusak->id_pergerakan,
                    'jenis_denda'   => 'Rusak',
                    'jumlah_unit'   => $qtyRusak,
                    'nominal'       => $nominalDenda,
                    'catatan'       => $catatan,
                ]);

                return;
            }

            if ($kondisi !== 'Hilang') {
                $barang->jumlah_stok += $jumlah;
                $barang->save();
            }

            $pergerakan = PergerakanBarang::create([
                'id_pesanan'          => $idPesanan,
                'id_barang'           => $barang->id_barang,
                'id_penanggung_jawab' => Auth::id(),
                'jenis_pergerakan'    => 'Masuk',
                'jumlah'              => $jumlah,
                'tanggal'             => $now,
                'kondisi_kembali'     => $kondisi,
                'catatan'             => $catatan !== '' ? $catatan : null,
            ]);

            if (in_array($kondisi, ['Rusak', 'Hilang'], true)) {
                Denda::create([
                    'id_pesanan'    => $idPesanan,
                    'id_barang'     => $barang->id_barang,
                    'id_pergerakan' => $pergerakan->id_pergerakan,
                    'jenis_denda'   => $kondisi,
                    'jumlah_unit'   => $jumlah,
                    'nominal'       => $nominalDenda,
                    'catatan'       => $catatan !== '' ? $catatan : null,
                ]);
            }
        });

        return redirect()->route('inventaris.index')->with('success', 'Pengembalian barang berhasil dicatat.');
    }
}
