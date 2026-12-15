@extends('layouts.app')

@section('judul', 'Katalog Produk')

@section('isi')
    <div style="margin-bottom: 20px; display: flex; gap: 10px;">
        <a href="{{ route('customer.dashboard') }}" class="btn btn-reset">Dashboard</a>
        <a href="{{ route('customer.catalog.index') }}" class="btn">Katalog Produk</a>
    </div>

    <form action="{{ route('customer.catalog.index') }}" method="GET" class="filter-box">
        <div style="flex: 2; min-width: 220px;">
            <label style="display: block; font-size: 13px; margin-bottom: 6px;">Pencarian Produk</label>
            <input type="text"
                   name="search"
                   value="{{ old('search', request('search')) }}"
                   placeholder="Cari nama atau kode produk"
                   style="width: 100%;">
            @error('search')
                <p style="color: #dc2626; font-size: 12px; margin: 6px 0 0;">{{ $message }}</p>
            @enderror
        </div>

        <div style="flex: 1; min-width: 180px;">
            <label style="display: block; font-size: 13px; margin-bottom: 6px;">Filter Kategori</label>
            <select name="category_id" style="width: 100%;">
                <option value="">-- Semua Kategori --</option>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" {{ (string) request('category_id') === (string) $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p style="color: #dc2626; font-size: 12px; margin: 6px 0 0;">{{ $message }}</p>
            @enderror
        </div>

        <div style="display: flex; align-items: flex-end; gap: 8px;">
            <button type="submit" class="btn">Terapkan</button>
            <a href="{{ route('customer.catalog.index') }}" class="btn btn-reset">Reset</a>
        </div>
    </form>

    <div class="grid">
        @forelse ($produks as $produk)
            <div class="card">
                <div>
                    <span class="badge">{{ $produk->kategori->nama ?? '-' }}</span>
                    <p style="font-family: monospace; font-size: 12px; color: #64748b; margin-bottom: 6px;">
                        #{{ $loop->iteration }} &bull; Kode: {{ $produk->kode ?? '-' }}
                    </p>
                    <h3>{{ $produk->nama }}</h3>
                    <p>{{ $produk->deskripsi ?? 'Belum ada deskripsi produk.' }}</p>
                </div>

                <div>
                    <div class="harga">Rp {{ number_format($produk->harga ?? 0, 0, ',', '.') }}</div>
                    <a href="{{ route('customer.catalog.show', $produk->id) }}" class="btn">Lihat Detail</a>
                </div>
            </div>
        @empty
            <div class="card" style="grid-column: 1 / -1; text-align: center;">
                <p style="margin: 0;">Data produk tidak ditemukan.</p>
            </div>
        @endforelse
    </div>
@endsection