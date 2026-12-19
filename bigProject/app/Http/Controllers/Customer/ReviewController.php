<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Product;

class ReviewController extends Controller
{
    // Menampilkan seluruh review milik customer
    public function index()
    {
        $reviews = Review::where('user_id', auth()->id())
            ->with('product')
            ->latest()
            ->get();

        return view('customer.reviews.index', compact('reviews'));
    }

    // Menampilkan form tambah review
    public function create(Product $product)
    {
        return view('customer.reviews.create', compact('product'));
    }

    // Menyimpan review baru
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        Review::create([
            'user_id' => auth()->id(),
            'product_id' => $product->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()
            ->route('customer.reviews.index')
            ->with('success', 'Review berhasil ditambahkan!');
    }

    // Menampilkan form edit review
    public function edit(Review $review)
    {
        abort_unless($review->user_id === auth()->id(), 403);

        return view('customer.reviews.edit', compact('review'));
    }

    // Memperbarui review
    public function update(Request $request, Review $review)
    {
        abort_unless($review->user_id === auth()->id(), 403);

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        $review->update([
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()
            ->route('customer.reviews.index')
            ->with('success', 'Review berhasil diperbarui!');
    }

    // Menghapus review
    public function destroy(Review $review)
    {
        abort_unless($review->user_id === auth()->id(), 403);

        $review->delete();

        return redirect()
            ->route('customer.reviews.index')
            ->with('success', 'Review berhasil dihapus!');
    }
}
