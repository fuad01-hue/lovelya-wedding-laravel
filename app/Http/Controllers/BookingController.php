<?php

namespace App\Http\Controllers;

use App\Models\Klien;
use App\Models\PaketLayanan;
use App\Models\Pembayaran;
use App\Models\Pengguna;
use App\Models\PenugasanTim;
use App\Models\PesananJadwal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public const SLOTS = [
        'Pagi (08:00 - 13:00)',
        'Siang/Sore (14:00 - 19:00)',
        'Full Day (08:00 - 21:00)',
    ];

    public function index()
    {
        $pesanan = PesananJadwal::with(['klien', 'paket'])
            ->orderByDesc('tanggal_acara')
            ->orderByDesc('id_pesanan')
            ->get();

        return view('booking.index', [
            'pesananList' => $pesanan,
            'klienList'   => Klien::orderBy('nama_klien')->get(),
            'paketList'   => PaketLayanan::getCatalog(),
            'slots'       => self::SLOTS,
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
            ->where('status_pesanan', '!=', 'Dibatalkan')
            ->exists();

        if ($bentrok) {
            return back()->withInput()->with('danger', 'Jadwal bentrok! Tanggal dan slot waktu tersebut sudah dipesan.');
        }

        $paket = PaketLayanan::findCatalogItem((string) $request->input('id_paket'));
        $harga = $paket ? (float) $paket['harga'] : 0;

        PesananJadwal::create([
            'id_klien'          => (int) $request->input('id_klien'),
            'id_paket'          => (int) $request->input('id_paket'),
            'tanggal_acara'     => $request->input('tanggal_acara'),
            'slot_waktu'        => $request->input('slot_waktu'),
            'lokasi_acara'      => trim($request->input('lokasi_acara')),
            'catatan_dekorasi'  => trim((string) $request->input('catatan_dekorasi', '')),
            'status_pesanan'    => 'Booked',
            'total_tagihan'     => $harga,
            'status_pembayaran' => 'Belum Bayar',
        ]);

        return redirect()->route('pesanan.index')->with('success', 'Pesanan baru berhasil disimpan.');
    }

    public function detail($id)
    {
        $pesanan = PesananJadwal::with(['klien', 'paket', 'pembayaran', 'penugasanTim.pengguna'])->findOrFail($id);
        $timList = Pengguna::whereIn('peran', ['Tim Lapangan', 'MUA', 'Dekorasi'])
            ->where('status_aktif', 1)
            ->orderBy('nama_lengkap')
            ->get();

        return view('booking.detail', [
            'pesanan' => $pesanan,
            'timList' => $timList,
            'slots'   => self::SLOTS,
        ]);
    }

    public function update(Request $request, $id)
    {
        $pesanan = PesananJadwal::findOrFail($id);
        $pesanan->update([
            'tanggal_acara'    => $request->input('tanggal_acara', $pesanan->tanggal_acara),
            'slot_waktu'       => $request->input('slot_waktu', $pesanan->slot_waktu),
            'lokasi_acara'     => trim((string) $request->input('lokasi_acara', $pesanan->lokasi_acara)),
            'catatan_dekorasi' => trim((string) $request->input('catatan_dekorasi', $pesanan->catatan_dekorasi)),
            'status_pesanan'   => $request->input('status_pesanan', $pesanan->status_pesanan),
        ]);

        return redirect()->route('pesanan.detail', $id)->with('success', 'Data pesanan berhasil diperbarui.');
    }

    public function batalkan($id)
    {
        $pesanan = PesananJadwal::findOrFail($id);
        $pesanan->status_pesanan = 'Dibatalkan';
        $pesanan->save();

        return redirect()->route('pesanan.index')->with('warning', 'Pesanan #' . $id . ' telah dibatalkan.');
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

        return view('booking.jadwal_tim', [
            'user'  => $user,
            'tugas' => $tugas,
        ]);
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
            'nama_klien'    => 'required|string|max:100',
            'no_telepon'    => 'required|string|max:25',
            'alamat'        => 'required|string',
            'id_paket'      => 'required|integer',
            'tanggal_acara' => 'required|date',
            'slot_waktu'    => 'required|string',
            'lokasi_acara'  => 'required|string',
        ]);

        $tanggal = $request->input('tanggal_acara');
        $slot = $request->input('slot_waktu');

        $bentrok = PesananJadwal::where('tanggal_acara', $tanggal)
            ->where('slot_waktu', $slot)
            ->where('status_pesanan', '!=', 'Dibatalkan')
            ->exists();

        if ($bentrok) {
            $terpakai = PesananJadwal::where('tanggal_acara', $tanggal)
                ->where('status_pesanan', '!=', 'Dibatalkan')
                ->pluck('slot_waktu')
                ->toArray();
            $rekomendasi = array_values(array_diff(self::SLOTS, $terpakai));

            return back()->withInput()
                ->with('danger', 'Maaf, tanggal dan slot waktu tersebut sudah terisi.')
                ->with('rekomendasi_slot', $rekomendasi);
        }

        $paket = PaketLayanan::findCatalogItem((string) $request->input('id_paket'));
        $harga = $paket ? (float) $paket['harga'] : 0;

        $pesanan = DB::transaction(function () use ($request, $harga) {
            $klien = Klien::create([
                'nama_klien' => trim($request->input('nama_klien')),
                'no_telepon' => trim($request->input('no_telepon')),
                'alamat'     => trim($request->input('alamat')),
            ]);

            return PesananJadwal::create([
                'id_klien'          => $klien->id_klien,
                'id_paket'          => (int) $request->input('id_paket'),
                'tanggal_acara'     => $request->input('tanggal_acara'),
                'slot_waktu'        => $request->input('slot_waktu'),
                'lokasi_acara'      => trim($request->input('lokasi_acara')),
                'catatan_dekorasi'  => trim((string) $request->input('catatan_dekorasi', '')),
                'status_pesanan'    => 'Booked',
                'total_tagihan'     => $harga,
                'status_pembayaran' => 'Belum Bayar',
            ]);
        });

        return redirect()->route('dashboard')
            ->with('customer_booking_success', [
                'id_pesanan'    => $pesanan->id_pesanan,
                'nama_paket'    => $paket['nama_paket'] ?? 'Paket Pilihan',
                'tanggal_acara' => $pesanan->tanggal_acara,
                'slot_waktu'    => $pesanan->slot_waktu,
            ])
            ->with('success', 'Pesanan Anda berhasil dikirim! Tim kami akan segera menghubungi Anda.');
    }
}
