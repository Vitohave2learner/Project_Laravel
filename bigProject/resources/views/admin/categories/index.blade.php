@extends('layouts.admin')

@section('title', 'Data Kategori')
@section('page-heading', 'Manajemen Kategori')

@section('content')

<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            Data Kategori
        </h1>
        <p class="text-slate-500">
            Kelola kategori produk ReUse Market.
        </p>
    </div>

    <a href="{{ route('admin.categories.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg">
        + Tambah Kategori
    </a>
</div>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="w-full text-left">
        <thead class="bg-slate-200">
            <tr>
                <th class="p-4">No</th>
                <th class="p-4">Nama Kategori</th>
                <th class="p-4">Deskripsi</th>
                <th class="p-4">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($categories as $category)
                <tr class="border-t">
                    <td class="p-4">
                        {{ $categories->firstItem() + $loop->index }}
                    </td>

                    <td class="p-4 font-medium">
                        {{ $category->name }}
                    </td>

                    <td class="p-4">
                        {{ $category->description ?? '-' }}
                    </td>

                    <td class="p-4">
                        <div class="flex gap-3">
                            <a href="{{ route('admin.categories.edit', $category) }}"
                               class="text-blue-600">
                                Edit
                            </a>

                            <form action="{{ route('admin.categories.destroy', $category) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="text-red-600">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="p-6 text-center text-slate-500">
                        Belum ada kategori.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-5">
    {{ $categories->links() }}
</div>

@endsection
