
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Dashboard') - ReUse Market</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 text-slate-800">

<div class="min-h-screen flex flex-col md:flex-row">

    <!-- SIDEBAR -->
    <aside class="w-full md:w-64 bg-slate-900 text-white flex flex-col">

        <!-- LOGO -->
        <div class="px-6 py-6 border-b border-slate-700">
            <h1 class="text-2xl font-bold text-blue-400">
                ReUse Market
            </h1>
            <p class="text-xs text-slate-400 mt-1">
                Administration Panel
            </p>
        </div>

        <!-- NAVIGATION -->
        <nav class="flex-1 px-4 py-6 space-y-2">

            <!-- DASHBOARD -->
            <a href="{{ route('admin.dashboard') }}"
               class="block px-4 py-3 rounded-lg transition
               {{ request()->routeIs('admin.dashboard')
                    ? 'bg-blue-600 text-white'
                    : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                Dashboard
            </a>

            <!-- KATEGORI -->
            <a href="{{ route('admin.categories.index') }}"
               class="block px-4 py-3 rounded-lg transition
               {{ request()->routeIs('admin.categories.*')
                    ? 'bg-blue-600 text-white'
                    : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                Kategori
            </a>

            <!-- PRODUK -->
            <a href="{{ route('admin.products.index') }}"
               class="block px-4 py-3 rounded-lg transition
               {{ request()->routeIs('admin.products.*')
                    ? 'bg-blue-600 text-white'
                    : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                Produk
            </a>

            <!-- PENGGUNA -->
            <a href="{{ route('admin.users.index') }}"
            class="block px-4 py-3 rounded-lg transition
            {{ request()->routeIs('admin.users.*')
                    ? 'bg-blue-600 text-white'
                    : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                Pengguna
            </a>

            <!-- PESANAN -->
            <a href="{{ route('admin.orders.index') }}"
               class="block px-4 py-3 rounded-lg transition
               {{ request()->routeIs('admin.orders.*')
                    ? 'bg-blue-600 text-white'
                    : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                Pesanan
            </a>

        </nav>

        <!-- ADMIN INFO & LOGOUT -->
        <div class="p-4 border-t border-slate-700">

            <div class="mb-4">
                <p class="font-semibold">
                    {{ auth()->user()->username }}
                </p>

                <p class="text-xs text-slate-400">
                    Administrator
                </p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                    class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg transition">
                    Logout
                </button>
            </form>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <div class="flex-1 min-w-0">

        <!-- HEADER -->
        <header class="bg-white shadow-sm px-6 py-5 flex justify-between items-center">

            <div>
                <h2 class="font-semibold text-lg">
                    @yield('page-heading', 'Dashboard')
                </h2>

                <p class="text-sm text-slate-500">
                    ReUse Market Administration
                </p>
            </div>

            <div class="hidden sm:block text-sm text-slate-600">
                {{ auth()->user()->email }}
            </div>

        </header>

        <!-- PAGE CONTENT -->
        <main class="p-6 md:p-8">

            @if(session('success'))
                <div class="mb-5 rounded-lg bg-green-100 border border-green-200 px-4 py-3 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 rounded-lg bg-red-100 border border-red-200 px-4 py-3 text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </main>

    </div>

</div>

</body>
</html>
