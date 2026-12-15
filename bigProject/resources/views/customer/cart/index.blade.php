@extends('layouts.customer')

@section('title', 'Keranjang')

@section('content')
<h1 class="mb-6 text-2xl font-semibold">Keranjang belanja</h1>

<div class="grid gap-6 lg:grid-cols-3">
    {{-- ===== Tabel keranjang ===== --}}
    <section class="lg:col-span-2">
        <form method="GET" class="mb-4 flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama produk di keranjang..."
                   class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            <button class="rounded-md bg-slate-800 px-4 py-2 text-sm text-white hover:bg-slate-700">Cari</button>
            @if (request('q'))
                <a href="{{ route('customer.cart.index') }}" class="px-3 py-2 text-sm text-slate-500 hover:text-slate-800">Reset</a>
            @endif
        </form>

        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-600">
                    <tr>
                        <th class="px-4 py-3 font-medium">Produk</th>
                        <th class="px-4 py-3 font-medium">Harga</th>
                        <th class="px-4 py-3 font-medium">Jumlah</th>
                        <th class="px-4 py-3 text-right font-medium">Subtotal</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $item)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-medium">{{ $item->product->name }}</div>
                                <div class="text-xs text-slate-500">Stok: {{ $item->product->stock }}</div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">Rp {{ number_format($item->product->price, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('customer.cart.update', $item) }}" class="flex items-center gap-2">
                                    @csrf @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}"
                                           class="w-20 rounded-md border border-slate-300 px-2 py-1 text-sm">
                                    <button class="rounded-md border border-slate-300 px-2 py-1 text-xs hover:bg-slate-100">Simpan</button>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap font-medium">
                                Rp {{ number_format($item->quantity * $item->product->price, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('customer.cart.destroy', $item) }}"
                                      onsubmit="return confirm('Hapus {{ addslashes($item->product->name) }} dari keranjang?')">
                                    @csrf @method('DELETE')
                                    <button class="text-xs text-red-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-slate-500">
                                {{ request('q') ? 'Tidak ada produk yang cocok dengan pencarian.' : 'Keranjang masih kosong. Pilih produk dari katalog untuk mulai belanja.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $items->links() }}</div>
    </section>

    {{-- ===== Ringkasan & checkout ===== --}}
    <aside>
        <form method="POST" action="{{ route('customer.orders.store') }}"
              class="space-y-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            @csrf
            <h2 class="text-lg font-semibold">Checkout</h2>

            <div class="flex justify-between text-sm">
                <span class="text-slate-600">{{ $totalItems }} barang</span>
                <span class="text-base font-semibold">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>

            <hr class="border-slate-200">

            <div>
                <label class="mb-1 block text-sm font-medium" for="shipping_name">Nama penerima</label>
                <input id="shipping_name" name="shipping_name" type="text" required
                       value="{{ old('shipping_name', auth()->user()->username) }}"
                       class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                @error('shipping_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium" for="shipping_phone">No. telepon</label>
                <input id="shipping_phone" name="shipping_phone" type="text" required value="{{ old('shipping_phone') }}"
                       class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                @error('shipping_phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium" for="shipping_address">Alamat pengiriman</label>
                <textarea id="shipping_address" name="shipping_address" rows="3" required
                          class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">{{ old('shipping_address') }}</textarea>
                @error('shipping_address') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium" for="payment_method">Metode pembayaran</label>
                <select id="payment_method" name="payment_method" required
                        class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                    <option value="transfer" @selected(old('payment_method') === 'transfer')>Transfer bank</option>
                    <option value="ewallet" @selected(old('payment_method') === 'ewallet')>E-wallet</option>
                    <option value="cod" @selected(old('payment_method') === 'cod')>Bayar di tempat (COD)</option>
                </select>
                @error('payment_method') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium" for="notes">Catatan (opsional)</label>
                <textarea id="notes" name="notes" rows="2"
                          class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">{{ old('notes') }}</textarea>
            </div>

            <button type="submit" @disabled($totalItems === 0)
                    class="w-full rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-slate-300">
                Buat pesanan
            </button>
        </form>
    </aside>
</div>
@endsection