@extends('layouts.customer')

@section('title', 'Detail Pesanan')

@section('content')
<a href="{{ route('customer.orders.index') }}" class="text-sm text-slate-500 hover:underline">
    &larr; Kembali
</a>

<h1 class="mb-1 mt-3 text-2xl font-bold">{{ $order->order_number }}</h1>
<p class="mb-6 text-sm text-slate-500">
    {{ $order->created_at->format('d-m-Y H:i') }} - Status: {{ ucfirst($order->status) }}
</p>

<div class="grid gap-6 lg:grid-cols-3">

    <!-- Daftar barang -->
    <div class="overflow-x-auto rounded-xl bg-white shadow-sm lg:col-span-2">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left">
                <tr>
                    <th class="px-4 py-3">Produk</th>
                    <th class="px-4 py-3">Harga</th>
                    <th class="px-4 py-3">Jumlah</th>
                    <th class="px-4 py-3">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr class="border-t">
                        <td class="px-4 py-3">{{ $item->product_name }}</td>
                        <td class="px-4 py-3">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ $item->quantity }}</td>
                        <td class="px-4 py-3">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                <tr class="border-t bg-slate-50 font-bold">
                    <td colspan="3" class="px-4 py-3 text-right">Total</td>
                    <td class="px-4 py-3">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Info pengiriman -->
    <div class="space-y-3 rounded-xl bg-white p-5 text-sm shadow-sm">
        <div>
            <p class="font-bold">Penerima</p>
            <p>{{ $order->shipping_name }}</p>
            <p>{{ $order->shipping_phone }}</p>
        </div>

        <div>
            <p class="font-bold">Alamat</p>
            <p>{{ $order->shipping_address }}</p>
        </div>

        <div>
            <p class="font-bold">Pembayaran</p>
            <p>{{ strtoupper($order->payment_method) }}</p>
        </div>

        @if ($order->notes)
            <div>
                <p class="font-bold">Catatan</p>
                <p>{{ $order->notes }}</p>
            </div>
        @endif

        @if ($order->status == 'pending')
            <form action="{{ route('customer.orders.cancel', $order) }}" method="POST"
                  onsubmit="return confirm('Batalkan pesanan ini?')">
                @csrf
                @method('PATCH')
                <button type="submit" class="w-full rounded-lg bg-red-600 px-4 py-2 text-white hover:bg-red-700">
                    Batalkan Pesanan
                </button>
            </form>
        @endif
    </div>

</div>
@endsection