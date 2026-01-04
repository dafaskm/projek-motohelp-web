<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - MotoHelp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .sidebar { height: 100vh; background: #000; color: white; position: fixed; width: 250px; padding-top: 20px; z-index: 1000; }
        .nav-link { color: #adb5bd; padding: 12px 20px; transition: 0.3s; text-decoration: none; display: block; }
        .nav-link:hover, .nav-link.active { background: #333; color: white; border-radius: 5px; margin: 0 10px; }
        .main-content { margin-left: 250px; padding: 30px; }
        .card-custom { border: none; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); background: white; }
        .stat-icon { font-size: 2rem; opacity: 0.3; }
    </style>
</head>
<body>

<div class="sidebar shadow">
    <div class="px-4 mb-5 text-center">
        <h3 class="fw-bold text-white">MotoHelp</h3>
        <small class="text-muted text-uppercase fw-bold" style="font-size: 10px;">Administrator Panel</small>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link active mb-2" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>
        
        <a class="nav-link mb-2" href="{{ route('admin.users.index') }}">
            <i class="bi bi-people me-2"></i> Data Customer
        </a>
        
        <a class="nav-link mb-2" href="{{ route('admin.montir.index') }}">
            <i class="bi bi-tools me-2"></i> Data Montir
        </a>
        
        <hr class="mx-3 border-secondary">
        
        <form action="{{ route('logout') }}" method="POST" class="px-3">
            @csrf
            <button type="submit" class="btn btn-outline-danger w-100 btn-sm fw-bold py-2">
                <i class="bi bi-box-arrow-left me-2"></i> KELUAR
            </button>
        </form>
    </nav>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Ringkasan Sistem</h2>
            <p class="text-muted">Selamat datang kembali, {{ Auth::user()->name }}</p>
        </div>
        <span class="badge bg-dark px-3 py-2 rounded-pill">Status: Admin Super</span>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card card-custom p-4 d-flex flex-row justify-content-between align-items-center border-start border-dark border-5">
                <div>
                    <h6 class="text-muted fw-bold small text-uppercase mb-1">Total Pengguna</h6>
                    <h2 class="fw-bold mb-0">{{ $total_users }}</h2>
                </div>
                <i class="bi bi-people-fill stat-icon"></i>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-custom p-4 border-start border-primary border-5 d-flex flex-row justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted fw-bold small text-uppercase mb-1">Total Pesanan</h6>
                    <h2 class="fw-bold mb-0">{{ $total_orders }}</h2>
                </div>
                <i class="bi bi-cart-check-fill stat-icon"></i>
            </div>
        </div>
    </div>

    <div class="card card-custom p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">Log Transaksi Terbaru</h5>
            <button class="btn btn-sm btn-dark px-3 shadow-sm">Segarkan Data</button>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr class="small text-uppercase fw-bold text-muted">
                        <th>Pelanggan</th>
                        <th>Montir</th>
                        <th>Layanan</th>
                        <th>Status</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td class="fw-bold">{{ $order->customer->name }}</td>
                        <td>{{ $order->montir->name ?? 'Mencari Montir...' }}</td>
                        <td><span class="badge bg-light text-dark border px-2 py-1">{{ $order->service_type }}</span></td>
                        <td>
                            <span class="badge {{ $order->status == 'completed' ? 'bg-success' : 'bg-warning' }} px-3 rounded-pill">
                                {{ strtoupper($order->status) }}
                            </span>
                        </td>
                        <td class="fw-bold text-dark">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted small">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Belum ada transaksi terekam saat ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>