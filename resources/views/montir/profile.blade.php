<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Montir - MotoHelp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --primary-dark: #000000; }
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .sidebar { height: 100vh; background: var(--primary-dark); color: white; position: fixed; width: 250px; padding-top: 20px; z-index: 1000; }
        .nav-link { color: #adb5bd; padding: 12px 20px; transition: 0.3s; border-radius: 5px; margin: 0 10px; text-decoration: none; display: block; }
        .nav-link.active { background: #333; color: white; }
        .main-content { margin-left: 250px; padding: 40px; }
        .profile-card { border: none; border-radius: 20px; background: white; box-shadow: 0 10px 30px rgba(0,0,0,0.05); overflow: hidden; }
        .profile-header { background: #000; color: white; padding: 40px; text-align: center; }
        .profile-img { width: 120px; height: 120px; object-fit: cover; border: 5px solid rgba(255,255,255,0.2); border-radius: 50%; }
        .stats-box { border-radius: 15px; background: #f8f9fa; padding: 15px; text-align: center; border: 1px solid #eee; }
    </style>
</head>
<body>

    <div class="sidebar shadow">
        <div class="px-4 mb-5"><h3 class="fw-bold text-white">MotoHelp</h3></div>
        <nav class="nav flex-column">
            <a class="nav-link mb-2" href="{{ route('montir.dashboard') }}"><i class="bi bi-grid-1x2-fill me-2"></i> Dashboard</a>
            <a class="nav-link mb-2" href="{{ route('montir.history') }}"><i class="bi bi-clock-history me-2"></i> Riwayat Kerja</a>
            <a class="nav-link active mb-2" href="#"><i class="bi bi-person-badge me-2"></i> Profil Saya</a>
            <hr class="mx-3 border-secondary">
            <form action="{{ route('logout') }}" method="POST" class="px-3">
                @csrf
                <button type="submit" class="btn btn-outline-danger w-100 btn-sm mt-2 fw-bold">KELUAR</button>
            </form>
        </nav>
    </div>

    <div class="main-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="profile-card">
                        <div class="profile-header">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=fff&color=000&size=128" class="profile-img mb-3">
                            <h3 class="fw-bold mb-0">{{ Auth::user()->name }}</h3>
                            <span class="badge bg-success rounded-pill px-3 mt-2 text-uppercase" style="font-size: 10px; letter-spacing: 1px;">Partner Montir Aktif</span>
                        </div>
                        
                        <div class="p-5">
                            @if(session('success'))
                                <div class="alert alert-success border-0 rounded-4 mb-4"><i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}</div>
                            @endif

                            <div class="row g-3 mb-5">
                                <div class="col-6">
                                    <div class="stats-box">
                                        <h6 class="text-muted small fw-bold text-uppercase mb-1">Performa</h6>
                                        <h4 class="fw-bold mb-0 text-warning"><i class="bi bi-star-fill"></i> 4.9</h4>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="stats-box">
                                        <h6 class="text-muted small fw-bold text-uppercase mb-1">Total Servis</h6>
                                        <h4 class="fw-bold mb-0">12 Unit</h4>
                                    </div>
                                </div>
                            </div>

                            <form action="{{ route('customer.profile.update') }}" method="POST">
                                @csrf
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-uppercase">Nama Lengkap</label>
                                        <input type="text" name="name" class="form-control form-control-lg bg-light border-0 rounded-3" value="{{ Auth::user()->name }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-uppercase">Nomor WhatsApp</label>
                                        <input type="text" name="phone" class="form-control form-control-lg bg-light border-0 rounded-3" value="{{ Auth::user()->phone }}" required>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label small fw-bold text-uppercase">Alamat Email (Akun)</label>
                                    <input type="email" class="form-control form-control-lg bg-light border-0 rounded-3" value="{{ Auth::user()->email }}" disabled>
                                    <small class="text-muted">*Email tidak dapat diubah untuk keamanan akun.</small>
                                </div>
                                <button type="submit" class="btn btn-dark w-100 py-3 fw-bold rounded-3 shadow">SIMPAN PERUBAHAN PROFIL</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>