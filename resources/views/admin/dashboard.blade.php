{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <div class="me-3" style="background:#E3F0FF; padding:12px; border-radius:12px;">
                    <i class="fas fa-box" style="color:#1A2B4C; font-size:24px;"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Total Barang</h6>
                    <h3 class="mb-0" style="color:#1A2B4C;">{{ $totalProducts ?? 0 }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <div class="me-3" style="background:#E3F0FF; padding:12px; border-radius:12px;">
                    <i class="fas fa-cubes" style="color:#1A2B4C; font-size:24px;"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Total Stok</h6>
                    <h3 class="mb-0" style="color:#1A2B4C;">
                        {{ number_format($totalStok ?? 0) }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <div class="me-3" style="background:#E3F0FF; padding:12px; border-radius:12px;">
                    <i class="fas fa-coins" style="color:#1A2B4C; font-size:24px;"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Total Nilai</h6>
                    <h3 class="mb-0" style="color:#1A2B4C;">
                        Rp {{ number_format($totalValue ?? 0, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Barang Terbaru --}}
<div class="card mt-4">
    <div class="card-header">Barang Terbaru</div>
    <div class="card-body p-0">
        <table class="table table-borderless mb-0">
            <thead>
                <tr>
                    <th>Nama</th>
                    {{-- ❌ HAPUS KODE BARANG --}}
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
                @forelse(($recentProducts ?? []) as $product)
                <tr>
                    <td>{{ $product->nama_barang }}</td>
                    {{-- ❌ HAPUS INI --}}
                    <td>{{ $product->stok }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" class="text-center text-muted py-3">
                        Belum ada data
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection