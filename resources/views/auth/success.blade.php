<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Berhasil - MotoHelp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .success-icon { font-size: 80px; color: #fff; background: #000; width: 150px; height: 150px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center vh-100" style="background-color: #f8f9fa;">
    <div class="text-center p-4" style="max-width: 400px;">
        <div class="success-icon shadow">
            <i class="bi bi-check-lg"></i>
        </div>
        
        <h3 class="fw-bold">Verifikasi Berhasil!</h3>
        <p class="text-muted mb-4">Akun Anda telah aktif. Selamat datang di MotoHelp, solusi servis motor panggilan Anda.</p>
        
        <a href="{{ route('dashboard') }}" class="btn btn-dark w-100 fw-bold py-3 shadow-sm">
            MASUK KE HOME
        </a>
    </div>
</body>
</html>