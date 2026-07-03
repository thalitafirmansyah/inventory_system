@extends('layouts.petugas')

@section('title', 'Dashboard Petugas')

@section('content')

<div class="row g-4">

    {{-- TOTAL BARANG --}}
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body d-flex align-items-center">
                <div class="me-3 p-3 rounded" style="background:#E3F0FF;">
                    <i class="fas fa-box" style="color:#1A2B4C; font-size:24px;"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Total Barang</h6>
                    <h3 class="mb-0 text-dark">{{ $totalProducts ?? 0 }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- TOTAL STOK --}}
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body d-flex align-items-center">
                <div class="me-3 p-3 rounded" style="background:#E3F0FF;">
                    <i class="fas fa-cubes" style="color:#1A2B4C; font-size:24px;"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Total Stok</h6>
                    <h3 class="mb-0 text-dark">
                        {{ number_format($totalStok ?? 0) }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    {{-- STOK MENIPIS --}}
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body d-flex align-items-center">
                <div class="me-3 p-3 rounded" style="background:#FFE3E3;">
                    <i class="fas fa-exclamation-triangle" style="color:#DC3545; font-size:24px;"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Stok Menipis</h6>
                    <h3 class="mb-0 text-danger">
                        {{ $lowStockCount ?? 0 }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- TABEL STOK MENIPIS --}}
@if(isset($lowStockProducts) && $lowStockProducts->count() > 0)
<div class="card mt-4 shadow-sm border-0">

    <div class="card-header bg-warning text-dark fw-bold">
        ⚠️ Peringatan Stok Menipis
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama Barang</th>
                        <th>Kode</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lowStockProducts as $product)
                    <tr>
                        <td>{{ $product->nama_barang }}</td>
                        <td>{{ $product->kode_barang }}</td>
                        <td class="text-danger fw-bold">
                            {{ $product->stok }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endif

@endsection