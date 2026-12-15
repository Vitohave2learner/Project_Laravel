<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // READ: daftar keranjang + pencarian
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $items = CartItem::with('product')
            ->where('user_id', $userId)
            ->when($request->q, function ($query, $q) {
                $query->whereHas('product', fn ($p) => $p->where('name', 'like', "%{$q}%"));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Total dihitung dari seluruh isi keranjang (bukan hasil pencarian)
        $allItems = CartItem::with('product')->where('user_id', $userId)->get();
        $total = $allItems->sum(fn ($i) => $i->quantity * $i->product->price);

        return view('customer.cart.index', [
            'items'      => $items,
            'total'      => $total,
            'totalItems' => $allItems->sum('quantity'),
        ]);
    }

    // CREATE: tambah produk ke keranjang
    public function store(Request $request, Product $product)
    {
        $data = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);
        $qty = $data['quantity'] ?? 1;

        $item = CartItem::firstOrNew([
            'user_id'    => $request->user()->id,
            'product_id' => $product->id,
        ]);

        $newQty = ($item->exists ? $item->quantity : 0) + $qty;

        if ($newQty > $product->stock) {
            return back()->with('error', "Stok {$product->name} hanya tersisa {$product->stock}.");
        }

        $item->quantity = $newQty;
        $item->save();

        return back()->with('success', "{$product->name} ditambahkan ke keranjang.");
    }

    // UPDATE: ubah jumlah
    public function update(Request $request, CartItem $cartItem)
    {
        abort_unless($cartItem->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        if ($data['quantity'] > $cartItem->product->stock) {
            return back()->with('error', "Stok {$cartItem->product->name} hanya tersisa {$cartItem->product->stock}.");
        }

        $cartItem->update(['quantity' => $data['quantity']]);

        return back()->with('success', 'Jumlah barang diperbarui.');
    }

    // DELETE: hapus dari keranjang
    public function destroy(Request $request, CartItem $cartItem)
    {
        abort_unless($cartItem->user_id === $request->user()->id, 403);

        $cartItem->delete();

        return back()->with('success', 'Barang dihapus dari keranjang.');
    }
}