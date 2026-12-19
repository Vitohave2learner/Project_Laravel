
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Review Saya</title>
</head>
<body>

    <h2>Daftar Review Saya</h2>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @forelse ($reviews as $review)

        <div style="border: 1px solid #ccc; padding: 15px; margin-bottom: 15px;">

            <h3>{{ $review->product->nama ?? $review->product->name ?? 'Produk' }}</h3>

            <p>
                Rating:
                {{ $review->rating }} / 5 Bintang
            </p>

            <p>
                Review:
                {{ $review->comment }}
            </p>

            <a href="{{ route('customer.reviews.edit', $review->id) }}">
                Edit Review
            </a>

            <form action="{{ route('customer.reviews.destroy', $review->id) }}"
                  method="POST"
                  style="display: inline;">

                @csrf
                @method('DELETE')

                <button type="submit"
                    onclick="return confirm('Yakin ingin menghapus review ini?')">
                    Hapus
                </button>

            </form>

        </div>

    @empty

        <p>Belum ada review yang dibuat.</p>

    @endforelse

    <br>

    <a href="{{ route('customer.dashboard') }}">
        Kembali ke Dashboard
    </a>

</body>
</html>
