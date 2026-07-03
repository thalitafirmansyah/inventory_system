@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Form Tambah Barang</h5>
    </div>

    <div class="card-body">

        {{-- NOTIF ERROR --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- NOTIF SUCCESS --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Barang *</label>
                    <input type="text" class="form-control" name="nama_barang" value="{{ old('nama_barang') }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Satuan *</label>
                    <select class="form-control" name="satuan" required>
                        <option value="">Pilih Satuan</option>
                        <option value="Pcs">Pcs</option>
                        <option value="Unit">Unit</option>
                        <option value="Pack">Pack</option>
                        <option value="Dus">Dus</option>
                        <option value="Karton">Karton</option>
                        <option value="Kg">Kg</option>
                        <option value="Liter">Liter</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" class="form-control" name="stok" value="0">
                </div>

            
                <div class="col-md-12 mb-3">
                    <label class="form-label">Gambar</label>
                    <input type="file" class="form-control" name="gambar">
                </div>
                    <div class="mb-3">
                        <label>Harga Jual</label>
                        <input type="number" name="harga_jual" class="form-control" required>
                    </div>
                                              
                    <div class="col-md-12">
                    <button type="submit" class="btn btn-primary">
                        Simpan Barang
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>
@endsection