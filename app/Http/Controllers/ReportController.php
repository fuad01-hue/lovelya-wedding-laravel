<?php

namespace App\Http\Controllers;

use App\Models\BarangInventaris;
use App\Models\Denda;
use App\Models\Pembayaran;
use App\Models\PesananJadwal;

class ReportController extends Controller
{
    public function index()
    {
        $totalPendapatan = (float) Pembayaran::sum('nominal');
        $totalDenda = (float) Denda::sum('nominal');
        $totalPesanan = PesananJadwal::count();
        $pesananBooked = PesananJadwal::where('status_pesanan', 'Booked')->count();
        $pesananSelesai = PesananJadwal::where('status_pesanan', 'Selesai')->count();

        $pembayaranTerbaru = Pembayaran::with(['pesanan.klien'])
            ->orderByDesc('tanggal_bayar')
            ->limit(20)
            ->get();

        $stokMenipis = BarangInventaris::where('jumlah_stok', '<=', 5)->get();

        return view('reports.index', [
            'totalPendapatan'   => $totalPendapatan,
            'totalDenda'        => $totalDenda,
            'totalPesanan'      => $totalPesanan,
            'pesananBooked'     => $pesananBooked,
            'pesananSelesai'    => $pesananSelesai,
            'pembayaranTerbaru' => $pembayaranTerbaru,
            'stokMenipis'       => $stokMenipis,
        ]);
    }
}
