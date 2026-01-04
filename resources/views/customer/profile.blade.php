<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Akun - MotoHelp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --primary-dark: #000000; }
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .sidebar { height: 100vh; background: var(--primary-dark); color: white; position: fixed; width: 250px; padding-top: 20px; z-index: 1000; }
        .nav-link { color: #adb5bd; padding: 12px 20px; transition: 0.3s; border-radius: 5px; margin: 0 10px; text-decoration: none; display: block; }
        .nav-link:hover, .nav-link.active { background: #333; color: white; }
        .main-content { margin-left: 250px; padding: 30px; }
        
        /* Profile Styling */
        .profile-card { border: none; border-radius: 15px; background: white; box-shadow: 0 4px 12px rgba(0,0,0,0.05); padding: 35px; }
        .profile-img-container { position: relative; width: 130px; height: 130px; margin: 0 auto 25px; }
        .profile-img { width: 100%; height: 100%; object-fit: cover; border-radius: 50%; border: 5px solid #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .btn-upload { position: absolute; bottom: 5px; right: 5px; background: #000; color: white; border-radius: 50%; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border: 3px solid white; cursor: pointer; transition: 0.3s; }
        .btn-upload:hover { background: #333; transform: scale(1.1); }
        
        .form-label { font-size: 0.75rem; font-weight: 700; color: #6c757d; margin-bottom: 8px; }
        .form-control-custom { border-radius: 10px; padding: 12px 15px; border: 1px solid #dee2e6; background-color: #f8f9fa; }
        .form-control-custom:focus { background-color: #fff; border-color: #000; box-shadow: none; }
    </style>
</head>
<body>

    <div class="sidebar shadow">
        <div class="px-4 mb-5">
            <h3 class="fw-bold">MotoHelp</h3>
            <small class="text-muted">{{ Auth::user()->role === 'montir' ? 'Panel Montir' : 'Servis Motor Panggilan' }}</small>
        </div>
        <nav class="nav flex-column">
            @if(Auth::user()->role === 'montir')
                <a class="nav-link mb-2" href="{{ route('montir.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
                <a class="nav-link mb-2" href="#"><i class="bi bi-list-check me-2"></i> Tugas Aktif</a>
            @else
                <a class="nav-link mb-2" href="{{ route('dashboard') }}"><i class="bi bi-house-door me-2"></i> Home</a>
                <a class="nav-link mb-2" href="{{ route('customer.history') }}"><i class="bi bi-clock-history me-2"></i> Riwayat Pesanan</a>
            @endif

            <a class="nav-link active mb-2" href="{{ route('customer.profile') }}">
                <i class="bi bi-person me-2"></i> {{ Auth::user()->role === 'montir' ? 'Profil Saya' : 'Profil Akun' }}
            </a>
            
            <hr class="mx-3 border-secondary">
            <form action="{{ route('logout') }}" method="POST" class="px-3">
                @csrf
                <button type="submit" class="btn btn-outline-danger w-100 btn-sm mt-2">Keluar</button>
            </form>
        </nav>
    </div>

    <div class="main-content">
        <h2 class="fw-bold mb-4">Pengaturan Profil</h2>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-md-8">
                <div class="profile-card">
                    <form action="{{ route('customer.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="text-center">
                            <div class="profile-img-container">
                                @if(Auth::user()->profile_photo)
                                    <img src="{{ asset('uploads/profiles/' . Auth::user()->profile_photo) }}" id="previewImg" class="profile-img">
                                @else
                                    <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=random&size=128" id="previewImg" class="profile-img">
                                @endif
                                
                                <label for="photoInput" class="btn-upload" title="Ubah Foto">
                                    <i class="bi bi-camera-fill"></i>
                                </label>
                                <input type="file" name="photo" id="photoInput" hidden accept="image/*" onchange="previewFile()">
                            </div>
                            <h5 class="fw-bold mb-0 text-capitalize">{{ Auth::user()->name }}</h5>
                            <p class="text-muted small">ID Pengguna: #MH-{{ Auth::user()->id }}</p>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-uppercase">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control form-control-custom" value="{{ Auth::user()->name }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-uppercase">Email (Tetap)</label>
                                <input type="email" class="form-control form-control-custom text-muted" value="{{ Auth::user()->email }}" disabled>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-uppercase">Nomor WhatsApp</label>
                                <input type="text" name="phone" class="form-control form-control-custom" value="{{ Auth::user()->phone }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-uppercase">Role Akun</label>
                                <input type="text" class="form-control form-control-custom text-capitalize text-muted" value="{{ Auth::user()->role }}" disabled>
                            </div>
                        </div>

                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-dark px-5 py-2 fw-bold rounded-pill">SIMPAN PERUBAHAN</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-4">
                <div class="profile-card bg-dark text-white text-center h-100">
                    <div class="py-4">
                        <i class="bi bi-shield-lock-fill display-4 mb-3 d-block"></i>
                        <h5 class="fw-bold">Keamanan Akun</h5>
                        <p class="small opacity-75 px-3">Data Anda terenkripsi dengan aman. Pastikan nomor WhatsApp aktif agar montir dapat menghubungi Anda dengan mudah.</p>
                        <hr class="my-4 border-secondary opacity-25">
                        <button class="btn btn-outline-light btn-sm w-100 py-2 rounded-pill">Ganti Password</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function previewFile() {
            const preview = document.querySelector('#previewImg');
            const file = document.querySelector('#photoInput').files[0];
            const reader = new FileReader();

            reader.addEventListener("load", function () {
                preview.src = reader.result;
            }, false);

            if (file) {
                reader.readAsDataURL(file);
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>