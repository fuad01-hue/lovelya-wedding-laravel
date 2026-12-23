<?php

namespace App\Http\Controllers;

use App\Models\BarangInventaris;
use App\Models\Klien;
use App\Models\PaketLayanan;
use App\Models\Pembayaran;
use App\Models\PesananJadwal;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function landing()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('landing');
    }

    public function index()
    {
        $user = Auth::user();
        $bisaLihatKeuangan = $user && $user->hasRole(['Pemilik', 'Owner', 'Administrator', 'Admin']);

        if (!$bisaLihatKeuangan) {
            $ringkasan['pendapatan_hari_ini'] = 0;
            $ringkasan['pendapatan_minggu_ini'] = 0;
            $ringkasan['pendapatan_bulan_ini'] = 0;
            $ringkasan['total_pendapatan'] = 0;
            $chartHarianLabels = [];
            $chartHarianData = [];
            $chartBulananLabels = [];
            $chartBulananData = [];
        }

        if ($user->isCustomer()) {
            $paketList = PaketLayanan::getCatalog();
            $jadwalTerisi = PesananJadwal::where('status_pesanan', 'Booked')
                ->where('tanggal_acara', '>=', date('Y-m-d'))
                ->orderBy('tanggal_acara')
                ->get(['tanggal_acara', 'slot_waktu'])
                ->toArray();

            $riwayatPesanan = PesananJadwal::with(['klien', 'paket', 'pembayaran'])
                ->whereHas('klien', function ($q) use ($user) {
                    $q->where('nama_klien', $user->nama_lengkap);
                })
                ->orderByDesc('id_pesanan')
                ->get();

            return view('dashboard.customer', [
                'user'           => $user,
                'paketList'      => $paketList,
                'jadwalTerisi'   => $jadwalTerisi,
                'riwayatPesanan' => $riwayatPesanan,
                'bisaLihatKeuangan' => $bisaLihatKeuangan,
            ]);
        }

        $now = Carbon::now();

        $ringkasan = [
            'total_pesanan_aktif'   => PesananJadwal::where('status_pesanan', 'Booked')->count(),
            'total_klien'           => Klien::count(),
            'pendapatan_hari_ini'   => (float) Pembayaran::where('status_verifikasi', 'Terverifikasi')->whereDate('tanggal_bayar', $now->toDateString())->sum('nominal'),
            'pendapatan_minggu_ini' => (float) Pembayaran::where('status_verifikasi', 'Terverifikasi')->whereBetween('tanggal_bayar', [
                $now->copy()->startOfWeek()->toDateString(),
                $now->copy()->endOfWeek()->toDateString(),
            ])->sum('nominal'),
            'pendapatan_bulan_ini'  => (float) Pembayaran::where('status_verifikasi', 'Terverifikasi')->whereMonth('tanggal_bayar', $now->month)
                ->whereYear('tanggal_bayar', $now->year)
                ->sum('nominal'),
            'total_pendapatan'      => (float) Pembayaran::where('status_verifikasi', 'Terverifikasi')->sum('nominal'),
            'stok_menipis'          => BarangInventaris::where('jumlah_stok', '<=', 5)->count(),
        ];

        $jadwalSemua = PesananJadwal::with(['klien', 'paket'])
            ->orderByDesc('tanggal_acara')
            ->get();

        // Grafik 1: Pendapatan 7 Hari Terakhir
        $chartHarianLabels = [];
        $chartHarianData = [];
        for ($i = 6; $i >= 0; $i--) {
            $tgl = $now->copy()->subDays($i);
            $chartHarianLabels[] = $tgl->translatedFormat('d M');
            $chartHarianData[] = (float) Pembayaran::where('status_verifikasi', 'Terverifikasi')->whereDate('tanggal_bayar', $tgl->toDateString())->sum('nominal');
        }

        // Grafik 2: Pendapatan 6 Bulan Terakhir
        $chartBulananLabels = [];
        $chartBulananData = [];
        for ($i = 5; $i >= 0; $i--) {
            $bln = $now->copy()->subMonthsNoOverflow($i);
            $chartBulananLabels[] = $bln->translatedFormat('M Y');
            $chartBulananData[] = (float) Pembayaran::whereMonth('tanggal_bayar', $bln->month)
                ->whereYear('tanggal_bayar', $bln->year)
                ->sum('nominal');
        }

        return view('dashboard.index', [
            'user'               => $user,
            'ringkasan'          => $ringkasan,
            'jadwalSemua'        => $jadwalSemua,
            'chartHarianLabels'  => $chartHarianLabels,
            'chartHarianData'    => $chartHarianData,
            'chartBulananLabels' => $chartBulananLabels,
            'chartBulananData'   => $chartBulananData,
            'bisaLihatKeuangan'  => $bisaLihatKeuangan,
        ]);
    }

    public function paketDetail(string $id)
    {
        $paket = PaketLayanan::findCatalogItem($id);
        if ($paket === null) {
            abort(404, 'Paket layanan yang Anda cari tidak tersedia atau telah dihapus.');
        }

        $user = Auth::user();
        $bisaLihatKeuangan = $user && $user->hasRole(['Pemilik', 'Owner', 'Administrator', 'Admin']);

        return view('paket_detail', [
            'user'              => $user,
            'paket'             => $paket,
            'paketList'         => PaketLayanan::getCatalog(),
            'bisaLihatKeuangan' => $bisaLihatKeuangan,
        ]);
    }
}
