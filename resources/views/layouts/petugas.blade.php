{{-- resources/views/layouts/petugas.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory System (Petugas) - @yield('title')</title>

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

        .sidebar {
            width: 260px;
            background: #1A2B4C;
            color: #fff;
            padding: 25px 0;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
        }

        .sidebar-brand {
            padding: 0 25px 20px;
            font-size: 22px;
            font-weight: 700;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-brand i {
            margin-right: 10px;
            color: #3B7DD8;
        }

        .sidebar-menu {
            padding: 20px 12px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 10px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            margin-bottom: 5px;
            transition: 0.2s;
        }

        .sidebar-menu a:hover {
            background: rgba(59,125,216,0.2);
            color: #fff;
        }

        .sidebar-menu a.active {
            background: #3B7DD8;
            color: #fff;
        }

        .sidebar-menu i {
            width: 20px;
            text-align: center;
        }

        .main-content {
            margin-left: 260px;
            padding: 30px;
            width: 100%;
        }

        .card {
            border-radius: 16px;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .btn-primary {
            background: #3B7DD8;
            border: none;
        }

        .btn-primary:hover {
            background: #1A2B4C;
        }

        .alert {
            border-radius: 10px;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-boxes"></i> Inventory
        </div>

        <div class="sidebar-menu">

            {{-- DASHBOARD --}}
            <a href="{{ route('petugas.dashboard') }}"
               class="{{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>

            {{-- DATA BARANG (FIX DISINI 🔥) --}}
            <a href="{{ route('petugas.products.index') }}"
               class="{{ request()->routeIs('petugas.products.*') ? 'active' : '' }}">
                <i class="fas fa-box"></i>
                <span>Data Barang</span>
            </a>

           

            {{-- STOK MENIPIS --}}
            <a href="{{ route('petugas.low-stock') }}"
               class="{{ request()->routeIs('petugas.low-stock') ? 'active' : '' }}">
                <i class="fas fa-exclamation-triangle"></i>
                <span>Stok Menipis</span>
            </a>

            {{-- LAPORAN --}}
            <a href="{{ route('petugas.reports.stock') }}"
               class="{{ request()->routeIs('petugas.reports.stock') ? 'active' : '' }}">
                <i class="fas fa-chart-bar"></i>
                <span>Laporan Stok</span>
            </a>

            {{-- TANDA TERIMA --}}
            <a href="{{ route('petugas.receipts.index') }}"
               class="{{ request()->routeIs('petugas.receipts.*') ? 'active' : '' }}">
                <i class="fas fa-receipt"></i>
                <span>Tanda Terima</span>
            </a>

            {{-- LOGOUT --}}
            <div class="mt-3 pt-3 border-top border-light">
                <a href="/logout">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>

        </div>
    </div>

    <div class="main-content">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5>@yield('title')</h5>
            <span class="badge bg-light text-dark">
                {{ session('user')['nama_lengkap'] ?? 'Petugas' }}
            </span>
        </div>

        {{-- ALERT --}}
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>