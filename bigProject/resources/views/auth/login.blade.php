
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ReUse Market</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f5f7f2] text-gray-800">

    <main class="flex min-h-screen items-center justify-center px-5 py-10">

        <div class="w-full max-w-md">

            <!-- Logo -->
            <div class="mb-8 text-center">
                <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center
                            rounded-2xl bg-green-600 text-3xl text-white">
                    ♻
                </div>

                <h1 class="text-3xl font-bold tracking-tight text-gray-900">
                    ReUse <span class="text-green-600">Market</span>
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    Berikan kesempatan kedua untuk barang berkualitas.
                </p>
            </div>

            <!-- Login Form -->
            <div class="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-gray-100">

                <div class="mb-7">
                    <h2 class="text-2xl font-semibold text-gray-900">
                        Selamat Datang!
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Silakan masuk ke akun ReUse Market kamu.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-600">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.store') }}" method="POST">
                    @csrf

                    <!-- Email -->
                    <div class="mb-5">
                        <label for="email"
                               class="mb-2 block text-sm font-medium text-gray-700">
                            Email
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            required
                            autofocus
                            class="w-full rounded-lg border border-gray-200 px-4 py-3
                                   text-sm outline-none transition
                                   focus:border-green-500 focus:ring-2 focus:ring-green-100"
                        >
                    </div>

                    <!-- Password -->
                    <div class="mb-6">
                        <label for="password"
                               class="mb-2 block text-sm font-medium text-gray-700">
                            Password
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            required
                            class="w-full rounded-lg border border-gray-200 px-4 py-3
                                   text-sm outline-none transition
                                   focus:border-green-500 focus:ring-2 focus:ring-green-100"
                        >
                    </div>

                    <!-- Button -->
                    <button
                        type="submit"
                        class="w-full rounded-lg bg-green-600 py-3 font-semibold
                               text-white transition hover:bg-green-700
                               focus:outline-none focus:ring-2 focus:ring-green-500
                               focus:ring-offset-2"
                    >
                        Masuk
                    </button>
                </form>
                <p class="mt-6 text-center text-sm text-gray-500">
                    Belum punya akun?
                    <a href="{{ route('register') }}"
                    class="font-semibold text-green-600 hover:text-green-700">
                        Daftar sekarang
                    </a>
                </p>

                <p class="mt-7 text-center text-xs text-gray-400">
                    ReUse Market &copy; {{ date('Y') }}
                </p>
            </div>

            <p class="mt-6 text-center text-xs text-gray-400">
                Belanja bijak, gunakan kembali, kurangi limbah.
            </p>

        </div>
    </main>

</body>
</html>
