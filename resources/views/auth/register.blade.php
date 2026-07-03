{{-- resources/views/auth/register.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(145deg, #F5F7FA 0%, #E2E8F0 100%);
            font-family: 'Inter', 'Segoe UI', sans-serif;
            padding: 20px;
        }
        .register-card {
            max-width: 420px;
            width: 100%;
            background: #fff;
            border-radius: 32px;
            padding: 40px 35px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.06);
        }
        .register-card .icon {
            font-size: 40px;
            color: #1A2B4C;
            margin-bottom: 12px;
        }
        .register-card h3 {
            font-size: 24px;
            font-weight: 700;
            color: #1A2B4C;
            margin-bottom: 6px;
        }
        .register-card .sub {
            color: #718096;
            font-size: 14px;
            margin-bottom: 28px;
        }
        .input-group-custom {
            margin-bottom: 18px;
            position: relative;
        }
        .input-group-custom i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #A0AEC0;
        }
        .input-group-custom input {
            width: 100%;
            padding: 12px 14px 12px 44px;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            font-size: 14px;
            transition: 0.2s;
            background: #F7FAFC;
        }
        .input-group-custom input:focus {
            border-color: #3B7DD8;
            box-shadow: 0 0 0 3px rgba(59,125,216,0.1);
            background: #fff;
        }
        .btn-register {
            width: 100%;
            padding: 14px;
            background: #1A2B4C;
            border: none;
            border-radius: 12px;
            color: #fff;
            font-weight: 600;
            font-size: 15px;
            transition: 0.25s;
            margin-top: 8px;
        }
        .btn-register:hover {
            background: #3B7DD8;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(59,125,216,0.25);
        }
        .footer-link {
            text-align: center;
            margin-top: 24px;
            font-size: 14px;
            color: #718096;
        }
        .footer-link a {
            color: #3B7DD8;
            text-decoration: none;
            font-weight: 500;
        }
        .footer-link a:hover { text-decoration: underline; }
        .alert-custom {
            border-radius: 12px;
            padding: 10px 14px;
            font-size: 13px;
            margin-bottom: 18px;
        }
        .alert-error { background: #FEEBEE; color: #C62828; }
        .alert-success { background: #E8F5E9; color: #2E7D32; }
    </style>
</head>
<body>
    <div class="register-card">
        <div class="icon"><i class="fas fa-user-plus"></i></div>
        <h3>Daftar Akun</h3>
        <p class="sub">Buat akun untuk mulai menggunakan sistem</p>

        @if(session('success'))
            <div class="alert-custom alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert-custom alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="/register">
            @csrf
            <div class="input-group-custom">
                <i class="fas fa-user"></i>
                <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required>
            </div>
            <div class="input-group-custom">
                <i class="fas fa-user-circle"></i>
                <input type="text" name="username" placeholder="Username" required>
            </div>
            <div class="input-group-custom">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <div class="input-group-custom">
                <i class="fas fa-lock"></i>
                <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required>
            </div>
            <button type="submit" class="btn-register">
                <i class="fas fa-user-plus"></i> Daftar
            </button>
        </form>

        <div class="footer-link">
            Sudah punya akun? <a href="/login">Login</a>
        </div>
    </div>
</body>
</html>