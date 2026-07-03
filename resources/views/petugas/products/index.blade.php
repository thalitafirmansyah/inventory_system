@extends('layouts.petugas')

@section('title', 'Data Barang')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Barang</h2>
    <a href="{{ route('petugas.products.create') }}" class="btn btn-primary">
        + Tambah Barang
    </a>
</div>



<div class="card shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Barang</th>
                        <th>Satuan</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $index => $product)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                @if($product->gambar)
                                    <img src="{{ asset('uploads/products/' . $product->gambar) }}" width="60">
                                @else
                                    -
                                @endif
                            </td>

                            <td>{{ $product->nama_barang }}</td>
                            <td>{{ $product->satuan ?? '-' }}</td>
                            <td>{{ $product->stok }}</td>

                              <td>
                                <!-- Tombol Barang Masuk -->
                                <a href="{{ route('petugas.receipts.create') }}?product_id={{ $product->id }}&type=in" 
                                class="btn btn-success">
                                    Masuk
                                </a>

                                <!-- Tombol Barang Keluar -->
                                <a href="{{ route('petugas.receipts.create') }}?product_id={{ $product->id }}&type=out" 
                                class="btn btn-primary">
                                    Keluar
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada data</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>
</div>

@endsection