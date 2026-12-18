<?php

namespace App\Http\Controllers;

use App\Models\Klien;
use App\Models\PaketLayanan;
use Illuminate\Http\Request;

class MasterController extends Controller
{
    public function index()
    {
        return view('master.index', [
            'klienList' => Klien::orderByDesc('id_klien')->get(),
            'paketList' => PaketLayanan::getCatalog(),
        ]);
    }

    public function simpanKlien(Request $request)
    {
        $request->validate([
            'nama_klien' => 'required|string|max:100',
            'no_telepon' => 'required|string|max:25',
            'alamat'     => 'required|string',
        ]);

        Klien::create([
            'nama_klien' => trim($request->input('nama_klien')),
            'no_telepon' => trim($request->input('no_telepon')),
            'alamat'     => trim($request->input('alamat')),
        ]);

        return redirect()->route('master.index')->with('success', 'Data klien baru berhasil disimpan.');
    }

    public function simpanPaket(Request $request)
    {
        $request->validate([
            'nama_paket' => 'required|string|max:100',
            'deskripsi'  => 'required|string',
            'harga'      => 'required|numeric|min:0',
        ]);

        PaketLayanan::create([
            'nama_paket' => trim($request->input('nama_paket')),
            'deskripsi'  => trim($request->input('deskripsi')),
            'harga'      => (float) $request->input('harga'),
        ]);

        return redirect()->route('master.index')->with('success', 'Paket layanan baru berhasil disimpan.');
    }
}
