@extends('layouts.app')

@section('title', 'Stok Menipis')

@section('content')
<div class="container">

    <h3 class="mb-4">⚠️ Data Stok Menipis</h3>

    @if($products->count() > 0)
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nama Barang</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $item)
                <tr>
                    <td>{{ $item->nama }}</td>
                    <td style="color:red; font-weight:bold;">
                        {{ $item->stok }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-success">
            Semua stok aman 🎉
        </div>
    @endif

</div>
@endsection