<?php

namespace App\Http\Controllers;

use App\Models\BarangInventaris;
use App\Models\Klien;
use App\Models\PaketLayanan;
use App\Models\Pembayaran;
use App\Models\PesananJadwal;
use Illuminate\Http\Request;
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

        if ($user->isCustomer()) {
            $paketList = PaketLayanan::getCatalog();
            $jadwalTerisi = PesananJadwal::where('status_pesanan', '!=', 'Dibatalkan')
                ->where('tanggal_acara', '>=', date('Y-m-d'))
                ->orderBy('tanggal_acara')
                ->get(['tanggal_acara', 'slot_waktu'])
                ->toArray();

            return view('dashboard.customer', [
                'user'         => $user,
                'paketList'    => $paketList,
                'jadwalTerisi' => $jadwalTerisi,
            ]);
        }

        $ringkasan = [
            'total_pesanan_aktif' => PesananJadwal::where('status_pesanan', 'Booked')->count(),
            'total_klien'         => Klien::count(),
            'total_pendapatan'    => (float) Pembayaran::sum('nominal'),
            'stok_menipis'        => BarangInventaris::where('jumlah_stok', '<=', 5)->count(),
        ];

        $jadwalSemua = PesananJadwal::with(['klien', 'paket'])
            ->orderByDesc('tanggal_acara')
            ->get();

        return view('dashboard.index', [
            'user'        => $user,
            'ringkasan'   => $ringkasan,
            'jadwalSemua' => $jadwalSemua,
        ]);
    }

    public function paketDetail(string $id)
    {
        $paket = PaketLayanan::findCatalogItem($id);
        if ($paket === null) {
            abort(404, 'Paket layanan yang Anda cari tidak tersedia atau telah dihapus.');
        }

        return view('paket_detail', [
            'user'      => Auth::user(),
            'paket'     => $paket,
            'paketList' => PaketLayanan::getCatalog(),
        ]);
    }
}
