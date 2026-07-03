{{-- resources/views/welcome.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory System</title>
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
        .landing-card {
            max-width: 600px;
            width: 100%;
            background: #fff;
            border-radius: 32px;
            padding: 50px 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.06);
            text-align: center;
        }
        .landing-card .icon {
            font-size: 60px;
            color: #1A2B4C;
            margin-bottom: 16px;
        }
        .landing-card h1 {
            font-size: 32px;
            font-weight: 700;
            color: #1A2B4C;
            letter-spacing: -0.5px;
            margin-bottom: 10px;
        }
        .landing-card p {
            color: #718096;
            font-size: 16px;
            margin-bottom: 40px;
        }
        .btn-group-custom {
            display: flex;
            gap: 16px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .btn-custom {
            padding: 14px 40px;
            border-radius: 40px;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            transition: all 0.25s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-login {
            background: #1A2B4C;
            color: #fff;
        }
        .btn-login:hover {
            background: #3B7DD8;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(59,125,216,0.3);
        }
        .btn-register {
            background: #EDF2F7;
            color: #1A2B4C;
        }
        .btn-register:hover {
            background: #3B7DD8;
            color: #fff;
            transform: translateY(-2px);
        }
        .footer-landing {
            margin-top: 40px;
            font-size: 12px;
            color: #A0AEC0;
        }
        @media (max-width: 480px) {
            .landing-card { padding: 30px 20px; }
            .btn-custom { padding: 12px 28px; font-size: 14px; }
        }
    </style>
</head>
<body>
    <div class="landing-card">
        <div class="icon"><i class="fas fa-boxes"></i></div>
        <h1>Inventory System</h1>
        <p>Solusi pintar mengelola stok barang dengan mudah dan profesional.</p>

        <div class="btn-group-custom">
            <a href="/login" class="btn-custom btn-login">
                <i class="fas fa-sign-in-alt"></i> Login
            </a>
            <a href="/register" class="btn-custom btn-register">
                <i class="fas fa-user-plus"></i> Register
            </a>
        </div>

        <div class="footer-landing">
            <small>© 2024 Inventory System • All rights reserved</small>
        </div>
    </div>
</body>
</html>