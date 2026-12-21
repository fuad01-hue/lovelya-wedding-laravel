@extends('layouts.app')

@section('title', 'Inventaris - Lovelya Wedding')

@push('styles')
<style>
    .inv-shell {
        width: 100%;
        box-sizing: border-box;
        margin: 24px auto 48px;
        padding: 0 36px;
    }
    .inv-card {
        background: #FFFFFF;
        border: 1px solid #EDE4DA;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .inv-input {
        min-height: 44px;
        padding: 8px 12px;
        border: 1px solid #C8B8A8;
        border-radius: 8px;
        background: #FFF;
        box-sizing: border-box;
        color: #2C221E;
    }
    .inv-input:focus-visible,
    .inv-btn:focus-visible {
        outline: 2px solid #9e472a;
        outline-offset: 2px;
    }
    .inv-btn {
        min-height: 44px;
        background: #9e472a;
        color: #FFF;
        border: none;
        border-radius: 9999px;
        font-weight: 600;
        cursor: pointer;
        padding: 0 18px;
    }
    .inv-table-wrap {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .inv-table {
        width: 100%;
        min-width: 560px;
        border-collapse: collapse;
        font-size: 0.9rem;
        color: #2C221E;
    }
    .inv-table th {
        padding: 10px 8px;
        border-bottom: 2px solid #EDE4DA;
        text-align: left;
    }
    .inv-table td {
        padding: 10px 8px;
        border-bottom: 1px solid #F4EDE4;
    }
    @media (max-width: 640px) {
        .inv-shell {
            padding: 0 12px;
            margin-top: 16px;
        }
        .inv-card {
            padding: 14px;
        }
    }
</style>
@endpush

@section('content')
<div class="inv-shell">
    <h1 style="margin:0 0 18px; font-size:1.9rem;">Manajemen Inventaris &amp; Logistik</h1>

    @if($isOwner)
        <div class="inv-card">
            <h2 style="margin:0 0 12px; font-size:1.3rem;">Tambah Barang Inventaris</h2>
            <form action="{{ route('inventaris.barang.simpan') }}" method="POST" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:12px;">
                @csrf
                <input type="text" name="kode_barang" placeholder="Kode Barang" value="{{ old('kode_barang') }}" required class="inv-input">
                <input type="text" name="nama_barang" placeholder="Nama Barang" value="{{ old('nama_barang') }}" required class="inv-input">
                <input type="text" name="kategori" placeholder="Kategori" value="{{ old('kategori') }}" required class="inv-input">
                <input type="number" name="jumlah_stok" placeholder="Stok" min="0" value="{{ old('jumlah_stok') }}" required class="inv-input">
                <select name="kondisi" required class="inv-input" aria-label="Kondisi barang">
                    <option value="Baik" {{ old('kondisi') === 'Baik' ? 'selected' : '' }}>Baik</option>
                    <option value="Perlu Perbaikan" {{ old('kondisi') === 'Perlu Perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
                    <option value="Rusak" {{ old('kondisi') === 'Rusak' ? 'selected' : '' }}>Rusak</option>
                </select>
                <button type="submit" class="inv-btn">Simpan Barang</button>
            </form>
        </div>
    @else
        <div class="inv-card" style="background:#FAF6F2; color:#4A3B34; font-size:0.9rem; margin-bottom:20px;">
            Mode lihat saja. Penambahan dan perubahan data barang inventaris hanya dapat dilakukan oleh Owner.
        </div>
    @endif

    <div class="inv-card">
        <h2 style="margin:0 0 12px; font-size:1.3rem;">Daftar Stok Barang</h2>
        <div class="inv-table-wrap">
            <table class="inv-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Kondisi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangList as $b)
                        <tr>
                            <td>{{ $b->kode_barang }}</td>
                            <td>{{ $b->nama_barang }}</td>
                            <td>{{ $b->kategori }}</td>
                            <td>{{ $b->jumlah_stok }}</td>
                            <td>{{ $b->kondisi }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center; padding:24px 8px; color:#5C4B43;">Belum ada data barang inventaris.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
