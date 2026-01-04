<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - MotoHelp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --primary-dark: #000000; }
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .sidebar { height: 100vh; background: var(--primary-dark); color: white; position: fixed; width: 250px; padding-top: 20px; }
        .nav-link { color: #adb5bd; padding: 12px 20px; transition: 0.3s; border-radius: 5px; margin: 0 10px; text-decoration: none; display: block; }
        .nav-link:hover, .nav-link.active { background: #333; color: white; }
        .main-content { margin-left: 250px; padding: 30px; }
        .custom-card { border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); background: white; padding: 25px; }
        
        /* Badge Status Dinamis */
        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; text-transform: uppercase; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-accepted { background: #cfe2ff; color: #084298; }
        .status-completed { background: #d1e7dd; color: #0f5132; }
    </style>
</head>
<body>

    <div class="sidebar shadow">
        <div class="px-4 mb-5">
            <h3 class="fw-bold">MotoHelp</h3>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link mb-2" href="{{ route('dashboard') }}"><i class="bi bi-house-door me-2"></i> Home</a>
            <a class="nav-link active mb-2" href="{{ route('customer.history') }}"><i class="bi bi-clock-history me-2"></i> Riwayat Pesanan</a>
            <a class="nav-link mb-2" href="{{ route('customer.profile') }}"><i class="bi bi-person me-2"></i> Profil Akun</a>
            <hr class="mx-3 border-secondary">
            <form action="{{ route('logout') }}" method="POST" class="px-3">
                @csrf
                <button type="submit" class="btn btn-outline-danger w-100 btn-sm mt-2">Keluar</button>
            </form>
        </nav>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Riwayat Pesanan</h2>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm mb-4">{{ session('success') }}</div>
        @endif

        <div class="custom-card">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID & Tanggal</th>
                            <th>Motor</th>
                            <th>Layanan</th>
                            <th>Montir</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td>
                                <span class="fw-bold d-block">#MH-{{ $order->id }}</span>
                                <small class="text-muted">{{ $order->created_at->format('d M Y, H:i') }}</small>
                            </td>
                            <td>
                                <span class="d-block fw-bold">{{ $order->motor_type }}</span>
                                <small class="text-muted">Tahun: {{ $order->motor_year }}</small>
                            </td>
                            <td>{{ $order->service_type }}</td>
                            <td>
                                @if($order->montir)
                                    {{ $order->montir->name }}
                                @else
                                    <span class="text-muted italic small">Mencari montir...</span>
                                @endif
                            </td>
                            <td>
                                <span class="status-badge status-{{ $order->status }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('customer.track', $order->id) }}" class="btn btn-sm btn-outline-dark">
                                        <i class="bi bi-geo-alt"></i> Lacak
                                    </a>
                                    <a href="{{ route('customer.detail', $order->id) }}" class="btn btn-sm btn-dark">
                                        Detail
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-clipboard-x fs-1 d-block mb-2"></i>
                                Belum ada riwayat pesanan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>