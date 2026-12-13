
@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('content')

<h1 class="text-2xl font-bold mb-6">Tambah Kategori</h1>

<form action="{{ route('admin.categories.store') }}"
      method="POST"
      class="bg-white p-6 rounded-lg shadow max-w-xl">

    @csrf

    <div class="mb-4">
        <label class="block mb-2 font-medium">Nama Kategori</label>

        <input type="text"
               name="name"
               value="{{ old('name') }}"
               class="w-full border rounded-lg p-3"
               placeholder="Contoh: Elektronik">

        @error('name')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-5">
        <label class="block mb-2 font-medium">Deskripsi</label>

        <textarea name="description"
                  class="w-full border rounded-lg p-3"
                  rows="4"
                  placeholder="Deskripsi kategori">{{ old('description') }}</textarea>

        @error('description')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex gap-3">
        <button type="submit"
                class="bg-blue-600 text-white px-5 py-2 rounded-lg">
            Simpan
        </button>

        <a href="{{ route('admin.categories.index') }}"
           class="bg-slate-200 px-5 py-2 rounded-lg">
            Kembali
        </a>
    </div>
</form>

@endsection
