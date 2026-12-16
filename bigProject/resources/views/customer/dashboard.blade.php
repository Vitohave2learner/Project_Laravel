@extends('layouts.app')

@section('judul', 'Dashboard Customer')

@section('isi')
    <p>Selamat datang di halaman customer untuk melihat daftar dan detail produk.</p>

    <hr>

    <h3>Ringkasan Data</h3>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Total Produk</th>
                <th>Total Kategori</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $totalProduk }}</td>
                <td>{{ $totalKategori }}</td>
            </tr>
        </tbody>
    </table>

    <h3>Produk Terbaru</h3>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produkTerbaru as $produk)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $produk->kode ?? '-' }}</td>
                    <td>{{ $produk->nama }}</td>
                    <td>{{ $produk->kategori->nama ?? '-' }}</td>
                    <td>Rp {{ number_format($produk->harga ?? 0, 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('customer.catalog.show', $produk->id) }}">Detail</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada data produk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection