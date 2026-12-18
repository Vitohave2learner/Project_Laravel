@extends('layouts.admin')

@section('content')

<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Data Produk
            </h1>
            <p class="text-sm text-gray-500">
                Kelola produk yang tersedia di ReUse Market.
            </p>
        </div>

        <a href="{{ route('admin.products.create') }}"
           class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
            + Tambah Produk
        </a>
    </div>

    @if (session('success'))
        <div class="rounded-lg bg-green-100 p-4 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto rounded-xl bg-white shadow">

        <table class="w-full text-left text-sm">

            <thead class="bg-gray-100 text-gray-600">
                <tr>
                    <th class="px-6 py-4">No</th>
                    <th class="px-6 py-4">Gambar</th>
                    <th class="px-6 py-4">Nama Produk</th>
                    <th class="px-6 py-4">Kategori</th>
                    <th class="px-6 py-4">Harga</th>
                    <th class="px-6 py-4">Stok</th>
                    <th class="px-6 py-4">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">

                @forelse ($products as $product)

                    <tr class="hover:bg-gray-50">

                        <td class="px-6 py-4">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-6 py-4">
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     alt="{{ $product->name }}"
                                     class="h-14 w-14 rounded-lg object-cover">
                            @else
                                <div class="h-14 w-14 rounded-lg bg-gray-100 flex items-center justify-center text-xs text-gray-400">
                                    No Image
                                </div>
                            @endif
                        </td>

                        <td class="px-6 py-4 font-medium text-gray-800">
                            {{ $product->name }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $product->category->name ?? '-' }}
                        </td>

                        <td class="px-6 py-4">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $product->stock }}
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">

                                <a href="{{ route('admin.products.edit', $product->id) }}"
                                   class="text-blue-600 hover:text-blue-800">
                                    Edit
                                </a>

                                <form action="{{ route('admin.products.destroy', $product->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="text-red-600 hover:text-red-800">
                                        Hapus
                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7"
                            class="px-6 py-8 text-center text-gray-500">
                            Belum ada produk.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
