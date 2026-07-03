<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory System - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: #F5F7FA;
            color: #2D3748;
            display: flex;
            min-height: 100vh;
        }
        /* SIDEBAR */
        .sidebar {
            width: 260px;
            background: #1A2B4C;
            color: #fff;
            padding: 25px 0;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 1000;
            transition: 0.3s;
            overflow-y: auto;
        }
        .sidebar-brand {
            padding: 0 25px 20px;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 1px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .sidebar-brand i { margin-right: 10px; color: #3B7DD8; }
        .sidebar-menu {
            flex: 1;
            padding: 20px 12px;
        }
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 10px;
            color: rgba(255,255,255,0.75);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
            margin-bottom: 4px;
        }
        .sidebar-menu a:hover {
            background: rgba(59, 125, 216, 0.2);
            color: #fff;
        }
        .sidebar-menu a.active {
            background: #3B7DD8;
            color: #fff;
            box-shadow: 0 4px 12px rgba(59,125,216,0.3);
        }
        .sidebar-menu a i { width: 20px; text-align: center; font-size: 16px; }
        .sidebar-menu .logout {
            margin-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.08);
            padding-top: 15px;
        }
        .sidebar-menu .logout a { color: rgba(255,255,255,0.6); }
        .sidebar-menu .logout a:hover { color: #fff; background: rgba(231, 76, 60, 0.15); }

        /* CONTENT */
        .main-content {
            margin-left: 260px;
            flex: 1;
            padding: 30px;
            background: #F5F7FA;
            min-height: 100vh;
        }

        /* CARD */
        .card {
            border: none;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
            transition: 0.2s;
        }
        .card-header {
            background: transparent;
            border-bottom: 1px solid #EDF2F7;
            font-weight: 600;
            padding: 18px 24px;
            color: #1A2B4C;
        }
        .card-body { padding: 20px 24px; }

        /* BUTTON */
        .btn-primary {
            background: #3B7DD8;
            border: none;
            border-radius: 10px;
            padding: 8px 20px;
            font-weight: 500;
        }
        .btn-primary:hover {
            background: #1A2B4C;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(59,125,216,0.25);
        }

        .btn-secondary {
            background: #EDF2F7;
            border: none;
            color: #2D3748;
            border-radius: 10px;
        }
        .btn-secondary:hover { background: #E2E8F0; }

        /* TABLE */
        .table thead th {
            background: #F7FAFC;
            color: #1A2B4C;
            font-weight: 600;
            border-bottom: 2px solid #EDF2F7;
            padding: 12px 16px;
        }
        .table tbody td { padding: 12px 16px; vertical-align: middle; }
        .table tbody tr:hover { background: #F7FAFC; }

        /* BADGE */
        .badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 500;
        }
        .badge-success { background: #E8F5E9; color: #2E7D32; }
        .badge-danger { background: #FEEBEE; color: #C62828; }
        .badge-warning { background: #FFF3E0; color: #E65100; }
        .badge-primary { background: #E3F0FF; color: #1A2B4C; }

        /* FORM */
        .form-control {
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            padding: 10px 14px;
        }
        .form-control:focus {
            border-color: #3B7DD8;
            box-shadow: 0 0 0 3px rgba(59,125,216,0.1);
        }

        /* ALERT */
        .alert {
            border: none;
            border-radius: 12px;
            padding: 14px 20px;
        }
        .alert-success { background: #E8F5E9; color: #2E7D32; }
        .alert-danger { background: #FEEBEE; color: #C62828; }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar { width: 70px; padding: 15px 0; }
            .sidebar-brand { font-size: 0; padding: 0 10px 15px; }
            .sidebar-brand i { font-size: 22px; margin-right: 0; }
            .sidebar-menu a { padding: 10px; justify-content: center; font-size: 0; }
            .sidebar-menu a i { font-size: 20px; margin: 0; }
            .sidebar-menu a span { display: none; }
            .main-content { margin-left: 70px; padding: 15px; }
        }
    </style>
</head>
<body>
    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-boxes"></i> Inventory
        </div>
        <div class="sidebar-menu">
            <a href="/admin/dashboard" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i> <span>Dashboard</span>
            </a>
            <a href="/admin/products" class="{{ request()->is('admin/products*') ? 'active' : '' }}">
                <i class="fas fa-box"></i> <span>Barang</span>
            </a>
            <a href="/admin/reports/top-stock" class="{{ request()->is('admin/reports/top-stock') ? 'active' : '' }}">
                <i class="fas fa-trophy"></i> <span>Top Stok</span>
            </a>
            <a href="/admin/reports/low-stock" class="{{ request()->is('admin/reports/low-stock') ? 'active' : '' }}">
                <i class="fas fa-exclamation-triangle"></i> <span>Stok Menipis</span>
            </a>
            <a href="/admin/reports/log-activity" class="{{ request()->is('admin/log-activity') ? 'active' : '' }}">
                <i class="fas fa-history"></i> <span>Log Aktivitas</span>
            </a>
            <div class="logout">
                <a href="/logout"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <!-- Top bar sederhana (opsional) -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="mb-0" style="color:#1A2B4C;">@yield('title')</h5>
            <div class="d-flex align-items-center gap-3">
                <span class="badge bg-light text-secondary">{{ session('user')['nama_lengkap'] ?? 'Admin' }}</span>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>

    {{-- ===== NOTIFIKASI STOK MENIPIS (TOAST) ===== --}}
    @if(isset($lowStockCount) && $lowStockCount > 0)
        <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999;">
            <div class="toast show" role="alert" style="background: #fff; border-left: 5px solid #dc3545; border-radius: 12px; box-shadow: 0 8px 30px rgba(0,0,0,0.12); max-width: 380px;">
                <div class="toast-header" style="background: #dc3545; color: white; border-radius: 12px 12px 0 0;">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong class="me-auto">⚠️ Stok Menipis</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body" style="padding: 16px;">
                    <p class="mb-2 fw-semibold" style="color: #1A2B4C;">
                        Ada <span class="text-danger">{{ $lowStockCount }}</span> barang dengan stok ≤ 5:
                    </p>
                    <ul class="list-unstyled mb-2" style="max-height: 150px; overflow-y: auto;">
                        @foreach($lowStockProducts as $product)
                            <li class="d-flex justify-content-between align-items-center py-1 border-bottom">
                                <span>{{ $product->nama_barang }}</span>
                                <span class="badge bg-danger">{{ $product->stok }} {{ $product->satuan }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-2 text-end">
                        <a href="{{ route('admin.reports.low-stock') }}" class="btn btn-sm btn-danger">
                            Lihat Semua →
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                setTimeout(function() {
                    var toast = document.querySelector('.toast');
                    if (toast) {
                        var bsToast = bootstrap.Toast.getInstance(toast);
                        if (bsToast) bsToast.hide();
                    }
                }, 8000);
            });
        </script>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>