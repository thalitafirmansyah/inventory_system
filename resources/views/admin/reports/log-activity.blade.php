@extends('layouts.app')

@section('title', 'Log Aktivitas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>📜 Log Aktivitas</h2>
</div>

<div class="card">
    <div class="card-header">Semua Aktivitas Stok</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-borderless mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Petugas</th>
                        <th>Barang</th>
                        <th>Kode</th>
                        <th>Aktivitas</th>
                        <th>Jumlah</th>
                        <th>Stok Sebelum</th>
                        <th>Stok Sesudah</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $index => $log)
                    <tr>
                        <td>{{ $logs->firstItem() + $index }}</td>
                        <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $log->user->nama_lengkap ?? '-' }}</td>
                        <td>{{ $log->product->nama_barang ?? '-' }}</td>
                        <td>{{ $log->product->kode_barang ?? '-' }}</td>
                        <td>
                            @if($log->type == 'in')
                                <span class="badge badge-success">Masuk</span>
                            @else
                                <span class="badge badge-danger">Keluar</span>
                            @endif
                        </td>
                        <td>{{ $log->jumlah }}</td>
                        <td>{{ $log->stok_sebelum }}</td>
                        <td>{{ $log->stok_sesudah }}</td>
                        <td>{{ $log->keterangan ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted py-3">Belum ada aktivitas</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($logs->hasPages())
    <div class="card-footer">
        {{ $logs->links() }}
    </div>
    @endif
</div>
@endsection