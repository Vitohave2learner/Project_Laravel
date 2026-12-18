
@extends('layouts.admin')

@section('title', 'Kelola Pesanan')
@section('page-heading', 'Kelola Pesanan')

@section('content')

<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            Data Pesanan
        </h1>
        <p class="text-sm text-slate-500 mt-1">
            Kelola dan pantau seluruh pesanan customer.
        </p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-slate-100 text-slate-600">
                    <tr>
                        <th class="px-6 py-4">No</th>
                        <th class="px-6 py-4">Nomor Pesanan</th>
                        <th class="px-6 py-4">Customer</th>
                        <th class="px-6 py-4">Total</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($orders as $order)

                        <tr class="hover:bg-slate-50">

                            <td class="px-6 py-4">
                                {{ $orders->firstItem() + $loop->index }}
                            </td>

                            <td class="px-6 py-4 font-medium">
                                {{ $order->order_number }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $order->user->username ?? '-' }}
                            </td>

                            <td class="px-6 py-4">
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-4">
                                @php
                                    $colors = [
                                        'pending' => 'bg-yellow-100 text-yellow-700',
                                        'processing' => 'bg-blue-100 text-blue-700',
                                        'shipped' => 'bg-indigo-100 text-indigo-700',
                                        'completed' => 'bg-green-100 text-green-700',
                                        'cancelled' => 'bg-red-100 text-red-700',
                                    ];
                                @endphp

                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $colors[$order->status] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                {{ $order->created_at->format('d/m/Y') }}
                            </td>

                            <td class="px-6 py-4">
                                <a href="{{ route('admin.orders.show', $order->id) }}"
                                   class="text-blue-600 hover:text-blue-800 font-medium">
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-slate-500">
                                Belum ada pesanan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        <div class="p-5">
            {{ $orders->links() }}
        </div>

    </div>

</div>

@endsection
