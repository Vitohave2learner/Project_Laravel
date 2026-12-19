
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Review</title>
</head>
<body>

    <h2>Edit Review Produk</h2>

    <h3>
        {{ $review->product->nama ?? $review->product->name ?? 'Produk' }}
    </h3>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('customer.reviews.update', $review->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <label>Rating Produk:</label>

        <select name="rating" required>
            <option value="1" {{ old('rating', $review->rating) == 1 ? 'selected' : '' }}>1 Bintang</option>
            <option value="2" {{ old('rating', $review->rating) == 2 ? 'selected' : '' }}>2 Bintang</option>
            <option value="3" {{ old('rating', $review->rating) == 3 ? 'selected' : '' }}>3 Bintang</option>
            <option value="4" {{ old('rating', $review->rating) == 4 ? 'selected' : '' }}>4 Bintang</option>
            <option value="5" {{ old('rating', $review->rating) == 5 ? 'selected' : '' }}>5 Bintang</option>
        </select>

        <br><br>

        <label>Isi Review:</label>
        <br>

        <textarea name="comment" rows="5" required>{{ old('comment', $review->comment) }}</textarea>

        <br><br>

        <button type="submit">Simpan Perubahan</button>

    </form>

    <br>

    <a href="{{ route('customer.reviews.index') }}">
        Kembali
    </a>

</body>
</html>
