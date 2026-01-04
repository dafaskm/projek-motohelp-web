<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP - MotoHelp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .otp-input { width: 50px; height: 50px; text-align: center; font-size: 1.5rem; font-weight: bold; border-radius: 8px; border: 1px solid #ddd; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center vh-100">
    <div class="card p-4 shadow-sm text-center" style="max-width: 400px; border-radius: 15px;">
        <div class="bg-light mx-auto mb-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">LOGO</div>
        <h5 class="fw-bold">Verifikasi OTP</h5>
        <p class="small text-muted">Masukkan kode OTP yang dikirim ke:<br><strong>{{ session('phone') }}</strong></p>

        <form action="{{ route('otp.verify') }}" method="POST">
            @csrf
            <div class="d-flex justify-content-center gap-2 mb-4">
                <input type="text" name="otp[]" class="otp-input" maxlength="1" required autofocus>
                <input type="text" name="otp[]" class="otp-input" maxlength="1" required>
                <input type="text" name="otp[]" class="otp-input" maxlength="1" required>
                <input type="text" name="otp[]" class="otp-input" maxlength="1" required>
            </div>
            <button type="submit" class="btn btn-dark w-100 fw-bold py-2 mb-3">VERIFIKASI</button>
            <p class="small text-muted">Kirim ulang kode (60s)</p>
        </form>
    </div>
</body>
</html>