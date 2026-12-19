<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class CustomerProductController extends Controller
{
    // Dashboard Customer
    public function dashboard()
    {
        $totalProduk = Product::count();
        $totalKategori = Category::count();

        $produkTerbaru = Product::with('category')
            ->latest()
            ->take(5)
            ->get();

        return view('customer.dashboard', compact(
            'totalProduk',
            'totalKategori',
            'produkTerbaru'
        ));
    }

    // Katalog Produk
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
            'category_id' => 'nullable|integer|exists:categories,id',
        ]);

        $query = Product::with('category');

        // Pencarian produk
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $produks = $query->latest()->get();

        $kategoris = Category::orderBy('name')->get();

        return view('customer.catalog.index', compact(
            'produks',
            'kategoris'
        ));
    }

    // Detail Produk
    public function show($id)
    {
        $produk = Product::with('category')->findOrFail($id);

        return view('customer.catalog.show', compact('produk'));
    }
}
