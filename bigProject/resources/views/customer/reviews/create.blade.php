
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Review Produk</title>
</head>
<body>

    <h2>Berikan Review Produk</h2>

    <h3>{{ $product->nama ?? $product->name }}</h3>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('customer.reviews.store', $product->id) }}"
          method="POST">

        @csrf

        <label>Rating Produk:</label>
        <select name="rating" required>
            <option value="">Pilih Rating</option>
            <option value="1">1 Bintang</option>
            <option value="2">2 Bintang</option>
            <option value="3">3 Bintang</option>
            <option value="4">4 Bintang</option>
            <option value="5">5 Bintang</option>
        </select>

        <br><br>

        <label>Review:</label>
        <br>
        <textarea name="comment" rows="5" required>{{ old('comment') }}</textarea>

        <br><br>

        <button type="submit">Kirim Review</button>

    </form>

    <br>

    <a href="{{ route('customer.dashboard') }}">Kembali</a>

</body>
</html>
