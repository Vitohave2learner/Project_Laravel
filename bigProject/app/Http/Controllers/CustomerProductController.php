<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

class CustomerProductController extends Controller
{
    public function dashboard()
    {
        $totalProduk = Produk::count();
        $totalKategori = Kategori::count();
        $produkTerbaru = Produk::with('kategori')->latest()->take(5)->get();

        return view('customer.dashboard', compact(
            'totalProduk',
            'totalKategori',
            'produkTerbaru'
        ));
    }

    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
            'category_id' => 'nullable|integer',
        ]);

        $query = Produk::with('kategori');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                ->orWhere('kode', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('kategori_id', $request->category_id);
        }

        $produks = $query->latest()->get();
        $kategoris = Kategori::orderBy('nama')->get();

        return view('customer.catalog.index', compact('produks', 'kategoris'));
    }

    public function show($id)
    {
        $produk = Produk::with('kategori')->findOrFail($id);

        return view('customer.catalog.show', compact('produk'));
    }
}