<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    // READ: riwayat pesanan + pencarian + filter status
    public function index(Request $request)
    {
        $orders = Order::withCount('items')
            ->where('user_id', $request->user()->id)
            ->when($request->q, fn ($query, $q) => $query->where('order_number', 'like', "%{$q}%"))
            ->when($request->status, fn ($query, $s) => $query->where('status', $s))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('customer.orders.index', compact('orders'));
    }

    // READ: detail pesanan
    public function show(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $order->load('items');

        return view('customer.orders.show', compact('order'));
    }

    // CREATE: checkout -> membuat pesanan dari isi keranjang
    public function store(Request $request)
    {
        $data = $request->validate([
            'shipping_name'    => ['required', 'string', 'max:100'],
            'shipping_phone'   => ['required', 'string', 'max:20'],
            'shipping_address' => ['required', 'string', 'max:500'],
            'payment_method'   => ['required', 'in:transfer,cod,ewallet'],
            'notes'            => ['nullable', 'string', 'max:500'],
        ]);

        $user = $request->user();

        $order = DB::transaction(function () use ($user, $data) {
            $cartItems = CartItem::where('user_id', $user->id)->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjang masih kosong.',
                ]);
            }

            // Kunci baris produk agar stok aman saat ada checkout bersamaan
            $products = Product::whereIn('id', $cartItems->pluck('product_id'))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $total = 0;
            foreach ($cartItems as $item) {
                $product = $products[$item->product_id];
                if ($item->quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok {$product->name} tidak mencukupi (tersisa {$product->stock}).",
                    ]);
                }
                $total += $item->quantity * $product->price;
            }

            $order = Order::create([
                'user_id'          => $user->id,
                'order_number'     => Order::generateNumber(),
                'total'            => $total,
                'status'           => 'pending',
                'payment_method'   => $data['payment_method'],
                'shipping_name'    => $data['shipping_name'],
                'shipping_phone'   => $data['shipping_phone'],
                'shipping_address' => $data['shipping_address'],
                'notes'            => $data['notes'] ?? null,
            ]);

            foreach ($cartItems as $item) {
                $product = $products[$item->product_id];

                $order->items()->create([
                    'product_id'   => $product->id,
                    'product_name' => $product->name,
                    'price'        => $product->price,
                    'quantity'     => $item->quantity,
                    'subtotal'     => $item->quantity * $product->price,
                ]);

                $product->decrement('stock', $item->quantity);
            }

            CartItem::where('user_id', $user->id)->delete();

            return $order;
        });

        return redirect()
            ->route('customer.orders.show', $order)
            ->with('success', "Pesanan {$order->order_number} berhasil dibuat.");
    }

    // UPDATE: batalkan pesanan (hanya saat masih pending), stok dikembalikan
    public function cancel(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        if ($order->status !== 'pending') {
            return back()->with('error', 'Hanya pesanan berstatus menunggu pembayaran yang dapat dibatalkan.');
        }

        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                if ($item->product_id) {
                    Product::where('id', $item->product_id)->increment('stock', $item->quantity);
                }
            }
            $order->update(['status' => 'cancelled']);
        });

        return back()->with('success', 'Pesanan dibatalkan.');
    }
}