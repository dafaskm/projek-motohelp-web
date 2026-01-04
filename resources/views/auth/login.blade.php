<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MotoHelp Servis Motor Panggilan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background-color: #f8f9fa; 
            height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            margin: 0;
        }
        .login-card { 
            border-radius: 15px; 
            border: none; 
            width: 100%; 
            max-width: 400px; 
            background: #fff;
        }
        .logo-box { 
            width: 70px; 
            height: 70px; 
            background: #ddd; 
            margin: 0 auto 15px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-weight: bold; 
            font-size: 0.8rem;
            color: #555;
        }
        .btn-login { 
            background-color: #000; 
            color: #fff; 
            border-radius: 8px; 
            padding: 12px; 
            font-weight: bold;
            border: none;
            transition: 0.3s;
        }
        .btn-login:hover { 
            background-color: #333; 
            color: #fff; 
        }
        .form-control:focus {
            border-color: #000;
            box-shadow: none;
        }
    </style>
</head>
<body>

    <div class="card login-card shadow-sm p-4">
        <div class="text-center mb-4">
            <div class="logo-box">LOGO</div>
            <h3 class="fw-bold mb-0">MotoHelp</h3>
            <p class="text-muted small">Servis Motor Panggilan</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success py-2 small text-center border-0">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger py-2 small text-center border-0">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf <div class="mb-3">
                <label class="form-label small fw-bold">Email / No HP</label>
                <input type="email" name="email" class="form-control shadow-sm" placeholder="Masukkan email anda" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold">Password</label>
                <input type="password" name="password" class="form-control shadow-sm" placeholder="********" required>
            </div>

            <div class="text-end mb-3">
                <a href="#" class="text-decoration-none text-muted small">Lupa Password?</a>
            </div>

            <button type="submit" class="btn btn-login w-100 shadow-sm">LOGIN</button>
        </form>

        <div class="text-center mt-4">
            <p class="small text-muted">Belum punya akun? <a href="{{ route('register') }}" class="text-primary fw-bold text-decoration-none">REGISTER</a></p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>