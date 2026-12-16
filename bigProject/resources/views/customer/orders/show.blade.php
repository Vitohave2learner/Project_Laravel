@extends('layouts.customer')

@section('title', 'Detail pesanan ' . $order->order_number)

@php
    $methods = ['transfer' => 'Transfer bank', 'ewallet' => 'E-wallet', 'cod' => 'Bayar di tempat (COD)'];
@endphp

@section('content')
<a href="{{ route('customer.orders.index') }}" class="mb-4 inline-block text-sm text-slate-500 hover:text-slate-800">&larr; Kembali ke riwayat pesanan</a>

<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <div>
        <h1 class="text-2xl font-semibold">{{ $order->order_number }}</h1>
        <p class="text-sm text-slate-500">Dibuat {{ $order->created_at->format('d M Y, H:i') }}</p>
    </div>
    <div class="flex items-center gap-3">
        <span class="rounded-full bg-slate-200 px-3 py-1 text-sm font-medium">{{ $order->status_label }}</span>
        @if ($order->status === 'pending')
            <form method="POST" action="{{ route('customer.orders.cancel', $order) }}"
                  onsubmit="return confirm('Batalkan pesanan ini?')">
                @csrf @method('PATCH')
                <button class="rounded-md border border-red-300 px-3 py-1.5 text-sm text-red-600 hover:bg-red-50">Batalkan pesanan</button>
            </form>
        @endif
    </div>
</div>

<div class="grid gap-6 lg:grid-cols-3">
    <section class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm lg:col-span-2">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-slate-600">
                <tr>
                    <th class="px-4 py-3 font-medium">Produk</th>
                    <th class="px-4 py-3 font-medium">Harga</th>
                    <th class="px-4 py-3 font-medium">Jumlah</th>
                    <th class="px-4 py-3 text-right font-medium">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($order->items as $item)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $item->product_name }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ $item->quantity }}</td>