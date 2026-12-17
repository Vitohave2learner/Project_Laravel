@extends('layouts.customer')

@section('title', 'Checkout')

@section('content')
<a href="{{ route('customer.cart.index') }}" class="text-sm text-gray-500 hover:underline">
    &larr; Kembali ke keranjang
</a>

<h1 class="mb-6 mt-3 text-2xl font-bold">Checkout</h1>

<div class="grid gap-6 lg:grid-cols-3">

    <!-- Ringkasan barang -->
    <div class="overflow-x-auto rounded-xl bg-white shadow-sm lg:col-span-2">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left">
                <tr>
                    <th class="px-4 py-3">Produk</th>
                    <th class="px-4 py-3">Harga</th>
                    <th class="px-4 py-3">Jumlah</th>
                    <th class="px-4 py-3">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($cartItems as $item)
                    <tr class="border-t">
                        <td class="px-4 py-3">{{ $item->product->name }}</td>
                        <td class="px-4 py-3">Rp {{ number_format($item->product->price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ $item->quantity }}</td>
                        <td class="px-4 py-3">
                            Rp {{ number_format($item->quantity * $item->product->price, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
                <tr class="border-t bg-gray-50 font-bold">
                    <td colspan="3" class="px-4 py-3 text-right">Total</td>
                    <td class="px-4 py-3">Rp {{ number_format($total, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Form pengiriman -->
    <div>
        <form action="{{ route('customer.orders.store') }}" method="POST"
              class="space-y-3 rounded-xl bg-white p-5 shadow-sm">
            @csrf

            <h2 class="text-lg font-bold">Data Pengiriman</h2>

            @foreach ($cartItems as $item)
                <input type="hidden" name="items[]" value="{{ $item->id }}">
            @endforeach

            <div>
                <label class="text-sm">Nama penerima</label>
                <input type="text" name="shipping_name" value="{{ old('shipping_name') }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                @error('shipping_name')
                    <p class="text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-sm">No. telepon</label>
                <input type="text" name="shipping_phone" value="{{ old('shipping_phone') }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                @error('shipping_phone')
                    <p class="text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-sm">Alamat pengiriman</label>
                <textarea name="shipping_address" rows="3"
                          class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">{{ old('shipping_address') }}</textarea>
                @error('shipping_address')
                    <p class="text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-sm">Metode pembayaran</label>
                <select name="payment_method" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                    <option value="transfer">Transfer bank</option>
                    <option value="ewallet">E-wallet</option>
                    <option value="cod">Bayar di tempat (COD)</option>
                </select>
            </div>

            <div>
                <label class="text-sm">Catatan (opsional)</label>
                <textarea name="notes" rows="2"
                          class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">{{ old('notes') }}</textarea>
            </div>

            <button type="submit" class="w-full rounded-lg bg-green-600 px-4 py-2 text-white hover:bg-green-700">
                Buat Pesanan
            </button>
        </form>
    </div>

</div>
@endsection