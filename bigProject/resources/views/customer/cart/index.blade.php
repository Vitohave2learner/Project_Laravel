@extends('layouts.customer')

@section('title', 'Keranjang')

@section('content')
<h1 class="mb-6 text-2xl font-bold">Keranjang Belanja</h1>

<!-- Pencarian -->
<form action="{{ route('customer.cart.index') }}" method="GET" class="mb-4 flex gap-2">
    <input type="text" name="search" value="{{ request('search') }}"
           placeholder="Cari produk di keranjang..."
           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
    <button type="submit" class="rounded-lg bg-green-600 px-4 py-2 text-sm text-white hover:bg-green-700">
        Cari
    </button>
</form>

<!-- Form kosong untuk tombol checkout (checkbox mengarah ke sini) -->
<form id="checkout-form" action="{{ route('customer.checkout') }}" method="GET"></form>

<div class="overflow-x-auto rounded-xl bg-white shadow-sm">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left">
            <tr>
                <th class="px-4 py-3"></th>
                <th class="px-4 py-3">Produk</th>
                <th class="px-4 py-3">Harga</th>
                <th class="px-4 py-3">Jumlah</th>
                <th class="px-4 py-3">Subtotal</th>
                <th class="px-4 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($items as $item)
                <tr class="border-t">
                    <td class="px-4 py-3">
                        <input type="checkbox" name="items[]" value="{{ $item->id }}"
                               form="checkout-form" class="item-check"
                               data-subtotal="{{ $item->quantity * $item->product->price }}">
                    </td>
                    <td class="px-4 py-3">
                        {{ $item->product->name }}
                        <div class="text-xs text-gray-500">Stok: {{ $item->product->stock }}</div>
                    </td>
                    <td class="px-4 py-3">
                        Rp {{ number_format($item->product->price, 0, ',', '.') }}
                    </td>
                    <td class="px-4 py-3">
                        <form action="{{ route('customer.cart.update', $item) }}" method="POST" class="flex gap-2">
                            @csrf
                            @method('PATCH')
                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1"
                                   class="w-16 rounded border border-gray-300 px-2 py-1">
                            <button type="submit" class="rounded bg-green-600 px-2 py-1 text-xs text-white hover:bg-green-700">
                                Ubah
                            </button>
                        </form>
                    </td>
                    <td class="px-4 py-3">
                        Rp {{ number_format($item->quantity * $item->product->price, 0, ',', '.') }}
                    </td>
                    <td class="px-4 py-3">
                        <form action="{{ route('customer.cart.destroy', $item) }}" method="POST"
                              onsubmit="return confirm('Hapus barang ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                        Keranjang masih kosong.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $items->links() }}
</div>

<!-- Bar bawah: pilih semua, total, tombol checkout -->
<div class="mt-6 flex items-center justify-between rounded-xl bg-white px-5 py-4 shadow-sm">
    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" id="check-all">
        Pilih semua
    </label>

    <div class="flex items-center gap-4">
        <p class="text-sm">
            Total:
            <span id="total-text" class="text-lg font-bold">Rp 0</span>
        </p>
        <button type="submit" form="checkout-form"
                class="rounded-lg bg-green-600 px-6 py-2 text-white hover:bg-green-700">
            Checkout
        </button>
    </div>
</div>

<script>
    const checks = document.querySelectorAll('.item-check');
    const checkAll = document.getElementById('check-all');
    const totalText = document.getElementById('total-text');

    // Hitung total dari barang yang dicentang
    function hitungTotal() {
        let total = 0;
        checks.forEach(function (check) {
            if (check.checked) {
                total += parseInt(check.dataset.subtotal);
            }
        });
        totalText.textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    checks.forEach(function (check) {
        check.addEventListener('change', hitungTotal);
    });

    checkAll.addEventListener('change', function () {
        checks.forEach(function (check) {
            check.checked = checkAll.checked;
        });
        hitungTotal();
    });
</script>
@endsection