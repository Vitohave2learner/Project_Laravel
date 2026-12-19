
@extends('layouts.admin')

@section('title', 'Detail Pesanan')
@section('page-heading', 'Detail Pesanan')

@section('content')

<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Detail Pesanan
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                {{ $order->order_number }}
            </p>
        </div>

        <a href="{{ route('admin.orders.index') }}"
           class="text-blue-600 hover:text-blue-800 font-medium">
            ← Kembali ke daftar pesanan
        </a>

    </div>

    <!-- INFORMASI CUSTOMER -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">

        <h2 class="font-bold text-lg mb-4">
            Informasi Customer
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">

            <div>
                <p class="text-slate-500">Nama Customer</p>
                <p class="font-medium mt-1">
                    {{ $order->shipping_name }}
                </p>
            </div>

            <div>
                <p class="text-slate-500">Nomor Telepon</p>
                <p class="font-medium mt-1">
                    {{ $order->shipping_phone }}
                </p>
            </div>

            <div class="md:col-span-2">
                <p class="text-slate-500">Alamat Pengiriman</p>
                <p class="font-medium mt-1">
                    {{ $order->shipping_address }}
                </p>
            </div>

            <div>
                <p class="text-slate-500">Metode Pembayaran</p>
                <p class="font-medium mt-1">
                    {{ $order->payment_method }}
                </p>
            </div>

            <div>
                <p class="text-slate-500">Tanggal Pesanan</p>
                <p class="font-medium mt-1">
                    {{ $order->created_at->format('d/m/Y H:i') }}
                </p>
            </div>

            <div class="md:col-span-2">
                <p class="text-slate-500">Catatan</p>
                <p class="font-medium mt-1">
                    {{ $order->notes ?: '-' }}
                </p>
            </div>

        </div>

    </div>

    <!-- DAFTAR PRODUK -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">

        <div class="p-6">
            <h2 class="font-bold text-lg">
                Produk yang Dipesan
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-slate-100 text-slate-600">
                    <tr>
                        <th class="px-6 py-4">Nama Produk</th>
                        <th class="px-6 py-4">Harga</th>
                        <th class="px-6 py-4">Jumlah</th>
                        <th class="px-6 py-4">Subtotal</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @foreach ($order->items as $item)
                        <tr>
                            <td class="px-6 py-4 font-medium">
                                {{ $item->product_name }}
                            </td>

                            <td class="px-6 py-4">
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $item->quantity }}
                            </td>

                            <td class="px-6 py-4">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach

                </tbody>

            </table>
        </div>

        <div class="p-6 border-t border-slate-100 text-right">
            <p class="text-slate-500 text-sm">Total Pembayaran</p>

            <p class="text-xl font-bold text-blue-700 mt-1">
                Rp {{ number_format($order->total, 0, ',', '.') }}
            </p>
        </div>

    </div>

    <!-- UPDATE STATUS -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">

        <h2 class="font-bold text-lg mb-4">
            Perbarui Status Pesanan
        </h2>

        <form action="{{ route('admin.orders.update', $order->id) }}"
              method="POST">

            @csrf
            @method('PATCH')

            <label class="block text-sm font-medium text-slate-700 mb-2">
                Status Pesanan
            </label>

            <select name="status"
                    class="w-full md:w-1/2 border border-slate-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">

                <option value="pending" @selected($order->status === 'pending')>
                    Menunggu Pembayaran
                </option>

                <option value="processing" @selected($order->status === 'processing')>
                    Diproses
                </option>

                <option value="shipped" @selected($order->status === 'shipped')>
                    Dikirim
                </option>

                <option value="completed" @selected($order->status === 'completed')>
                    Selesai
                </option>

                <option value="cancelled" @selected($order->status === 'cancelled')>
                    Dibatalkan
                </option>

            </select>

            @error('status')
                <p class="text-red-600 text-sm mt-2">
                    {{ $message }}
                </p>
            @enderror

            <div class="mt-5">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg transition">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>

</div>

@endsection
