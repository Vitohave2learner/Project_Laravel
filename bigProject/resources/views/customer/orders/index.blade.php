@extends('layouts.customer')

@section('title', 'Riwayat pesanan')

@php
    $badge = [
        'pending'    => 'bg-amber-100 text-amber-800',
        'processing' => 'bg-blue-100 text-blue-800',
        'shipped'    => 'bg-purple-100 text-purple-800',
        'completed'  => 'bg-green-100 text-green-800',
        'cancelled'  => 'bg-slate-200 text-slate-600',
    ];
@endphp

@section('content')
<h1 class="mb-6 text-2xl font-semibold">Riwayat pesanan</h1>

<form method="GET" class="mb-4 flex flex-wrap gap-2">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nomor pesanan..."
           class="w-full max-w-xs rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
    <select name="status" class="rounded-md border border-slate-300 px-3 py-2 text-sm">
        <option value="">Semua status</option>
        @foreach (\App\Models\Order::STATUSES as $key => $label)
            <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
        @endforeach
    </select>
    <button class="rounded-md bg-slate-800 px-4 py-2 text-sm text-white hover:bg-slate-700">Cari</button>
    @if (request()->hasAny(['q', 'status']))
        <a href="{{ route('customer.orders.index') }}" class="px-3 py-2 text-sm text-slate-500 hover:text-slate-800">Reset</a>
    @endif
</form>

<div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-slate-600">
            <tr>
                <th class="px-4 py-3 font-medium">No. pesanan</th>
                <th class="px-4 py-3 font-medium">Tanggal</th>
                <th class="px-4 py-3 font-medium">Barang</th>
                <th class="px-4 py-3 font-medium">Total</th>
                <th class="px-4 py-3 font-medium">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($orders as $order)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $order->order_number }}</td>
                    <td class="px-4 py-3 whitespace-nowrap">{{ $order->created_at->format('d M Y, H:i') }}</td>
                    <td class="px-4 py-3">{{ $order->items_count }} item</td>
                    <td class="px-4 py-3 whitespace-nowrap">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    <td class="px-4 py-3">
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $badge[$order->status] ?? 'bg-slate-100' }}">
                            {{ $order->status_label }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <a href="{{ route('customer.orders.show', $order) }}" class="text-blue-600 hover:underline">Lihat detail</a>
                        @if ($order->status === 'pending')
                            <form method="POST" action="{{ route('customer.orders.cancel', $order) }}" class="ml-3 inline"
                                  onsubmit="return confirm('Batalkan pesanan {{ $order->order_number }}?')">
                                @csrf @method('PATCH')
                                <button class="text-red-600 hover:underline">Batalkan</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-10 text-center text-slate-500">
                        {{ request()->hasAny(['q', 'status']) ? 'Tidak ada pesanan yang cocok.' : 'Belum ada pesanan.' }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $orders->links() }}</div>
@endsection