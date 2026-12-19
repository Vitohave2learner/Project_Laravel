<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // Menampilkan isi keranjang + pencarian
    public function index(Request $request)
    {
        $query = CartItem::with('product')->where('user_id', Auth::id());

        if ($request->search) {
            $query->whereHas('product', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        $items = $query->latest()->paginate(10)->withQueryString();

        return view('customer.cart.index', compact('items'));
    }

    // Menambahkan produk ke keranjang
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'nullable|integer|min:1',
        ]);

        $quantity = $request->quantity ?? 1;

        // Cek apakah produk sudah ada di keranjang
        $item = CartItem::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        $newQuantity = $item ? $item->quantity + $quantity : $quantity;

        if ($newQuantity > $product->stock) {
            return back()->with('error', 'Stok ' . $product->name . ' tidak mencukupi.');
        }

        if ($item) {
            $item->update(['quantity' => $newQuantity]);
        } else {
            CartItem::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $quantity,
            ]);
        }

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    // Mengubah jumlah barang
    public function update(Request $request, CartItem $cartItem)
    {
        if ($cartItem->user_id != Auth::id()) {
            abort(403);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        if ($request->quantity > $cartItem->product->stock) {
            return back()->with('error', 'Stok ' . $cartItem->product->name . ' tidak mencukupi.');
        }

        $cartItem->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Jumlah barang berhasil diubah.');
    }

    // Menghapus barang dari keranjang
    public function destroy(CartItem $cartItem)
    {
        if ($cartItem->user_id != Auth::id()) {
            abort(403);
        }

        $cartItem->delete();

        return back()->with('success', 'Barang berhasil dihapus dari keranjang.');
    }
}