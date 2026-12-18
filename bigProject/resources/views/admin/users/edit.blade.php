
@extends('layouts.admin')

@section('title', 'Edit Pengguna')
@section('page-heading', 'Edit Pengguna')

@section('content')

<div class="max-w-3xl mx-auto bg-white rounded-xl shadow-sm border border-slate-200 p-6">

    <h1 class="text-xl font-bold mb-2">Edit Pengguna</h1>
    <p class="text-sm text-slate-500 mb-6">
        Perbarui informasi akun pengguna.
    </p>

    <form action="{{ route('admin.users.update', $user->id) }}"
          method="POST" class="space-y-5">

        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium mb-2">Nama Lengkap</label>
            <input type="text" name="name"
                   value="{{ old('name', $user->name) }}"
                   class="w-full border rounded-lg px-4 py-3" required>
            @error('name')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Username</label>
            <input type="text" name="username"
                   value="{{ old('username', $user->username) }}"
                   class="w-full border rounded-lg px-4 py-3" required>
            @error('username')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Email</label>
            <input type="email" name="email"
                   value="{{ old('email', $user->email) }}"
                   class="w-full border rounded-lg px-4 py-3" required>
            @error('email')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Password Baru</label>
            <input type="password" name="password"
                   placeholder="Kosongkan jika tidak diubah"
                   class="w-full border rounded-lg px-4 py-3">
            @error('password')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation"
                   class="w-full border rounded-lg px-4 py-3">
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Role</label>
            <select name="role" class="w-full border rounded-lg px-4 py-3" required>
                <option value="customer" @selected($user->role === 'customer')>
                    Customer
                </option>
                <option value="admin" @selected($user->role === 'admin')>
                    Admin
                </option>
            </select>
            @error('role')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-3 pt-3">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.users.index') }}"
               class="border px-5 py-3 rounded-lg">
                Batal
            </a>
        </div>

    </form>

</div>

@endsection
