<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Kerja - MotoHelp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --primary-dark: #000000; }
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .sidebar { height: 100vh; background: var(--primary-dark); color: white; position: fixed; width: 250px; padding-top: 20px; z-index: 1000; }
        .nav-link { color: #adb5bd; padding: 12px 20px; transition: 0.3s; border-radius: 5px; margin: 0 10px; text-decoration: none; display: block; }
        .nav-link:hover, .nav-link.active { background: #333; color: white; }
        .main-content { margin-left: 250px; padding: 40px; }
        .card-history { border: none; border-radius: 15px; background: white; box-shadow: 0 4px 12px rgba(0,0,0,0.05); margin-bottom: 20px; transition: 0.3s; }
        .card-history:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
        .income-badge { background-color: #e9ecef; color: #000; font-weight: 800; border-radius: 50px; padding: 5px 15px; font-size: 0.85rem; }
    </style>
</head>
<body>

    <div class="sidebar shadow">
        <div class="px-4 mb-5">
            <h3 class="fw-bold text-white">MotoHelp</h3>
            <small class="text-muted text-uppercase fw-bold" style="font-size: 10px;">Panel Kendali Montir</small>
        </div>
<nav class="nav flex-column">
    <a class="nav-link mb-2" href="{{ route('montir.dashboard') }}"><i class="bi bi-grid-1x2-fill me-2"></i> Dashboard</a>
    <a class="nav-link active mb-2" href="#"><i class="bi bi-clock-history me-2"></i> Riwayat Kerja</a>
    <a class="nav-link mb-2" href="{{ route('customer.profile') }}"><i class="bi bi-person-badge me-2"></i> Profil Saya</a>
    <hr class="mx-3 border-secondary">
    <form action="{{ route('logout') }}" method="POST" class="px-3">
        @csrf
        <button type="submit" class="btn btn-outline-danger w-100 btn-sm mt-2 fw-bold">KELUAR</button>
    </form>
</nav>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold">Riwayat Kerja</h2>
                <p class="text-muted">Daftar semua tugas yang telah Anda selesaikan secara profesional.</p>
            </div>
            <div class="text-end bg-white p-3 rounded-4 shadow-sm border">
                <h6 class="text-muted small fw-bold text-uppercase mb-1">Total Pendapatan</h6>
                <h3 class="fw-bold text-success mb-0">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h3>
            </div>
        </div>

        @forelse($historyOrders as $order)
        <div class="card card-history p-4">
            <div class="row align-items-center">
                <div class="col-md-5">
                    <div class="d-flex align-items-center">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($order->customer->name) }}&background=000&color=fff" class="rounded-circle me-3" width="50">
                        <div>
                            <h6 class="fw-bold mb-0">{{ $order->customer->name }}</h6>
                            <small class="text-muted">{{ $order->motor_type }} ({{ $order->motor_year }})</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <span class="badge bg-dark rounded-pill px-3 mb-1">{{ $order->service_type }}</span>
                    <p class="small text-muted mb-0"><i class="bi bi-calendar-check me-1"></i> {{ $order->updated_at->format('d M Y') }}</p>
                </div>
                <div class="col-md-2 text-center">
                    <span class="income-badge">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
                <div class="col-md-2 text-end">
                    <div class="text-warning">
                        @for($i=1; $i<=5; $i++)
                            <i class="bi bi-star{{ $i <= ($order->rating ?? 5) ? '-fill' : '' }}"></i>
                        @endfor
                    </div>
                    <small class="text-muted" style="font-size: 10px;">{{ $order->rating ? 'Rating Pelanggan' : 'Auto Rating' }}</small>
                </div>
            </div>
        </div>
        @empty
        <div class="card card-history p-5 text-center shadow-sm">
            <i class="bi bi-clipboard-x fs-1 text-muted mb-3"></i>
            <h5 class="text-muted fw-bold">Belum Ada Riwayat</h5>
            <p class="small text-muted">Selesaikan tugas di dashboard Anda untuk melihat pendapatan di sini.</p>
        </div>
        @endforelse
    </div>

</body>
</html>