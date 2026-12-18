
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul', 'Customer Portal')</title>
    <link rel="stylesheet" href="{{ asset('css/customer.css') }}">
</head>
<body>

    <nav class="navbar">

        <a href="{{ route('customer.dashboard') }}" class="brand">
            Toko Kita
        </a>

        <div class="nav-links">
            <a href="{{ route('customer.dashboard') }}">Dashboard</a>

            <a href="{{ route('customer.catalog.index') }}">Katalog</a>

            <a href="{{ route('customer.cart.index') }}">Keranjang</a>

            <a href="{{ route('customer.orders.index') }}">Pesanan</a>
        </div>

        <div class="nav-logout">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">
                    Logout
                </button>
            </form>
        </div>

    </nav>

    <div class="container">
        <h2>@yield('judul')</h2>
        @yield('isi')
    </div>

</body>
</html>
