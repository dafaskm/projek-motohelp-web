<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Layanan MotoHelp - #MH-{{ $order->id }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f0f2f5; font-family: 'Inter', sans-serif; padding-top: 30px; }
        .detail-container { max-width: 800px; margin: auto; }
        .main-card { background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.08); border: none; }
        .header-gradient { background: linear-gradient(135deg, #000000 0%, #333333 100%); color: white; padding: 40px; }
        .info-section { padding: 40px; }
        .data-label { font-size: 0.75rem; font-weight: 700; color: #6c757d; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; }
        .data-value { font-size: 1.1rem; font-weight: 600; color: #212529; margin-bottom: 25px; }
        .status-pill { padding: 8px 20px; border-radius: 50px; font-weight: 800; font-size: 0.8rem; }
        .photo-frame { border-radius: 15px; overflow: hidden; border: 1px solid #eee; }
        .payment-box { background: #f8f9fa; border-radius: 15px; padding: 25px; border: 1px solid #e9ecef; }
        .qris-img { max-width: 180px; border: 5px solid white; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        
        @media print {
            .no-print { display: none !important; }
            .main-card { box-shadow: none; border: 1px solid #eee; }
        }
    </style>
</head>
<body>

<div class="container detail-container mb-5">
    <div class="no-print d-flex justify-content-between mb-4">
        <a href="{{ route('customer.history') }}" class="btn btn-light rounded-pill px-4 shadow-sm">
            <i class="bi bi-arrow-left me-2"></i>Kembali ke Riwayat
        </a>
        <button onclick="window.print()" class="btn btn-dark rounded-pill px-4 shadow-sm">
            <i class="bi bi-printer me-2"></i>Cetak Struk
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4 rounded-pill px-4 animate__animated animate__fadeIn">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif

    <div class="main-card">
        <div class="header-gradient d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold mb-1 text-white">MOTOHELP.</h2>
                <p class="mb-0 opacity-75">Laporan Detail Layanan</p>
            </div>
            <div class="text-end">
                <span class="status-pill bg-white text-dark shadow-sm">
                    {{ strtoupper($order->status) }}
                </span>
                <p class="mt-2 mb-0 small opacity-75">ID: #MH-{{ $order->id }}</p>
            </div>
        </div>

        <div class="info-section">
            <div class="row">
                <div class="col-md-6 border-end">
                    <div class="data-label">Jenis Layanan</div>
                    <div class="data-value">{{ $order->service_type }}</div>

                    <div class="data-label">Unit Kendaraan</div>
                    <div class="data-value text-uppercase">{{ $order->motor_type }} ({{ $order->motor_year }})</div>

                    <div class="data-label">Titik Patokan Lokasi</div>
                    <div class="data-value text-danger"><i class="bi bi-geo-alt-fill"></i> {{ $order->location_notes }}</div>
                </div>

                <div class="col-md-6 ps-md-4">
                    <div class="data-label">Foto Kondisi Motor</div>
                    @if($order->problem_photo)
                    <div class="photo-frame mb-4">
                        <img src="{{ asset('uploads/orders/' . $order->problem_photo) }}" class="img-fluid w-100" alt="Foto Kerusakan">
                    </div>
                    @else
                    <div class="p-4 bg-light rounded text-muted small mb-4 italic text-center border dashed">
                        <i class="bi bi-camera-video-off fs-1 d-block mb-2 opacity-50"></i>
                        Foto tidak tersedia
                    </div>
                    @endif
                </div>
            </div>

            <div class="payment-box mt-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h6 class="fw-bold mb-0 text-uppercase">Informasi Pembayaran</h6>
                    <span class="badge {{ $order->payment_status == 'paid' ? 'bg-success' : 'bg-warning text-dark' }} px-3 py-2 rounded-pill">
                        {{ $order->payment_status == 'paid' ? 'TERVERIFIKASI LUNAS' : 'MENUNGGU PEMBAYARAN' }}
                    </span>
                </div>

                <div class="row align-items-center">
                    <div class="col-md-5">
                        <p class="text-muted small mb-1">Metode Pembayaran:</p>
                        <p class="fw-bold fs-5 mb-4 text-dark">{{ strtoupper($order->payment_method) }}</p>
                        
                        <div class="bg-white p-3 rounded-3 border border-dark-subtle mb-3">
                            <div class="d-flex justify-content-between fw-bold">
                                <span class="fs-6">TOTAL TAGIHAN</span>
                                <span class="text-danger fs-5">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                            </div>
                            <small class="text-muted d-block mt-1" style="font-size: 10px;">*Sudah termasuk biaya jasa dan jarak GPS.</small>
                        </div>
                    </div>
                    
                    <div class="col-md-7 text-md-end border-start ps-md-4">
                        @if($order->payment_method == 'Non-Tunai' && $order->payment_status == 'pending')
                            <p class="small text-muted mb-2">Scan QRIS MotoHelp untuk bayar cepat:</p>
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=MH-PAY-{{ $order->id }}-{{ $order->total_price }}" class="qris-img mb-3 shadow-sm">
                            
                            <p class="small text-muted mb-2">Atau konfirmasi manual via E-Wallet:</p>
                            <div class="d-flex gap-2 justify-content-md-end flex-wrap">
                                <form action="{{ route('customer.payment.update', $order->id) }}" method="POST">
                                    @csrf <input type="hidden" name="channel" value="GoPay">
                                    <button type="submit" class="btn btn-sm btn-outline-primary px-3 fw-bold">GOPAY</button>
                                </form>
                                <form action="{{ route('customer.payment.update', $order->id) }}" method="POST">
                                    @csrf <input type="hidden" name="channel" value="OVO">
                                    <button type="submit" class="btn btn-sm btn-outline-dark px-3 fw-bold">OVO</button>
                                </form>
                                <form action="{{ route('customer.payment.update', $order->id) }}" method="POST">
                                    @csrf <input type="hidden" name="channel" value="DANA">
                                    <button type="submit" class="btn btn-sm btn-outline-info px-3 fw-bold">DANA</button>
                                </form>
                            </div>
                        @elseif($order->payment_method == 'Tunai' && $order->payment_status == 'pending')
                            <div class="text-start alert alert-warning border-0 mb-0 p-3 shadow-sm">
                                <i class="bi bi-cash-stack me-2 fs-4"></i>
                                <span class="small fw-semibold">Silakan siapkan uang tunai tepat sebesar <strong>Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong> untuk diberikan kepada montir setelah pekerjaan dinyatakan selesai.</span>
                            </div>
                        @else
                            <div class="text-success fw-bold text-center py-3 border rounded-4 bg-white shadow-sm animate__animated animate__pulse">
                                <i class="bi bi-patch-check-fill fs-1 d-block mb-1"></i>
                                <span class="fs-5">LUNAS VIA {{ strtoupper($order->payment_channel) }}</span>
                                <p class="text-muted small fw-normal mt-1">Konfirmasi telah dikirim ke montir pelaksana.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <hr class="my-5 opacity-5">
            <div class="row align-items-center">
                <div class="col-md-6 text-muted small">
                    <p class="mb-1 text-uppercase letter-spacing-1">Montir Pelaksana:</p>
                    <p class="fw-bold text-dark fs-6 mb-0">{{ $order->montir->name ?? 'Sistem sedang mencarikan montir terdekat...' }}</p>
                </div>
                <div class="col-md-6 text-md-end no-print mt-3 mt-md-0">
                    <p class="text-muted small mb-1">Butuh bantuan terkait pembayaran?</p>
                    <a href="https://wa.me/628123456789?text=Bantuan%20Pembayaran%20MH-{{ $order->id }}" class="btn btn-sm btn-success rounded-pill px-4">
                        <i class="bi bi-whatsapp me-2"></i>Chat CS MotoHelp
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>