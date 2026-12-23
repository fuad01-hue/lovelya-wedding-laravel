<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\PesananJadwal;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index()
    {
        $pembayaranList = Pembayaran::with(['pesanan.klien', 'pesanan.paket'])
            ->orderByDesc('tanggal_bayar')
            ->get();

        $pesananList = PesananJadwal::with(['klien', 'paket', 'pembayaran'])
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
        $sudahDibayar = (float) Pembayaran::where('id_pesanan', $idPesanan)
            ->where('status_verifikasi', 'Terverifikasi')
            ->sum('nominal');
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

        DB::transaction(function () use ($request, $idPesanan) {
            $pesanan = PesananJadwal::where('id_pesanan', $idPesanan)->lockForUpdate()->firstOrFail();
            $noKuitansi = 'KWT-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));

            Pembayaran::create([
                'id_pesanan'        => $idPesanan,
                'tanggal_bayar'     => now(),
                'nominal'           => (float) $request->input('nominal'),
                'metode_bayar'      => $request->input('metode_bayar'),
                'no_kuitansi'       => $noKuitansi,
                'status_pembayaran' => $request->input('status_pembayaran'),
                'status_verifikasi' => 'Terverifikasi',
                'sumber_input'      => 'admin',
                'diverifikasi_oleh' => Auth::id(),
                'diverifikasi_pada' => now(),
                'keterangan'        => trim((string) $request->input('keterangan', '')),
            ]);

            $pesanan->syncStatusPembayaran();
        });

        if ($request->filled('redirect_to_detail')) {
            return redirect()->route('pesanan.detail', $idPesanan)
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

    public function bayarDummy(Request $request, $id)
    {
        if (!config('payment.dummy_enabled', true)) {
            abort(403, 'Mode simulasi pembayaran tidak aktif.');
        }

        $user = Auth::user();
        $pesanan = PesananJadwal::with('klien')->findOrFail($id);

        $isOwnerCustomer = $user && $user->isCustomer()
            && strcasecmp(trim((string) ($pesanan->klien->nama_klien ?? '')), trim((string) $user->nama_lengkap)) === 0;

        if (!$isOwnerCustomer) {
            abort(403, 'Akses ditolak. Hanya pemesan yang dapat melakukan pembayaran ini.');
        }

        $cleanNominal = (string) preg_replace('/\D/', '', (string) $request->input('nominal', ''));
        $nominal = $cleanNominal === '' ? 0 : (int) $cleanNominal;

        $totalTagihan = (float) $pesanan->total_tagihan;
        $totalTerverifikasi = (float) Pembayaran::where('id_pesanan', $pesanan->id_pesanan)
            ->where('status_verifikasi', 'Terverifikasi')
            ->sum('nominal');
        $sisaTagihan = max(0, (int) round($totalTagihan - $totalTerverifikasi));
        $minimalDp = (int) ceil($totalTagihan * 0.30);

        if ($sisaTagihan <= 0) {
            return redirect()->route('booking.bukti', $pesanan->id_pesanan)
                ->with('info', 'Pesanan ini sudah lunas.');
        }

        if ($nominal <= 0) {
            return back()->withInput()->withErrors([
                'nominal' => 'Nominal pembayaran wajib diisi.',
            ]);
        }

        if ($totalTerverifikasi <= 0 && $nominal < $sisaTagihan && $nominal < $minimalDp) {
            return back()->withInput()->withErrors([
                'nominal' => 'Nominal DP minimal 30% dari total tagihan (minimal Rp ' . number_format($minimalDp, 0, ',', '.') . ').',
            ]);
        }

        if ($nominal > $sisaTagihan) {
            return back()->withInput()->withErrors([
                'nominal' => 'Nominal pembayaran tidak boleh melebihi sisa tagihan (maksimal Rp ' . number_format($sisaTagihan, 0, ',', '.') . ').',
            ]);
        }

        DB::transaction(function () use ($pesanan, $nominal, $totalTagihan, $totalTerverifikasi) {
            $locked = PesananJadwal::where('id_pesanan', $pesanan->id_pesanan)->lockForUpdate()->firstOrFail();
            $jenisBayar = ($totalTerverifikasi + $nominal >= $totalTagihan) ? 'Pelunasan' : 'DP';

            Pembayaran::create([
                'id_pesanan'         => $locked->id_pesanan,
                'tanggal_bayar'      => now(),
                'nominal'            => $nominal,
                'metode_bayar'       => 'Simulasi Pembayaran',
                'no_kuitansi'        => 'KWT-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6)),
                'status_pembayaran'  => $jenisBayar,
                'status_verifikasi'  => 'Terverifikasi',
                'sumber_input'       => 'dummy_customer',
                'gateway_order_id'   => 'SIM-' . $locked->id_pesanan . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6)),
                'diverifikasi_pada'  => now(),
                'catatan_verifikasi' => 'Pembayaran lanjutan (mode simulasi)',
                'keterangan'         => 'Pembayaran ' . $jenisBayar . ' (Mode Simulasi)',
            ]);

            $locked->syncStatusPembayaran();
        });

        return redirect()->route('booking.bukti', $pesanan->id_pesanan)
            ->with('success', 'Pembayaran sebesar Rp ' . number_format($nominal, 0, ',', '.') . ' berhasil tercatat (Mode Simulasi).');
    }

    public function midtransToken(Request $request, $id, MidtransService $midtrans)
    {
        $user = Auth::user();
        $pesanan = PesananJadwal::with(['klien', 'paket'])->findOrFail($id);

        $isOwnerCustomer = $user && $user->isCustomer()
            && strcasecmp(trim((string) ($pesanan->klien->nama_klien ?? '')), trim((string) $user->nama_lengkap)) === 0;

        if (!$isOwnerCustomer) {
            return response()->json([
                'message' => 'Akses ditolak. Hanya pemesan yang dapat membuat pembayaran ini.',
            ], 403);
        }

        if (!$midtrans->isConfigured()) {
            return response()->json([
                'message' => 'Pembayaran otomatis belum diaktifkan. Gunakan konfirmasi WhatsApp atau hubungi Admin.',
            ], 503);
        }

        $cleanNominal = (string) preg_replace('/\D/', '', (string) $request->input('nominal', ''));
        $nominal = $cleanNominal === '' ? 0 : (int) $cleanNominal;

        $totalTagihan = (float) $pesanan->total_tagihan;
        $totalTerverifikasi = (float) Pembayaran::where('id_pesanan', $pesanan->id_pesanan)
            ->where('status_verifikasi', 'Terverifikasi')
            ->sum('nominal');
        $sisaTagihan = max(0, (int) round($totalTagihan - $totalTerverifikasi));
        $minimalDp = (int) ceil($totalTagihan * 0.30);

        if ($sisaTagihan <= 0) {
            return response()->json(['message' => 'Pesanan ini sudah lunas.'], 422);
        }
        if ($nominal <= 0) {
            return response()->json(['message' => 'Nominal pembayaran wajib diisi.'], 422);
        }
        if ($totalTerverifikasi <= 0 && $nominal < $sisaTagihan && $nominal < $minimalDp) {
            return response()->json([
                'message' => 'Nominal DP minimal 30% dari total tagihan (minimal Rp ' . number_format($minimalDp, 0, ',', '.') . ').',
            ], 422);
        }
        if ($nominal > $sisaTagihan) {
            return response()->json([
                'message' => 'Nominal pembayaran tidak boleh melebihi sisa tagihan (maksimal Rp ' . number_format($sisaTagihan, 0, ',', '.') . ').',
            ], 422);
        }

        $jenis = ($totalTerverifikasi + $nominal >= $totalTagihan) ? 'Pelunasan' : 'DP';
        $orderId = 'LW-' . $pesanan->id_pesanan . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6)) . '-' . time();
        $noKuitansi = 'KWT-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));

        $pembayaran = DB::transaction(function () use ($pesanan, $nominal, $jenis, $orderId, $noKuitansi) {
            PesananJadwal::where('id_pesanan', $pesanan->id_pesanan)->lockForUpdate()->firstOrFail();

            return Pembayaran::create([
                'id_pesanan'                 => $pesanan->id_pesanan,
                'tanggal_bayar'              => now(),
                'nominal'                    => $nominal,
                'metode_bayar'               => 'Transfer Bank',
                'no_kuitansi'                => $noKuitansi,
                'status_pembayaran'          => $jenis,
                'status_verifikasi'          => 'Menunggu',
                'sumber_input'               => 'midtrans',
                'gateway_order_id'           => $orderId,
                'gateway_transaction_status' => 'pending',
                'keterangan'                 => 'Midtrans Snap (' . $jenis . ')',
            ]);
        });

        $snapResult = $midtrans->createSnapToken([
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => $nominal,
            ],
            'customer_details' => [
                'first_name' => $pesanan->klien->nama_klien ?? ($user->nama_lengkap ?? 'Pelanggan'),
                'phone'      => $pesanan->klien->no_telepon ?? '',
            ],
            'item_details' => [[
                'id'       => 'PKG-' . $pesanan->id_paket,
                'price'    => $nominal,
                'quantity' => 1,
                'name'     => mb_substr($jenis . ' - ' . $pesanan->nama_paket_tampil, 0, 50),
            ]],
        ]);

        if (!$snapResult['ok'] || empty($snapResult['snap_token'])) {
            $pembayaran->status_verifikasi = 'Ditolak';
            $pembayaran->catatan_verifikasi = $snapResult['message'] ?? 'Gagal membuat Snap token.';
            $pembayaran->save();

            return response()->json([
                'message' => $snapResult['message'] ?? 'Gagal menghubungi Midtrans. Silakan coba lagi atau gunakan WhatsApp.',
            ], 502);
        }

        return response()->json([
            'snap_token' => $snapResult['snap_token'],
            'order_id'   => $orderId,
            'nominal'    => $nominal,
            'jenis'      => $jenis,
        ]);
    }

    public function midtransWebhook(Request $request, MidtransService $midtrans)
    {
        $payload = $request->all();
        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmountString = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');

        if (!$midtrans->verifySignature($orderId, $statusCode, $grossAmountString, $signatureKey)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $pembayaran = Pembayaran::where('gateway_order_id', $orderId)->first();
        if (!$pembayaran) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        if ((int) round((float) $grossAmountString) !== (int) $pembayaran->nominal) {
            return response()->json(['message' => 'Amount mismatch'], 422);
        }

        if ($pembayaran->status_verifikasi === 'Terverifikasi') {
            return response()->json(['message' => 'Already verified'], 200);
        }

        $this->applyGatewayStatus($pembayaran, $payload);

        return response()->json(['message' => 'OK'], 200);
    }

    public function midtransCekStatus(Request $request, $id, MidtransService $midtrans)
    {
        $user = Auth::user();
        $pesanan = PesananJadwal::with(['klien', 'pembayaran'])->findOrFail($id);

        $isAdminOrOwner = $user && $user->hasRole(['Pemilik', 'Owner', 'Administrator', 'Admin']);
        $isOwnerCustomer = $user && $user->isCustomer()
            && strcasecmp(trim((string) ($pesanan->klien->nama_klien ?? '')), trim((string) $user->nama_lengkap)) === 0;

        if (!$isAdminOrOwner && !$isOwnerCustomer) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        $orderId = (string) $request->input('order_id', '');
        $query = Pembayaran::where('id_pesanan', $pesanan->id_pesanan)
            ->where('sumber_input', 'midtrans')
            ->whereNotNull('gateway_order_id');

        if ($orderId !== '') {
            $query->where('gateway_order_id', $orderId);
        } else {
            $query->where('status_verifikasi', 'Menunggu')->orderByDesc('id_pembayaran');
        }

        $pembayaran = $query->first();
        if (!$pembayaran) {
            return response()->json([
                'message'             => 'Tidak ada transaksi Midtrans menunggu untuk pesanan ini.',
                'status_verifikasi'   => null,
                'status_pembayaran'   => $pesanan->status_pembayaran,
                'total_terverifikasi' => (float) $pesanan->total_dibayar,
                'sisa_tagihan'        => (float) $pesanan->sisa_tagihan,
            ]);
        }

        if ($pembayaran->status_verifikasi !== 'Terverifikasi' && $midtrans->isConfigured()) {
            $res = $midtrans->fetchTransactionStatus((string) $pembayaran->gateway_order_id);
            if ($res['ok'] && is_array($res['data'])) {
                $this->applyGatewayStatus($pembayaran, $res['data']);
            }
        }

        $pesanan->refresh();
        $totalTerverifikasi = (float) Pembayaran::where('id_pesanan', $pesanan->id_pesanan)
            ->where('status_verifikasi', 'Terverifikasi')
            ->sum('nominal');
        $sisaTagihan = max(0.0, (float) $pesanan->total_tagihan - $totalTerverifikasi);

        return response()->json([
            'order_id'            => $pembayaran->gateway_order_id,
            'status_verifikasi'   => $pembayaran->fresh()->status_verifikasi,
            'status_pembayaran'   => $pesanan->status_pembayaran,
            'total_terverifikasi' => $totalTerverifikasi,
            'sisa_tagihan'        => $sisaTagihan,
        ]);
    }

    private function applyGatewayStatus(Pembayaran $pembayaran, array $statusData): void
    {
        DB::transaction(function () use ($pembayaran, $statusData) {
            $pesanan = PesananJadwal::where('id_pesanan', $pembayaran->id_pesanan)
                ->lockForUpdate()
                ->firstOrFail();

            $txStatus = (string) ($statusData['transaction_status'] ?? '');
            $fraudStatus = (string) ($statusData['fraud_status'] ?? '');
            $paymentType = (string) ($statusData['payment_type'] ?? '');

            $pembayaran->gateway_transaction_status = $txStatus !== '' ? $txStatus : $pembayaran->gateway_transaction_status;
            if ($paymentType !== '') {
                $pembayaran->gateway_payment_type = $paymentType;
            }

            if ($txStatus === 'settlement' || ($txStatus === 'capture' && $fraudStatus === 'accept')) {
                $pembayaran->status_verifikasi = 'Terverifikasi';
                $pembayaran->diverifikasi_pada = now();
            } elseif ($txStatus === 'pending') {
                $pembayaran->status_verifikasi = 'Menunggu';
            } elseif (in_array($txStatus, ['deny', 'cancel', 'expire'], true) || ($txStatus === 'capture' && $fraudStatus === 'deny')) {
                $pembayaran->status_verifikasi = 'Ditolak';
                $pembayaran->catatan_verifikasi = 'Status gateway: ' . $txStatus;
            }

            $pembayaran->save();
            $pesanan->syncStatusPembayaran();
        });
    }
}
