<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\PesananJadwal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index()
    {
        $pembayaranList = Pembayaran::with(['pesanan.klien', 'pesanan.paket'])
            ->orderByDesc('tanggal_bayar')
            ->get();

        $pesananList = PesananJadwal::with(['klien', 'paket'])
            ->where('status_pesanan', '!=', 'Dibatalkan')
            ->orderByDesc('tanggal_acara')
            ->get();

        return view('payment.index', [
            'pembayaranList' => $pembayaranList,
            'pesananList'    => $pesananList,
        ]);
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'id_pesanan'        => 'required|integer|exists:pesanan_jadwal,id_pesanan',
            'nominal'           => 'required|numeric|min:1',
            'metode_bayar'      => 'required|in:Tunai,Transfer Bank,QRIS',
            'status_pembayaran' => 'required|in:DP,Pelunasan',
        ]);

        DB::transaction(function () use ($request) {
            $idPesanan = (int) $request->input('id_pesanan');
            $noKuitansi = 'KWT-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));

            Pembayaran::create([
                'id_pesanan'        => $idPesanan,
                'tanggal_bayar'     => now(),
                'nominal'           => (float) $request->input('nominal'),
                'metode_bayar'      => $request->input('metode_bayar'),
                'no_kuitansi'       => $noKuitansi,
                'status_pembayaran' => $request->input('status_pembayaran'),
                'keterangan'        => trim((string) $request->input('keterangan', '')),
            ]);

            $pesanan = PesananJadwal::findOrFail($idPesanan);
            $totalBayar = (float) Pembayaran::where('id_pesanan', $idPesanan)->sum('nominal');
            if ($totalBayar >= (float) $pesanan->total_tagihan && (float) $pesanan->total_tagihan > 0) {
                $pesanan->status_pembayaran = 'Lunas';
            } else {
                $pesanan->status_pembayaran = 'DP';
            }
            $pesanan->save();
        });

        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function kuitansi($id)
    {
        $pembayaran = Pembayaran::with(['pesanan.klien', 'pesanan.paket'])->findOrFail($id);

        return view('payment.kuitansi', [
            'pembayaran' => $pembayaran,
        ]);
    }
}
