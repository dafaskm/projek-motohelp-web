<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Montir - MotoHelp Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .sidebar { height: 100vh; background: #000; color: white; position: fixed; width: 250px; padding-top: 20px; z-index: 1000; }
        .nav-link { color: #adb5bd; padding: 12px 20px; text-decoration: none; display: block; transition: 0.3s; }
        .nav-link:hover, .nav-link.active { background: #333; color: white; border-radius: 8px; margin: 0 10px; }
        .main-content { margin-left: 250px; padding: 30px; }
        .card-custom { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); background: white; }
        .modal-content { border: none; border-radius: 20px; }
        .btn-update { background: #000; color: #fff; border: none; border-radius: 12px; padding: 12px; font-weight: 700; transition: 0.3s; }
        .btn-update:hover { background: #333; transform: translateY(-2px); }
    </style>
</head>
<body>

<div class="sidebar shadow">
    <div class="px-4 mb-5 text-center"><h3 class="fw-bold text-white">MotoHelp Admin</h3></div>
    <nav class="nav flex-column">
        <a class="nav-link mb-2" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        <a class="nav-link mb-2" href="{{ route('admin.users.index') }}"><i class="bi bi-people me-2"></i> Data Customer</a>
        <a class="nav-link active mb-2" href="{{ route('admin.montir.index') }}"><i class="bi bi-tools me-2"></i> Data Montir</a>
        <hr class="mx-3 border-secondary">
        <form action="{{ route('logout') }}" method="POST" class="px-3">
            @csrf
            <button type="submit" class="btn btn-outline-danger w-100 btn-sm py-2 fw-bold">KELUAR</button>
        </form>
    </nav>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Kelola Data Montir</h2>
        @if(session('success')) 
            <div class="alert alert-success border-0 shadow-sm rounded-3 py-2 px-4">{{ session('success') }}</div> 
        @endif
        @if(session('error')) 
            <div class="alert alert-danger border-0 shadow-sm rounded-3 py-2 px-4">{{ session('error') }}</div> 
        @endif
    </div>

    <div class="card card-custom p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light text-uppercase small fw-bold text-muted">
                    <tr>
                        <th class="ps-3">Nama Montir</th>
                        <th>Keahlian Khusus</th>
                        <th>Pengalaman</th>
                        <th>WhatsApp</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($montirs as $montir)
                    <tr>
                        <td class="ps-3 fw-bold text-dark">{{ $montir->name }}</td>
                        <td><span class="badge bg-primary px-3 py-2 rounded-pill"><i class="bi bi-patch-check-fill me-1"></i> {{ $montir->specialist ?? 'Belum Diisi' }}</span></td>
                        <td><span class="fw-semibold">{{ $montir->experience_years ?? '0' }} Tahun</span></td>
                        <td>{{ $montir->phone }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <button class="btn btn-sm btn-outline-dark px-3 rounded-pill fw-bold" data-bs-toggle="modal" data-bs-target="#editMontir{{ $montir->id }}">
                                    <i class="bi bi-pencil-square me-1"></i> Detail
                                </button>
                                <form action="{{ route('admin.montir.delete', $montir->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus montir ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger px-3 rounded-pill"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <div class="modal fade" id="editMontir{{ $montir->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content shadow-lg">
                                <form action="{{ route('admin.montir.update', $montir->id) }}" method="POST">
                                    @csrf
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">Detail Profil Montir</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold small text-uppercase">Nama Lengkap</label>
                                            <input type="text" name="name" class="form-control" value="{{ $montir->name }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold small text-uppercase">Keahlian (Specialist)</label>
                                            <input type="text" name="specialist" class="form-control" value="{{ $montir->specialist }}">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold small text-uppercase">Tahun Pengalaman</label>
                                            <div class="input-group">
                                                <input type="number" name="experience_years" class="form-control" value="{{ $montir->experience_years }}">
                                                <span class="input-group-text bg-white">Tahun</span>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold small text-uppercase">WhatsApp</label>
                                            <input type="text" name="phone" class="form-control" value="{{ $montir->phone }}" required>
                                        </div>
                                        <button type="submit" class="btn-update w-100 mt-3 shadow-sm">SIMPAN PERUBAHAN</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>