
<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    // Menampilkan daftar produk untuk customer
    public function index()
    {
        $products = Product::latest()->get();

        return view('customer.products.index', compact('products'));
    }
}
