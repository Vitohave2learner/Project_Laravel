
@extends('layouts.admin')

@section('title', 'Detail Pengguna')
@section('page-heading', 'Detail Pengguna')

@section('content')

<div class="max-w-3xl mx-auto space-y-5">

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-xl font-bold">Informasi Pengguna</h1>

            <a href="{{ route('admin.users.edit', $user->id) }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">
                Edit Pengguna
            </a>
        </div>

        <div class="space-y-5">

            <div>
                <p class="text-sm text-slate-500">Nama Lengkap</p>
                <p class="font-semibold">{{ $user->name }}</p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Username</p>
                <p class="font-semibold">{{ $user->username ?? '-' }}</p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Email</p>
                <p class="font-semibold">{{ $user->email }}</p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Role</p>
                <span class="inline-block mt-1 px-3 py-1 rounded-full text-xs font-semibold
                    {{ $user->role === 'admin'
                        ? 'bg-purple-100 text-purple-700'
                        : 'bg-blue-100 text-blue-700' }}">
                    {{ ucfirst($user->role ?? 'customer') }}
                </span>
            </div>

            <div>
                <p class="text-sm text-slate-500">Bergabung Sejak</p>
                <p class="font-semibold">
                    {{ $user->created_at->format('d F Y') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Jumlah Pesanan</p>
                <p class="font-semibold">{{ $user->orders_count }}</p>
            </div>

        </div>

        <div class="mt-8">
            <a href="{{ route('admin.users.index') }}"
               class="text-blue-600 hover:underline">
                ← Kembali ke daftar pengguna
            </a>
        </div>

    </div>

</div>

@endsection
