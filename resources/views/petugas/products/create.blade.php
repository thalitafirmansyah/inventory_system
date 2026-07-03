@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Tambah Barang</h2>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Form Tambah Barang</h5>
    </div>

    <div class="card-body">
        {{-- ALERT ERROR --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Oops!</strong> A
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('petugas.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">

                {{-- NAMA BARANG --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Barang *</label>
                    <input 
                        type="text" 
                        name="nama_barang" 
                        class="form-control" 
                        value="{{ old('nama_barang') }}"
                        required>
                </div>

                {{-- SATUAN --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Satuan *</label>
                    <input 
                        type="text" 
                        name="satuan" 
                        class="form-control"
                        value="{{ old('satuan') }}"
                        required>
                </div>

                {{-- STOK --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Stok Awal</label>
                    <input 
                        type="number" 
                        name="stok" 
                        class="form-control" 
                        value="{{ old('stok', 0) }}">
                </div>

                {{-- GAMBAR --}}
                <div class="col-md-12 mb-3">
                    <label class="form-label">Gambar</label>
                    <input 
                        type="file" 
                        name="gambar" 
                        class="form-control">
                    <small class="text-muted">JPG, PNG, Max 2MB</small>
                </div>

            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="{{ route('petugas.products.index') }}" class="btn btn-secondary">
                    Batal
                </a>
            </div>

        </form>
    </div>
</div>
@endsection