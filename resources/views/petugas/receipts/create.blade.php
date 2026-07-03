```blade
{{-- resources/views/petugas/receipts/create.blade.php --}}
@extends('layouts.petugas')

@section('title', 'Buat Tanda Terima')

@section('content')
<div class="container-fluid px-4">

    <!-- JUDUL TENGAH -->
    <div class="text-center mb-4">
        <h3 class="fw-bold">Buat Tanda Terima Barang</h3>
        <hr style="width: 200px; margin: auto;">
    </div>

    <!-- FORM FULL -->
    <div class="card shadow-sm border-0">
        <div class="card-body">

            <form action="{{ route('petugas.receipts.store') }}" method="POST">
                @csrf

                <div class="row g-4">

                    <!-- BARIS 1 -->
                    <div class="col-md-4">
                        <label class="form-label">Pilih Barang *</label>
                        <select name="product_id" id="productSelect" class="form-control" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" data-stok="{{ $product->stok }}">
                                    {{ $product->kode_barang }} - {{ $product->nama_barang }}
                                </option>
                            @endforeach
                        </select>

                        <!-- INFO STOK -->
                        <small id="stokInfo" class="text-success"></small>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Tipe *</label>
                        <select name="type" id="typeSelect" class="form-control" required>
                            <option value="in">Barang Masuk</option>
                            <option value="out">Barang Keluar</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Jumlah *</label>
                        <input type="number" name="jumlah" id="jumlahInput" class="form-control" min="1" required>
                        <small id="warningStok" class="text-danger"></small>
                    </div>

                    <!-- BARIS 2 -->
                    <div class="col-md-4">
                        <label class="form-label">Tanggal *</label>
                        <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Tujuan</label>
                        <input type="text" name="tujuan" class="form-control" placeholder="Contoh: Gudang Jakarta">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Nama Penerima</label>
                        <input type="text" name="penerima" class="form-control">
                    </div>

                    <!-- FULL WIDTH -->
                    <div class="col-12">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3"></textarea>
                    </div>

                </div>

                <!-- BUTTON -->
                <div class="mt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('petugas.receipts.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<!-- 🔥 SCRIPT AUTO STOK -->
<script>
    const productSelect = document.getElementById('productSelect');
    const stokInfo = document.getElementById('stokInfo');
    const jumlahInput = document.getElementById('jumlahInput');
    const warningStok = document.getElementById('warningStok');
    const typeSelect = document.getElementById('typeSelect');

    let stokSekarang = 0;

    productSelect.addEventListener('change', function () {
        const selected = this.options[this.selectedIndex];
        stokSekarang = selected.getAttribute('data-stok');

        if (stokSekarang) {
            stokInfo.innerText = "Stok tersedia: " + stokSekarang;
        } else {
            stokInfo.innerText = "";
        }

        // reset input jumlah
        jumlahInput.value = "";
        warningStok.innerText = "";

        // set max kalau barang keluar
        if (typeSelect.value === 'out') {
            jumlahInput.max = stokSekarang;
        } else {
            jumlahInput.removeAttribute('max');
        }
    });

    // kalau ganti tipe
    typeSelect.addEventListener('change', function () {
        if (this.value === 'out') {
            jumlahInput.max = stokSekarang;
        } else {
            jumlahInput.removeAttribute('max');
            warningStok.innerText = "";
        }
    });

    // validasi jumlah
    jumlahInput.addEventListener('input', function () {
        if (typeSelect.value === 'out' && parseInt(this.value) > parseInt(stokSekarang)) {
            warningStok.innerText = "⚠️ Jumlah melebihi stok!";
        } else {
            warningStok.innerText = "";
        }
    });
</script>

@endsection
```
