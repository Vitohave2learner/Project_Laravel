<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Riwayat pesanan + pencarian
    public function index(Request $request)
    {
        $query = Order::withCount('items')->where('user_id', Auth::id());

        if ($request->search) {
            $query->where('order_number', 'like', '%' . $request->search . '%');
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate(10)->withQueryString();

        return view('customer.orders.index', compact('orders'));
    }

    // Halaman checkout (barang yang dipilih dari keranjang)
    public function checkout(Request $request)
    {
        if (!$request->items) {
            return redirect()->route('customer.cart.index')
                ->with('error', 'Pilih minimal satu barang untuk checkout.');
        }

        $cartItems = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->whereIn('id', $request->items)
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('customer.cart.index')
                ->with('error', 'Barang yang dipilih tidak ditemukan.');
        }

        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item->quantity * $item->product->price;
        }

        return view('customer.orders.checkout', compact('cartItems', 'total'));
    }

    // Detail pesanan
    public function show(Order $order)
    {
        if ($order->user_id != Auth::id()) {
            abort(403);
        }

        $order->load('items');

        return view('customer.orders.show', compact('order'));
    }

    // Membuat pesanan dari barang yang dipilih
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'shipping_name' => 'required|string|max:100',
            'shipping_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'payment_method' => 'required|in:transfer,ewallet,cod',
            'notes' => 'nullable|string',
        ]);

        $cartItems = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->whereIn('id', $request->items)
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('customer.cart.index')
                ->with('error', 'Barang yang dipilih tidak ditemukan.');
        }

        // Cek stok dan hitung total
        $total = 0;
        foreach ($cartItems as $item) {
            if ($item->quantity > $item->product->stock) {
                return back()->with('error', 'Stok ' . $item->product->name . ' tidak mencukupi.');
            }
            $total += $item->quantity * $item->product->price;
        }

        // Simpan pesanan
        $order = Order::create([
            'user_id' => Auth::id(),
            'order_number' => 'INV-' . time() . Auth::id(),
            'total' => $total,
            'status' => 'pending',
            'payment_method' => $request->payment_method,
            'shipping_name' => $request->shipping_name,
            'shipping_phone' => $request->shipping_phone,
            'shipping_address' => $request->shipping_address,
            'notes' => $request->notes,
        ]);

        // Simpan detail pesanan, kurangi stok, lalu hapus dari keranjang
        foreach ($cartItems as $item) {
            $order->items()->create([
                'product_id' => $item->product_id,
                'product_name' => $item->product->name,
                'price' => $item->product->price,
                'quantity' => $item->quantity,
                'subtotal' => $item->quantity * $item->product->price,
            ]);

            $item->product->decrement('stock', $item->quantity);
            $item->delete();
        }

        return redirect()->route('customer.orders.show', $order)
            ->with('success', 'Pesanan berhasil dibuat.');
    }

    // Membatalkan pesanan (hanya yang masih pending)
    public function cancel(Order $order)
    {
        if ($order->user_id != Auth::id()) {
            abort(403);
        }

        if ($order->status != 'pending') {
            return back()->with('error', 'Pesanan ini tidak dapat dibatalkan.');
        }

        // Kembalikan stok produk
        foreach ($order->items as $item) {
            Product::where('id', $item->product_id)->increment('stock', $item->quantity);
        }

        $order->update(['status' => 'cancelled']);

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }
}