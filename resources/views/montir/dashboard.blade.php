<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Montir Dashboard - MotoHelp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        :root { --primary-dark: #000000; --accent-success: #198754; }
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .sidebar { height: 100vh; background: var(--primary-dark); color: white; position: fixed; width: 250px; padding-top: 20px; z-index: 1000; }
        .nav-link { color: #adb5bd; padding: 12px 20px; transition: 0.3s; border-radius: 5px; margin: 0 10px; text-decoration: none; display: block; }
        .nav-link:hover, .nav-link.active { background: #333; color: white; }
        .main-content { margin-left: 250px; padding: 30px; }
        .order-card { border: none; border-radius: 15px; background: white; box-shadow: 0 4px 12px rgba(0,0,0,0.05); transition: 0.3s; }
        .status-online { color: var(--accent-success); font-weight: bold; }
        .paid-badge { background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; padding: 5px 12px; border-radius: 50px; font-size: 0.7rem; font-weight: 800; display: inline-block; }
        .img-preview { width: 55px; height: 55px; object-fit: cover; border-radius: 10px; border: 2px solid #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .table thead th { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; color: #6c757d; border-top: none; }
    </style>
</head>
<body>

    <div class="sidebar shadow">
        <div class="px-4 mb-5">
            <h3 class="fw-bold text-white">MotoHelp</h3>
            <small class="text-muted text-uppercase fw-bold" style="font-size: 10px;">Panel Kendali Montir</small>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link active mb-2" href="{{ route('montir.dashboard') }}"><i class="bi bi-grid-1x2-fill me-2"></i> Dashboard</a>
            <a class="nav-link mb-2" href="{{ route('montir.history') }}"><i class="bi bi-clock-history me-2"></i> Riwayat Kerja</a>
            <a class="nav-link mb-2" href="{{ route('customer.profile') }}"><i class="bi bi-person-badge me-2"></i> Profil Saya</a>
            <hr class="mx-3 border-secondary">
            <form action="{{ route('logout') }}" method="POST" class="px-3">
                @csrf
                <button type="submit" class="btn btn-outline-danger w-100 btn-sm mt-2 fw-bold">KELUAR</button>
            </form>
        </nav>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold">Halo, {{ Auth::user()->name }}!</h2>
                <p class="status-online"><i class="bi bi-circle-fill small me-1 animate__animated animate__flash animate__infinite"></i> Status: Siaga Mendapatkan Order</p>
            </div>
            <div class="bg-white p-3 rounded-4 shadow-sm border d-flex align-items-center">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="statusKerja" checked style="width: 40px; height: 20px;">
                    <label class="form-check-label fw-bold ms-2" for="statusKerja">Mode Online</label>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm mb-4 rounded-4 animate__animated animate__fadeInDown">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            </div>
        @endif

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="order-card p-4">
                    <h6 class="text-muted text-uppercase small fw-bold mb-2">Pendapatan Hari Ini</h6>
                    <h3 class="fw-bold mb-0 text-success">Rp 450.000</h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="order-card p-4 border-start border-primary border-5">
                    <h6 class="text-muted text-uppercase small fw-bold mb-2">Total Selesai</h6>
                    <h3 class="fw-bold mb-0">12 Motor</h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="order-card p-4 border-start border-warning border-5">
                    <h6 class="text-muted text-uppercase small fw-bold mb-2">Rating Performa</h6>
                    <h3 class="fw-bold text-warning mb-0"><i class="bi bi-star-fill"></i> 4.9 <small class="text-muted fw-normal" style="font-size: 12px;">(Good Job!)</small></h3>
                </div>
            </div>
        </div>

        <h5 class="fw-bold mb-4 d-flex align-items-center">
            <span class="bg-dark text-white rounded-circle d-inline-flex align-items-center justify-content-center me-2" style="width:30px; height:30px; font-size:14px;">
                {{ count($orders) }}
            </span> 
            Antrean Tugas Terbaru
        </h5>

        <div class="order-card p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Pelanggan & Unit</th>
                            <th>Layanan & Biaya</th>
                            <th>Lokasi GPS</th>
                            <th>Kondisi</th>
                            <th class="pe-4 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr class="{{ $order->status == 'accepted' ? 'bg-light border-start border-primary border-4' : '' }}">
                            <td class="ps-4">
                                <div class="d-flex align-items-center py-2">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($order->customer->name) }}&background=random" class="rounded-circle me-3" width="45">
                                    <div>
                                        <h6 class="mb-0 fw-bold">{{ $order->customer->name }}</h6>
                                        <small class="text-muted">{{ $order->motor_type }} ({{ $order->motor_year }})</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-dark rounded-pill mb-1 px-3">{{ $order->service_type }}</span><br>
                                <span class="fw-bold text-danger small">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span><br>
                                @if($order->payment_status == 'paid')
                                    <span class="paid-badge animate__animated animate__pulse animate__infinite">
                                        <i class="bi bi-shield-check"></i> SUDAH LUNAS
                                    </span>
                                @else
                                    <span class="badge bg-secondary opacity-50 small">COD / TAGIH TUNAI</span>
                                @endif
                            </td>
                            <td>
                                <div class="small">
                                    <p class="mb-1 fw-bold"><i class="bi bi-geo-alt-fill text-danger"></i> {{ $order->location_notes }}</p>
                                    <a href="https://www.google.com/maps?q={{ $order->customer_lat }},{{ $order->customer_long }}" target="_blank" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 11px;">
                                        <i class="bi bi-cursor-fill"></i> Lihat di Maps
                                    </a>
                                </div>
                            </td>
                            <td>
                                @if($order->problem_photo)
                                    <a href="{{ asset('uploads/orders/' . $order->problem_photo) }}" target="_blank">
                                        <img src="{{ asset('uploads/orders/' . $order->problem_photo) }}" class="img-preview" alt="Foto Masalah">
                                    </a>
                                @else
                                    <small class="text-muted italic opacity-50">Tanpa Foto</small>
                                @endif
                            </td>
                            <td class="pe-4 text-end">
                                @if($order->status == 'pending')
                                    <form action="{{ route('montir.accept_order', $order->id) }}" method="POST" onsubmit="return handleAccept(event, {{ $order->id }})">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm fw-bold px-4 py-2 rounded-pill shadow-sm">
                                            AMBIL TUGAS
                                        </button>
                                    </form>
                                @elseif($order->status == 'accepted')
                                    <form action="{{ route('montir.complete_order', $order->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-primary btn-sm fw-bold px-4 py-2 rounded-pill shadow-sm">
                                            SELESAIKAN
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-cloud-slash fs-1 text-muted d-block mb-3"></i>
                                <h6 class="text-muted fw-bold">Belum ada pesanan masuk.</h6>
                                <p class="small text-muted">Tetap Online untuk mendapatkan notifikasi tugas terbaru!</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Fungsi utama mengirim lokasi montir ke database
        function sendLocation(orderId, lat, lon) {
            fetch(`/montir/update-location/${orderId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ lat: lat, lon: lon })
            });
        }

        // Jalankan pelacakan untuk order yang sudah 'accepted' saat halaman dimuat
        function initTracking() {
            @foreach($orders as $order)
                @if($order->status == 'accepted')
                    if (navigator.geolocation) {
                        navigator.geolocation.watchPosition((position) => {
                            sendLocation({{ $order->id }}, position.coords.latitude, position.coords.longitude);
                        }, null, { enableHighAccuracy: true });
                    }
                @endif
            @endforeach
        }

        // Fungsi saat menekan tombol "Ambil Tugas" agar lokasi langsung terkirim
        function handleAccept(event, orderId) {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition((position) => {
                    sendLocation(orderId, position.coords.latitude, position.coords.longitude);
                });
            }
            return true;
        }

        // Mulai pelacakan otomatis
        window.onload = initTracking;

        // Auto Refresh dashboard setiap 15 detik untuk update orderan masuk
        setTimeout(function(){
           window.location.reload();
        }, 15000); 
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>