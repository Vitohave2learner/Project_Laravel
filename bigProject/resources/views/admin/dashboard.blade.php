
@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-heading', 'Dashboard')

@section('content')

    <!-- WELCOME -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-800">
            Selamat Datang, {{ auth()->user()->username }}!
        </h1>

        <p class="text-slate-500 mt-2">
            Selamat datang di halaman pengelolaan ReUse Market.
            Kelola produk dan aktivitas toko melalui dashboard ini.
        </p>
    </div>

    <!-- QUICK ACCESS -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">

        <h2 class="text-lg font-bold mb-2">
            Akses Cepat
        </h2>

        <p class="text-sm text-slate-500 mb-6">
            Pilih menu untuk mengelola bagian toko.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <!-- CATEGORY -->
            <a href="{{ route('admin.categories.index') }}"
               class="border border-slate-200 rounded-lg p-5 hover:border-blue-500 hover:bg-blue-50 transition">

                <h3 class="font-semibold text-blue-700">
                    Kelola Kategori
                </h3>

                <p class="text-sm text-slate-500 mt-2">
                    Tambah, lihat, edit, dan hapus kategori produk.
                </p>

                <p class="text-sm text-blue-600 mt-4">
                    Buka halaman kategori →
                </p>
            </a>

            <!-- PRODUCTS -->
            <a href="{{ route('admin.products.index') }}"
               class="border border-slate-200 rounded-lg p-5 hover:border-blue-500 hover:bg-blue-50 transition">

                <h3 class="font-semibold text-blue-700">
                    Kelola Produk
                </h3>

                <p class="text-sm text-slate-500 mt-2">
                    Mengelola informasi, harga, stok, dan gambar produk.
                </p>

                <p class="text-sm text-blue-600 mt-4">
                    Buka halaman produk →
                </p>
            </a>

            <!-- ORDERS -->
            <a href="{{ route('admin.orders.index') }}"
               class="border border-slate-200 rounded-lg p-5 hover:border-blue-500 hover:bg-blue-50 transition">

                <h3 class="font-semibold text-blue-700">
                    Kelola Pesanan
                </h3>

                <p class="text-sm text-slate-500 mt-2">
                    Memeriksa pesanan dan memperbarui status pesanan customer.
                </p>

                <p class="text-sm text-blue-600 mt-4">
                    Buka halaman pesanan →
                </p>
            </a>

            <!-- USERS -->
            <a href="{{ route('admin.users.index') }}"
            class="block border border-slate-200 rounded-lg p-5 hover:border-blue-400 hover:bg-blue-50 transition">

                <h3 class="font-semibold text-slate-700">
                    Kelola Pengguna
                </h3>

                <p class="text-sm text-slate-500 mt-2">
                    Melihat dan mengelola akun customer.
                </p>

                <span class="inline-block mt-4 text-sm text-blue-600 font-medium">
                    Lihat Pengguna →
                </span>

            </a>

        </div>

    </div>

@endsection
