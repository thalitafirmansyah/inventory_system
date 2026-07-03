<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f0f4f8;
            font-family: 'Inter', 'Segoe UI', sans-serif;
            padding: 20px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 40px 35px 35px;
            /* Tanpa shadow besar, hanya border tipis */
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header .icon {
            font-size: 44px;
            color: #1A2B4C;
            margin-bottom: 10px;
        }

        .login-header h3 {
            font-size: 24px;
            font-weight: 700;
            color: #1A2B4C;
            letter-spacing: -0.3px;
            margin-bottom: 6px;
        }

        .login-header p {
            color: #64748b;
            font-size: 14px;
        }

        .input-group-custom {
            margin-bottom: 20px;
            position: relative;
        }

        .input-group-custom i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 16px;
        }

        .input-group-custom input {
            width: 100%;
            padding: 12px 14px 12px 44px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            transition: 0.2s;
            background: #f8fafc;
        }

        .input-group-custom input:focus {
            border-color: #1A2B4C;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(26, 43, 76, 0.08);
            outline: none;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: #1A2B4C;
            border: none;
            border-radius: 10px;
            color: #fff;
            font-weight: 600;
            font-size: 15px;
            transition: background 0.2s;
            margin-top: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-login:hover {
            background: #0f1e36;
        }

        .alert-custom {
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .footer-text {
            text-align: center;
            margin-top: 24px;
            font-size: 12px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 20px;
        }

        .footer-text small {
            display: block;
            line-height: 1.6;
        }

        .demo-badge {
            background: #f1f5f9;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 11px;
            color: #1A2B4C;
            margin: 0 4px;
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-header">
            <div class="icon"><i class="fas fa-boxes"></i></div>
            <h3>Inventory System</h3>
            <p>Silakan login untuk melanjutkan</p>
        </div>

        @if(session('error'))
            <div class="alert-custom alert-error">
                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="/login">
            @csrf
            <div class="input-group-custom">
                <i class="fas fa-user"></i>
                <input type="text" name="username" placeholder="Username" required autofocus>
            </div>
            <div class="input-group-custom">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit" class="btn-login">
                <i class="fas fa-arrow-right"></i> SIGN IN
            </button>
        </form>

        <!-- <div class="footer-text">
            <small>
                <span class="demo-badge">Admin: admin / admin123</span>
                <span class="demo-badge">Petugas: petugas / petugas123</span>
            </small>
            <small style="margin-top: 8px;">&copy; 2024 Inventory System</small>
        </div> -->
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>