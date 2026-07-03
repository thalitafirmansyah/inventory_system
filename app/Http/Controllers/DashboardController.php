<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMutation;

class DashboardController extends Controller
{
    public function adminDashboard()
    {
        $totalProducts = Product::count();
        $totalStok = Product::sum('stok');

        // ❌ HAPUS harga_beli
        // $totalValue = Product::sum(DB::raw('stok * harga_beli'));

        // ✅ GANTI (opsional)
        $totalValue = 0;

        $recentProducts = Product::latest()->take(8)->get();
        $allProducts = Product::orderBy('nama_barang', 'asc')->get();
        
        $activityLogs = StockMutation::with(['product', 'user'])
            ->where('created_at', '>=', now()->subDays(30))
            ->orderBy('created_at', 'desc')
            ->take(20)
            ->get();
        
        $totalStockIn = StockMutation::where('type', 'in')->count();
        $totalStockOut = StockMutation::where('type', 'out')->count();
        $totalPetugasActions = StockMutation::count();

        // ===== TAMBAHAN UNTUK NOTIFIKASI STOK MENIPIS =====
        $lowStockProducts = Product::where('stok', '<=', 5)->get();
        $lowStockCount = $lowStockProducts->count();
        
        return view('admin.dashboard', compact(
            'totalProducts',
            'totalStok',
            'totalValue',
            'recentProducts',
            'allProducts',
            'activityLogs',
            'totalStockIn',
            'totalStockOut',
            'totalPetugasActions',
            'lowStockProducts',  // <-- TAMBAH
            'lowStockCount'      // <-- TAMBAH
        ));
    }
}