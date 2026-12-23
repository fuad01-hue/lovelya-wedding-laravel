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
        $rawNominal = (string) $request->input('nominal', '');
        $trimmedNominal = trim($rawNominal);
        if (preg_match('/^\d+\.\d{1,2}$/', $trimmedNominal)) {
            $trimmedNominal = explode('.', $trimmedNominal)[0];
        }
        $cleanNominal = ltrim((string) preg_replace('/\D+/', '', $trimmedNominal), '0');
        $request->merge([
            'nominal' => $cleanNominal === '' ? null : $cleanNominal,
        ]);

        $request->validate([
            'id_pesanan'        => 'required|integer|exists:pesanan_jadwal,id_pesanan',
            'nominal'           => 'required|numeric|min:1',
            'metode_bayar'      => 'required|in:Tunai,Transfer Bank,QRIS',
            'status_pembayaran' => 'required|in:DP,Pelunasan',
            'keterangan'        => 'nullable|string|max:255',
        ]);

        $idPesanan = (int) $request->input('id_pesanan');
        $pesananCheck = PesananJadwal::findOrFail($idPesanan);
        $totalTagihanCheck = (float) $pesananCheck->total_tagihan;
        $minimalDp = (int) ceil($totalTagihanCheck * 0.30);
        $sudahDibayar = (float) Pembayaran::where('id_pesanan', $idPesanan)->sum('nominal');
        $sisaTagihan = max(0, (int) round($totalTagihanCheck - $sudahDibayar));
        $nominalInput = (int) $request->input('nominal');
        $statusInput = (string) $request->input('status_pembayaran');

        if (($statusInput === 'DP' || $sudahDibayar < $minimalDp) && $totalTagihanCheck > 0) {
            if ($statusInput === 'Pelunasan' && $nominalInput === $sisaTagihan && $sisaTagihan > 0) {
                // Izinkan pembayaran penuh saat jenis pembayaran adalah Pelunasan
            } elseif ($nominalInput < $minimalDp) {
                return back()->withInput()->withErrors([
                    'nominal' => 'Nominal DP minimal 30% dari total tagihan (minimal Rp ' . number_format($minimalDp, 0, ',', '.') . ').',
                ]);
            } elseif ($sisaTagihan >= $minimalDp && $nominalInput > $sisaTagihan) {
                return back()->withInput()->withErrors([
                    'nominal' => 'Nominal pembayaran tidak boleh melebihi sisa tagihan (maksimal Rp ' . number_format($sisaTagihan, 0, ',', '.') . ').',
                ]);
            }
        }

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
            $totalTagihan = (float) $pesanan->total_tagihan;
            $totalBayar = (float) Pembayaran::where('id_pesanan', $idPesanan)->sum('nominal');

            $dpWajib = round($totalTagihan * 0.30);
            if ($totalTagihan > 0 && $totalBayar >= $totalTagihan) {
                $pesanan->status_pembayaran = 'Lunas';
            } elseif ($totalTagihan > 0 && $totalBayar >= $dpWajib) {
                $pesanan->status_pembayaran = 'DP';
            } elseif ($totalBayar > 0 && $pesanan->status_pembayaran === 'Belum Bayar') {
                // Jika nominal kurang dari 30%, status tetap Belum Bayar sampai DP 30% terpenuhi
                $pesanan->status_pembayaran = 'Belum Bayar';
            }
            $pesanan->save();
        });

        if ($request->filled('redirect_to_detail')) {
            return redirect()->route('pesanan.detail', (int) $request->input('id_pesanan'))
                ->with('success', 'Pembayaran berhasil dicatat dan status tagihan telah diperbarui.');
        }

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
