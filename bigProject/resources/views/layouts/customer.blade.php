<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - ReUse Market</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-green-50 text-gray-800">

    <!-- NAVBAR -->
    <nav class="bg-green-600 text-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-5">
            <span class="text-xl font-bold">ReUse Market</span>

            <div class="flex items-center gap-5 text-sm">
                <a href="{{ route('customer.dashboard') }}" class="hover:underline">Beranda</a>
                <a href="{{ route('customer.cart.index') }}" class="hover:underline">Keranjang</a>
                <a href="{{ route('customer.orders.index') }}" class="hover:underline">Pesanan</a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-red-600 px-4 py-2 text-white hover:bg-red-700">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- CONTENT -->
    <main class="mx-auto max-w-6xl px-6 py-8">

        @if (session('success'))
            <div class="mb-4 rounded-lg bg-green-100 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 rounded-lg bg-red-100 px-4 py-3 text-sm text-red-800">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')

    </main>

</body>
</html>