<?php

namespace App\Http\Controllers;

use App\Models\BarangInventaris;
use App\Models\Denda;
use App\Models\PergerakanBarang;
use App\Models\PesananJadwal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    private function authorizeOwner(): void
    {
        $user = Auth::user();
        abort_unless(
            $user && $user->hasRole(['Pemilik', 'Owner']),
            403,
            'Akses ditolak: Hanya Owner yang dapat menambah atau mengubah data inventaris.'
        );
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $semuaBarang = BarangInventaris::orderBy('kode_barang')->orderBy('nama_barang')->get();

        $activeDivisi = (string) $request->query('divisi', 'Semua');
        if (!in_array($activeDivisi, ['Semua', 'Dekor', 'MUA'], true)) {
            $activeDivisi = 'Semua';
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
                'jenis' => $dekorItems->count(),
                'stok'  => (int) $dekorItems->sum('jumlah_stok'),
                'perlu_cek' => $dekorItems->whereIn('kondisi', ['Perlu Perbaikan', 'Rusak'])->count(),
            ],
            'MUA' => [
                'jenis' => $muaItems->count(),
                'stok'  => (int) $muaItems->sum('jumlah_stok'),
                'perlu_cek' => $muaItems->whereIn('kondisi', ['Perlu Perbaikan', 'Rusak'])->count(),
            ],
        ];

        $sumberKategori = match ($activeDivisi) {
            'Dekor' => $dekorItems,
            'MUA'   => $muaItems,
            default => $semuaBarang,
        };
        $kategoriOptions = $sumberKategori->pluck('kategori')->filter()->unique()->sort()->values()->toArray();

        $barangFiltered = $semuaBarang->filter(function ($b) use ($activeDivisi, $activeKategori, $search) {
            $div = $b->divisi ?? 'Dekor';
            if ($activeDivisi !== 'Semua' && $div !== $activeDivisi) {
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

        return view('inventory.index', [
            'isOwner'         => $user && $user->hasRole(['Pemilik', 'Owner']),
            'barangList'      => $barangFiltered,
            'allBarangList'   => $semuaBarang,
            'counts'          => $counts,
            'ringkasan'       => $ringkasan,
            'activeDivisi'    => $activeDivisi,
            'activeKategori'  => $activeKategori,
            'kategoriOptions' => $kategoriOptions,
            'search'          => $search,
            'pergerakanList'  => PergerakanBarang::with(['barang', 'pesanan.klien', 'penanggungJawab'])
                ->orderByDesc('tanggal')
                ->limit(30)
                ->get(),
            'pesananList'     => PesananJadwal::with('klien')
                ->where('status_pesanan', 'Booked')
                ->orderBy('tanggal_acara')
                ->get(),
        ]);
    }

    public function simpanBarang(Request $request)
    {
        $this->authorizeOwner();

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
        $this->authorizeOwner();

        $request->validate([
            'id_pesanan' => 'required|integer|exists:pesanan_jadwal,id_pesanan',
            'id_barang'  => 'required|integer|exists:barang_inventaris,id_barang',
            'jumlah'     => 'required|integer|min:1',
        ]);

        $barang = BarangInventaris::findOrFail((int) $request->input('id_barang'));
        $jumlah = (int) $request->input('jumlah');

        if ($barang->jumlah_stok < $jumlah) {
            return back()->with('danger', 'Stok barang tidak mencukupi (tersedia: ' . $barang->jumlah_stok . ').');
        }

        DB::transaction(function () use ($request, $barang, $jumlah) {
            $barang->jumlah_stok -= $jumlah;
            $barang->save();

            PergerakanBarang::create([
                'id_pesanan'          => (int) $request->input('id_pesanan'),
                'id_barang'           => $barang->id_barang,
                'id_penanggung_jawab' => Auth::id(),
                'jenis_pergerakan'    => 'Keluar',
                'jumlah'              => $jumlah,
                'tanggal'             => now(),
                'catatan'             => trim((string) $request->input('catatan', '')),
            ]);
        });

        return redirect()->route('inventaris.index')->with('success', 'Pergerakan barang keluar berhasil dicatat.');
    }

    public function barangKembali(Request $request)
    {
        $this->authorizeOwner();

        $request->validate([
            'id_pesanan'      => 'required|integer|exists:pesanan_jadwal,id_pesanan',
            'id_barang'       => 'required|integer|exists:barang_inventaris,id_barang',
            'jumlah'          => 'required|integer|min:1',
            'kondisi_kembali' => 'required|in:Baik,Rusak,Hilang',
        ]);

        DB::transaction(function () use ($request) {
            $barang = BarangInventaris::findOrFail((int) $request->input('id_barang'));
            $jumlah = (int) $request->input('jumlah');
            $kondisi = $request->input('kondisi_kembali');

            if ($kondisi !== 'Hilang') {
                $barang->jumlah_stok += $jumlah;
                $barang->save();
            }

            PergerakanBarang::create([
                'id_pesanan'          => (int) $request->input('id_pesanan'),
                'id_barang'           => $barang->id_barang,
                'id_penanggung_jawab' => Auth::id(),
                'jenis_pergerakan'    => 'Masuk',
                'jumlah'              => $jumlah,
                'tanggal'             => now(),
                'kondisi_kembali'     => $kondisi,
                'catatan'             => trim((string) $request->input('catatan', '')),
            ]);

            if (in_array($kondisi, ['Rusak', 'Hilang'], true)) {
                Denda::create([
                    'id_pesanan'  => (int) $request->input('id_pesanan'),
                    'id_barang'   => $barang->id_barang,
                    'jenis_denda' => $kondisi,
                    'jumlah_unit' => $jumlah,
                    'nominal'     => (float) $request->input('nominal_denda', 0),
                    'catatan'     => trim((string) $request->input('catatan', '')),
                ]);
            }
        });

        return redirect()->route('inventaris.index')->with('success', 'Pengembalian barang berhasil dicatat.');
    }
}
