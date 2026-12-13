
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - ReUse Market Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100">

    <nav class="bg-blue-700 text-white px-8 py-4 flex justify-between">
        <div class="font-bold text-xl">ReUse Market Admin</div>

        <div class="flex items-center gap-5">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.categories.index') }}">Kategori</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto p-8">
        @yield('content')
    </main>

</body>
</html>
