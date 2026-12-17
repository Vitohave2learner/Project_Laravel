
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

                <p class="text-xs uppercase text-slate-500 font-semibold px-3 mb-3">
                    Menu Utama
                </p>

                <a href="{{ route('admin.dashboard') }}"
                   class="block px-4 py-3 rounded-lg
                   {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                    Dashboard
                </a>

                <p class="text-xs uppercase text-slate-500 font-semibold px-3 pt-5 mb-3">
                    Manajemen
                </p>

                <a href="{{ route('admin.categories.index') }}"
                   class="block px-4 py-3 rounded-lg
                   {{ request()->routeIs('admin.categories.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                    Kategori
                </a>

                <!-- Menu yang belum dibuat -->
                <div class="px-4 py-3 text-slate-500 flex justify-between">
                    <span>Produk</span>
                    <a href="{{ route('admin.products.index') }}"
                    class="block px-4 py-3 rounded-lg
                    {{ request()->routeIs('admin.products.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                        Produk
                    </a>
                </div>

                <div class="px-4 py-3 text-slate-500 flex justify-between">
                    <span>Pengguna</span>
                    <span class="text-xs">Segera</span>
                </div>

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
                        class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg">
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
                @yield('content')
            </main>

        </div>

    </div>

</body>
</html>
