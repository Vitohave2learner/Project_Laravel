
@extends('layouts.admin')

@section('title', 'Kelola Pengguna')
@section('page-heading', 'Kelola Pengguna')

@section('content')

<div class="space-y-6">

    <div class="flex flex-col sm:flex-row justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">Data Pengguna</h1>
            <p class="text-sm text-slate-500 mt-1">
                Kelola akun admin dan customer ReUse Market.
            </p>
        </div>

        <a href="{{ route('admin.users.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg text-sm font-medium">
            + Tambah Pengguna
        </a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">

        <form method="GET" class="flex flex-col md:flex-row gap-3">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari nama, username, atau email..."
                   class="flex-1 border border-slate-300 rounded-lg px-4 py-2">

            <select name="role"
                    class="border border-slate-300 rounded-lg px-4 py-2">
                <option value="">Semua Role</option>
                <option value="admin" @selected(request('role') === 'admin')>
                    Admin
                </option>
                <option value="customer" @selected(request('role') === 'customer')>
                    Customer
                </option>
            </select>

            <button class="bg-blue-600 text-white px-5 py-2 rounded-lg">
                Cari
            </button>

            <a href="{{ route('admin.users.index') }}"
               class="border border-slate-300 px-5 py-2 rounded-lg text-center">
                Reset
            </a>

        </form>

    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-slate-100 text-slate-600">
                    <tr>
                        <th class="px-6 py-4">No</th>
                        <th class="px-6 py-4">Nama</th>
                        <th class="px-6 py-4">Username</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Role</th>
                        <th class="px-6 py-4">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($users as $user)

                    <tr class="hover:bg-slate-50">

                        <td class="px-6 py-4">
                            {{ $users->firstItem() + $loop->index }}
                        </td>

                        <td class="px-6 py-4 font-medium">
                            {{ $user->name }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $user->username ?? '-' }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $user->email }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                {{ $user->role === 'admin'
                                    ? 'bg-purple-100 text-purple-700'
                                    : 'bg-blue-100 text-blue-700' }}">
                                {{ ucfirst($user->role ?? 'customer') }}
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">

                                <a href="{{ route('admin.users.show', $user->id) }}"
                                   class="text-blue-600 hover:underline">
                                    Detail
                                </a>

                                <a href="{{ route('admin.users.edit', $user->id) }}"
                                   class="text-amber-600 hover:underline">
                                    Edit
                                </a>

                                <form action="{{ route('admin.users.destroy', $user->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="text-red-600 hover:underline">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="6" class="text-center py-10 text-slate-500">
                            Belum ada pengguna.
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        <div class="p-5">
            {{ $users->links() }}
        </div>

    </div>

</div>

@endsection
