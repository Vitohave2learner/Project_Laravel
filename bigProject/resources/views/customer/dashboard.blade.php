
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard - ReUse Market</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-green-50">

    <nav class="bg-green-600 px-8 py-5 text-white">
        <h1 class="text-xl font-bold">ReUse Market</h1>
    </nav>

    <main class="mx-auto max-w-5xl px-6 py-12">

        <h2 class="text-3xl font-bold text-gray-800">
            Selamat Datang, {{ Auth::user()->username }}!
        </h2>

        <p class="mt-2 text-gray-600">
            Selamat berbelanja di ReUse Market.
        </p>

        <div class="mt-8 rounded-xl bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold">Informasi Akun</h3>

            <p class="mt-3">Username: {{ Auth::user()->username }}</p>
            <p>Email: {{ Auth::user()->email }}</p>
            <p>Role: {{ Auth::user()->role }}</p>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="mt-8">
            @csrf

            <button type="submit"
                class="rounded-lg bg-red-600 px-5 py-3 text-white hover:bg-red-700">
                Logout
            </button>
        </form>

    </main>

</body>
</html>
