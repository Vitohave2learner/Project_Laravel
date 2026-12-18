
@extends('layouts.app')

@section('judul', 'Detail Produk')

@section('isi')
    <div style="margin-bottom: 20px; display: flex; gap: 10px;">
        <a href="{{ route('customer.dashboard') }}" class="btn btn-reset">Dashboard</a>
        <a href="{{ route('customer.catalog.index') }}" class="btn btn-reset">Kembali ke Katalog</a>
    </div>

    <div class="card" style="max-width: 640px;">
        <div>
            <span class="badge">{{ $produk->category?->name ?? '-' }}</span>

            <h3 style="font-size: 20px; margin-bottom: 6px;">
                {{ $produk->name }}
            </h3>

            <div class="harga" style="font-size: 18px; color: #2563eb; margin-bottom: 16px;">
                Rp {{ number_format($produk->price, 0, ',', '.') }}
            </div>

            <p style="margin-bottom: 16px;">
                <strong>Stok:</strong> {{ $produk->stock }}
            </p>

            <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 14px 0;">

            <p style="margin-bottom: 6px;">
                <strong>Deskripsi</strong>
            </p>

            <p style="margin-bottom: 0; color: #475569; line-height: 1.6;">
                {{ $produk->description ?? '-' }}
            </p>
        </div>
    </div>
@endsection
