
@extends('layouts.admin')

@section('content')

<div class="max-w-4xl mx-auto space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Tambah Produk
        </h1>
        <p class="text-sm text-gray-500">
            Masukkan informasi produk yang akan dijual.
        </p>
    </div>

    <div class="bg-white rounded-xl shadow p-6">

        <form action="{{ route('admin.products.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-5">

            @csrf

            <div>
                <label class="block text-sm font-medium mb-2">
                    Nama Produk
                </label>
                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       class="w-full rounded-lg border border-gray-300 px-4 py-2"
                       placeholder="Masukkan nama produk">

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

                    <option value="">Pilih kategori</option>

                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                          class="w-full rounded-lg border border-gray-300 px-4 py-2"
                          placeholder="Deskripsi produk">{{ old('description') }}</textarea>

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
                           value="{{ old('price') }}"
                           min="0"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2"
                           placeholder="Contoh: 50000">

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
                           value="{{ old('stock', 0) }}"
                           min="0"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2"
                           placeholder="Jumlah stok">

                    @error('stock')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div>
                <label class="block text-sm font-medium mb-2">
                    Gambar Produk
                </label>

                <input type="file"
                       name="image"
                       accept="image/jpeg,image/png,image/webp"
                       class="w-full rounded-lg border border-gray-300 p-2">

                <p class="text-xs text-gray-500 mt-2">
                    Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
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
                    Simpan Produk
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
