<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - MotoHelp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        body { background-color: #f8f9fa; display: flex; align-items: center; min-height: 100vh; justify-content: center; padding: 20px; }
        .register-card { border-radius: 15px; border: none; width: 100%; max-width: 450px; }
        .btn-register { background-color: #000; color: #fff; border-radius: 8px; padding: 10px; font-weight: bold; transition: 0.3s; }
        .btn-register:hover { background-color: #333; color: #fff; }
        .logo-placeholder { width: 60px; height: 60px; background: #ddd; margin: 0 auto 10px; display: flex; align-items: center; justify-content: center; font-weight: bold; border-radius: 50%; }
        #montirFields { border-left: 3px solid #000; padding-left: 15px; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="card register-card shadow-sm p-4 text-center">
        <div class="logo-placeholder">LOGO</div>
        <h3 class="fw-bold mb-0 text-dark">Daftar MotoHelp</h3>
        <p class="text-muted small">Lengkapi data untuk bergabung</p>

        <form action="{{ route('register.post') }}" method="POST" class="text-start mt-3">
            @csrf
            <div class="mb-2">
                <label class="form-label small fw-bold">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" placeholder="Nama Anda" required>
            </div>
            
            <div class="mb-2">
                <label class="form-label small fw-bold">Email</label>
                <input type="email" name="email" class="form-control" placeholder="ABCDE@gmail.com" required>
            </div>
            
            <div class="mb-2">
                <label class="form-label small fw-bold">Nomor WhatsApp</label>
                <input type="text" name="phone" class="form-control" placeholder="081234567xxx" required>
            </div>

            <div class="mb-2">
                <label class="form-label small fw-bold">Daftar Sebagai</label>
                <select name="role" id="roleSelect" class="form-select" required onchange="toggleMontirFields()">
                    <option value="customer">Customer (Pemilik Motor)</option>
                    <option value="montir">Montir (Penyedia Jasa)</option>
                </select>
            </div>

            <div id="montirFields" class="animate__animated animate__fadeIn" style="display: none;">
                <div class="mb-2">
                    <label class="form-label small fw-bold text-primary">Keahlian Khusus</label>
                    <input type="text" name="specialist" id="specialistInput" class="form-control" placeholder="Contoh: Mesin, Injeksi, Ban">
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-bold text-primary">Tahun Pengalaman</label>
                    <input type="number" name="experience_years" id="experienceInput" class="form-control" placeholder="Contoh: 5">
                </div>
            </div>

            <div class="row g-2">
                <div class="col-6 mb-2">
                    <label class="form-label small fw-bold">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <div class="col-6 mb-2">
                    <label class="form-label small fw-bold">Konfirmasi</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" class="btn btn-register w-100 mt-2">DAFTAR SEKARANG</button>
        </form>

        <div class="mt-3">
            <p class="small text-muted">Sudah punya akun? <a href="{{ route('login') }}" class="text-primary fw-bold text-decoration-none">LOGIN DI SINI</a></p>
        </div>
    </div>

    <script>
        function toggleMontirFields() {
            const roleSelect = document.getElementById('roleSelect');
            const montirFields = document.getElementById('montirFields');
            const specialistInput = document.getElementById('specialistInput');
            const experienceInput = document.getElementById('experienceInput');

            if (roleSelect.value === 'montir') {
                montirFields.style.display = 'block';
                // Tambahkan atribut required secara dinamis saat menjadi montir
                specialistInput.setAttribute('required', 'required');
                experienceInput.setAttribute('required', 'required');
            } else {
                montirFields.style.display = 'none';
                // Hapus atribut required jika kembali menjadi customer
                specialistInput.removeAttribute('required');
                experienceInput.removeAttribute('required');
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>