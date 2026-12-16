<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Customer') - ReUse Market</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 text-slate-800">

    <!-- NAVBAR -->
    <nav class="bg-slate-900 text-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-6 py-4">
            <span class="text-xl font-bold text-blue-400">ReUse Market</span>

            <div class="flex flex-wrap items-center gap-2 text-sm">
                @if (Route::has('customer.dashboard'))
                    <a href="{{ route('customer.dashboard') }}"
                       class="rounded-lg px-3 py-2 {{ request()->routeIs('customer.dashboard') ? 'bg-blue-600' : 'text-slate-300 hover:bg-slate-800' }}">Beranda</a>
                @endif
                @if (Route::has('customer.catalog.index'))
                    <a href="{{ route('customer.catalog.index') }}"
                       class="rounded-lg px-3 py-2 {{ request()->routeIs('customer.catalog.*') ? 'bg-blue-600' : 'text-slate-300 hover:bg-slate-800' }}">Katalog</a>
                @endif
                <a href="{{ route('customer.cart.index') }}"
                   class="rounded-lg px-3 py-2 {{ request()->routeIs('customer.cart.*') ? 'bg-blue-600' : 'text-slate-300 hover:bg-slate-800' }}">Keranjang</a>
                <a href="{{ route('customer.orders.index') }}"
                   class="rounded-lg px-3 py-2 {{ request()->routeIs('customer.orders.*') ? 'bg-blue-600' : 'text-slate-300 hover:bg-slate-800' }}">Pesanan</a>

                <span class="hidden px-2 text-slate-400 sm:inline">{{ auth()->user()->username }}</span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="rounded-lg bg-red-600 px-3 py-2 text-white hover:bg-red-700">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- CONTENT -->
    <main class="mx-auto max-w-6xl px-6 py-8">
        @if (session('success'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
        @endif
        @if ($errors->has('cart'))
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ $errors->first('cart') }}</div>
        @endif

        @yield('content')
    </main>

</body>
</html>