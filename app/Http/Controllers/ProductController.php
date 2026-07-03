<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        // 🔍 FILTER SEARCH
        $products = Product::when($search, function ($query, $search) {
                $query->where('nama_barang', 'like', '%' . $search . '%')
                      ->orWhere('satuan', 'like', '%' . $search . '%');
            })
            ->latest()
            ->paginate(10);

        // 📊 STATISTIK (tetap semua data, tidak ke-filter)
        $totalProducts = Product::count();
        $totalStok = Product::sum('stok');
        $totalValue = Product::sum(DB::raw('stok * harga_jual'));

        if (request()->is('petugas/*')) {
            return view('petugas.products.index', compact(
                'products',
                'totalProducts',
                'totalStok',
                'totalValue'
            ));
        }

        return view('admin.products.index', compact(
            'products',
            'totalProducts',
            'totalStok',
            'totalValue'
        ));
    }

    public function create()
    {
        return request()->is('petugas/*')
            ? view('petugas.products.create')
            : view('admin.products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'satuan' => 'required|string|max:50',
            'stok' => 'required|integer|min:0',
            'harga_jual' => 'nullable|numeric|min:0',
            'gambar' => 'nullable|image|max:2048'
        ]);

        $gambarName = null;

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $gambarName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $file->move(public_path('uploads/products'), $gambarName);
        }

        Product::create([
            'nama_barang' => $request->nama_barang,
            'stok' => $request->stok,
            'satuan' => $request->satuan,
            'harga_jual' => $request->harga_jual ?? 0,
            'gambar' => $gambarName,
        ]);

        return redirect(request()->is('petugas/*') ? '/petugas/products' : '/admin/products')
            ->with('success', 'Barang berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);

        return request()->is('petugas/*')
            ? view('petugas.products.edit', compact('product'))
            : view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'satuan' => 'required|string|max:50',
            'stok' => 'required|integer|min:0',
            'harga_jual' => 'nullable|numeric|min:0',
            'gambar' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('gambar')) {
            if ($product->gambar && file_exists(public_path('uploads/products/' . $product->gambar))) {
                unlink(public_path('uploads/products/' . $product->gambar));
            }

            $file = $request->file('gambar');
            $gambarName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $file->move(public_path('uploads/products'), $gambarName);

            $product->gambar = $gambarName;
        }

        $product->update([
            'nama_barang' => $request->nama_barang,
            'stok' => $request->stok,
            'satuan' => $request->satuan,
            'harga_jual' => $request->harga_jual ?? 0,
        ]);

        return redirect(request()->is('petugas/*') ? '/petugas/products' : '/admin/products')
            ->with('success', 'Barang berhasil diupdate!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->gambar && file_exists(public_path('uploads/products/' . $product->gambar))) {
            unlink(public_path('uploads/products/' . $product->gambar));
        }

        $product->delete();

        return redirect(request()->is('petugas/*') ? '/petugas/products' : '/admin/products')
            ->with('success', 'Barang berhasil dihapus!');
    }

    public function stokMenipis()
            {
                $products = \App\Models\Product::where('stok', '<=', 5)->get();

                return view('products.stok-menipis', compact('products'));
            }
}