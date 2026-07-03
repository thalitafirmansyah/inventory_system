@extends('layouts.app')

@section('content')

<div class="container">
    <h3>Laporan Barang Masuk & Keluar</h3>

    <form method="GET">
        <div style="display:flex; gap:10px; margin-bottom:15px;">
            
            <input type="date" name="start_date" value="{{ request('start_date') }}">
            <input type="date" name="end_date" value="{{ request('end_date') }}">

            <select name="type">
                <option value="">Semua Tipe</option>
                <option value="in" {{ request('type') == 'in' ? 'selected' : '' }}>Masuk</option>
                <option value="out" {{ request('type') == 'out' ? 'selected' : '' }}>Keluar</option>
            </select>

            <select name="product_id">
                <option value="">Semua Barang</option>
                @foreach($products as $p)
                    <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>
                        {{ $p->nama_barang }}
                    </option>
                @endforeach
            </select>

            <button type="submit">Filter</button>
        </div>
    </form>

    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <tr>
            <th>Tanggal</th>
            <th>Barang</th>
            <th>Tipe</th>
            <th>Jumlah</th>
            <th>User</th>
        </tr>

        @foreach($stockMutations as $s)
        <tr>
            <td>{{ $s->created_at }}</td>
            <td>{{ $s->product->nama_barang ?? '-' }}</td>
            <td>{{ $s->type }}</td>
            <td>{{ $s->jumlah }}</td>
            <td>{{ $s->user->username ?? '-' }}</td>
        </tr>
        @endforeach
    </table>

    <br>
    {{ $stockMutations->links() }}

</div>
@endsection