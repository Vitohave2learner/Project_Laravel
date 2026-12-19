
@extends('layouts.admin')

@section('content')

<div class="max-w-4xl mx-auto space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Edit Produk
        </h1>
        <p class="text-sm text-gray-500">
            Perbarui informasi produk.
        </p>
    </div>

    <div class="bg-white rounded-xl shadow p-6">

        <form action="{{ route('admin.products.update', $product->id) }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-5">

            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium mb-2">
                    Nama Produk
                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name', $product->name) }}"
                       class="w-full rounded-lg border border-gray-300 px-4 py-2">

                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">
                    Kategori
                </label>

                <select name="category_id"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2">

                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach

                </select>

                @error('category_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">
                    Deskripsi Produk
                </label>

                <textarea name="description"
                          rows="4"
                          class="w-full rounded-lg border border-gray-300 px-4 py-2">{{ old('description', $product->description) }}</textarea>

                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Harga (Rp)
                    </label>

                    <input type="number"
                           name="price"
                           min="0"
                           value="{{ old('price', $product->price) }}"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2">

                    @error('price')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">
                        Stok
                    </label>

                    <input type="number"
                           name="stock"
                           min="0"
                           value="{{ old('stock', $product->stock) }}"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2">

                    @error('stock')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div>
                <label class="block text-sm font-medium mb-2">
                    Gambar Produk
                </label>

                @if ($product->image)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $product->image) }}"
                             alt="{{ $product->name }}"
                             class="h-32 w-32 rounded-lg object-cover">
                        <p class="text-xs text-gray-500 mt-1">
                            Gambar saat ini
                        </p>
                    </div>
                @endif

                <input type="file"
                       name="image"
                       accept="image/jpeg,image/png,image/webp"
                       class="w-full rounded-lg border border-gray-300 p-2">

                <p class="text-xs text-gray-500 mt-2">
                    Kosongkan jika tidak ingin mengganti gambar.
                    Maksimal 2 MB.
                </p>

                @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3 pt-4">

                <a href="{{ route('admin.products.index') }}"
                   class="rounded-lg border border-gray-300 px-5 py-2 text-gray-600 hover:bg-gray-100">
                    Batal
                </a>

                <button type="submit"
                        class="rounded-lg bg-blue-600 px-5 py-2 text-white hover:bg-blue-700">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
