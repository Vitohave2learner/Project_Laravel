@extends('layouts.customer')

@section('title', 'Riwayat Pesanan')

@section('content')
<h1 class="mb-6 text-2xl font-bold">Riwayat Pesanan</h1>

<!-- Pencarian dan filter -->
<form action="{{ route('customer.orders.index') }}" method="GET" class="mb-4 flex gap-2">
    <input type="text" name="search" value="{{ request('search') }}"
           placeholder="Cari nomor pesanan..."
           class="w-full max-w-xs rounded-lg border border-slate-300 px-3 py-2 text-sm">

    <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <option value="">Semua status</option>
        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
        <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
    </select>

    <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm text-white">
        Cari
    </button>
</form>

<div class="overflow-x-auto rounded-xl bg-white shadow-sm">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left">
            <tr>
                <th class="px-4 py-3">No. Pesanan</th>
                <th class="px-4 py-3">Tanggal</th>
                <th class="px-4 py-3">Barang</th>
                <th class="px-4 py-3">Total</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr class="border-t">
                    <td class="px-4 py-3">{{ $order->order_number }}</td>
                    <td class="px-4 py-3">{{ $order->created_at->format('d-m-Y') }}</td>
                    <td class="px-4 py-3">{{ $order->items_count }} item</td>
                    <td class="px-4 py-3">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    <td class="px-4 py-3">{{ ucfirst($order->status) }}</td>
                    <td class="flex gap-3 px-4 py-3">
                        <a href="{{ route('customer.orders.show', $order) }}" class="text-blue-600 hover:underline">
                            Detail
                        </a>

                        @if ($order->status == 'pending')
                            <form action="{{ route('customer.orders.cancel', $order) }}" method="POST"
                                  onsubmit="return confirm('Batalkan pesanan ini?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-red-600 hover:underline">Batalkan</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-slate-500">
                        Belum ada pesanan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $orders->links() }}
</div>
@endsection