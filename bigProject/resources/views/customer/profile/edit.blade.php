
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Customer</title>
</head>
<body>

    <h2>Profil Customer</h2>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('customer.profile.update') }}"
          method="POST">

        @csrf
        @method('PUT')

        <label>Nama Lengkap:</label>
        <br>

        <input type="text"
               name="name"
               value="{{ old('name', $user->name) }}"
               required>

        <br><br>

        <label>Email:</label>
        <br>

        <input type="email"
               name="email"
               value="{{ old('email', $user->email) }}"
               required>

        <br><br>

        <h3>Ubah Password</h3>

        <p>Kosongkan jika tidak ingin mengubah password.</p>

        <label>Password Baru:</label>
        <br>

        <input type="password" name="password">

        <br><br>

        <label>Konfirmasi Password:</label>
        <br>

        <input type="password" name="password_confirmation">

        <br><br>

        <button type="submit">
            Simpan Perubahan
        </button>

    </form>

    <br>

    <a href="{{ route('customer.dashboard') }}">
        Kembali ke Dashboard
    </a>

</body>
</html>
