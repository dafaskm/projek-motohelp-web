<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MotoHelp - Dashboard Customer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <style>
        :root { 
            --primary-dark: #000000; 
            --accent-red: #dc3545; 
            --bg-light: #f4f7f6;
        }

        body { 
            background-color: var(--bg-light); 
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; 
            color: #333;
        }

        /* Sidebar Tetap Hitam */
        .sidebar { 
            height: 100vh; 
            background: var(--primary-dark); 
            color: white; 
            position: fixed; 
            width: 250px; 
            padding-top: 30px; 
            z-index: 1000; 
        }

        .nav-link { 
            color: #adb5bd; 
            padding: 14px 25px; 
            transition: 0.3s; 
            border-radius: 10px; 
            margin: 0 15px 5px; 
            text-decoration: none; 
            display: flex;
            align-items: center;
        }

        .nav-link i { margin-right: 12px; font-size: 1.1rem; }
        .nav-link:hover, .nav-link.active { background: #1a1a1a; color: white; }

        .main-content { margin-left: 250px; padding: 40px; }

        /* Card Modern */
        .custom-card { 
            border: none; 
            border-radius: 20px; 
            box-shadow: 0 8px 25px rgba(0,0,0,0.05); 
            background: white; 
            overflow: hidden; 
        }

        #map { height: 450px; width: 100%; z-index: 1; }

        /* Layanan Grid */
        .service-item { 
            transition: all 0.3s ease;
            cursor: pointer; 
            border: 1px solid #eee; 
            border-radius: 18px; 
            padding: 35px 20px; 
            background: white; 
            height: 100%;
        }

        .service-item:hover { 
            transform: translateY(-10px); 
            border-color: var(--primary-dark); 
            box-shadow: 0 15px 30px rgba(0,0,0,0.1); 
        }

        .service-icon { 
            font-size: 3rem; 
            color: var(--primary-dark); 
            margin-bottom: 20px; 
            display: block; 
        }

        /* Tombol Darurat Tetap Merah */
        .btn-emergency { 
            background: var(--primary-dark); 
            color: white; 
            border: none; 
            padding: 20px; 
            border-radius: 15px; 
            font-weight: 800; 
            width: 100%; 
            transition: 0.3s; 
            letter-spacing: 1px;
        }

        .btn-emergency:hover { 
            background: var(--accent-red); 
            transform: scale(1.03); 
        }

        /* Modal & Step Form */
        .modal-content { border-radius: 25px; border: none; }
        .payment-option-card { 
            cursor: pointer; 
            border: 2px solid #f1f1f1; 
            transition: 0.3s; 
            border-radius: 15px; 
            padding: 20px; 
        }
        .btn-check:checked + .payment-option-card { border-color: var(--primary-dark); background-color: #f9f9f9; }

        /* Searching Overlay */
        #searchingOverlay { 
            display: none; 
            position: fixed; 
            top: 0; left: 0; width: 100%; height: 100%; 
            background: rgba(0,0,0,0.9); 
            z-index: 9999; 
            flex-direction: column; 
            align-items: center; 
            justify-content: center; 
            color: white; 
        }
    </style>
</head>
<body>

    <div id="searchingOverlay">
        <div class="spinner-grow text-danger mb-4" style="width: 5rem; height: 5rem;" role="status"></div>
        <h2 class="fw-bold text-uppercase">Mencari Montir...</h2>
        <p class="opacity-75">Sistem sedang mencarikan mitra MotoHelp terbaik untuk Anda.</p>
    </div>

    <div class="sidebar shadow">
        <div class="px-4 mb-5">
            <h3 class="fw-bold mb-0 text-white">MotoHelp</h3>
            <small class="text-danger fw-bold text-uppercase" style="font-size: 9px; letter-spacing: 1px;">Customer Portal</small>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link active" href="{{ route('dashboard') }}"><i class="bi bi-house-door-fill"></i> Home</a>
            <a class="nav-link" href="{{ route('customer.history') }}"><i class="bi bi-clock-history"></i> Riwayat Pesanan</a>
            <a class="nav-link" href="{{ route('customer.profile') }}"><i class="bi bi-person-fill"></i> Profil Akun</a>
            <div class="mt-4 px-3">
                <hr class="border-secondary">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100 btn-sm fw-bold">KELUAR</button>
                </form>
            </div>
        </nav>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h1 class="fw-bold mb-1">Halo, {{ Auth::user()->name }}!</h1>
                <p class="text-muted mb-0">Motor bermasalah? Panggil montir ahli dalam satu klik.</p>
            </div>
            <div class="bg-white p-3 rounded-pill shadow-sm d-flex align-items-center border border-light">
                <i class="bi bi-geo-alt-fill text-danger me-2"></i>
                <span class="small fw-bold" id="location-text">Melacak GPS...</span>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="custom-card p-2 h-100">
                    <div class="p-3 fw-bold border-bottom d-flex align-items-center">
                        <i class="bi bi-map me-2"></i> Area Jangkauan Montir
                    </div>
                    <div id="map"></div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="custom-card p-4 bg-dark text-white shadow-lg h-100 d-flex flex-column justify-content-center text-center">
                    <div class="mb-3">
                        <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size: 3rem;"></i>
                    </div>
                    <h4 class="fw-bold text-danger mb-2">KONDISI DARURAT?</h4>
                    <p class="small opacity-75 mb-4">Gunakan layanan ini jika Anda butuh penanganan instan di lokasi berbahaya atau mendesak.</p>
                    <button class="btn-emergency" onclick="openOrderModal('Emergency Service')">PANGGIL SEKARANG</button>
                </div>
            </div>
            
            <div class="col-12 mt-5">
                <h4 class="fw-bold mb-4"><i class="bi bi-gear-wide-connected me-2"></i> Pilih Layanan Kami</h4>
                <div class="row g-4 text-center">
                    <div class="col-md-3" onclick="openOrderModal('Tambal Ban')">
                        <div class="service-item shadow-sm">
                            <i class="bi bi-tools service-icon"></i>
                            <h6 class="fw-bold mb-1">Tambal Ban</h6>
                            <small class="text-muted">Rp 25.000 + Jarak</small>
                        </div>
                    </div>
                    <div class="col-md-3" onclick="openOrderModal('Ganti Aki')">
                        <div class="service-item shadow-sm">
                            <i class="bi bi-battery-charging service-icon"></i>
                            <h6 class="fw-bold mb-1">Ganti Aki</h6>
                            <small class="text-muted">Rp 50.000 + Jarak</small>
                        </div>
                    </div>
                    <div class="col-md-3" onclick="openOrderModal('Ganti Oli')">
                        <div class="service-item shadow-sm">
                            <i class="bi bi-droplet-fill service-icon"></i>
                            <h6 class="fw-bold mb-1">Ganti Oli</h6>
                            <small class="text-muted">Rp 25.000 + Jarak</small>
                        </div>
                    </div>
                    <div class="col-md-3" onclick="openOrderModal('Servis Rutin')">
                        <div class="service-item shadow-sm">
                            <i class="bi bi-wrench-adjustable service-icon"></i>
                            <h6 class="fw-bold mb-1">Servis Rutin</h6>
                            <small class="text-muted">Rp 25.000 + Jarak</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="orderModal" data-bs-backdrop="static" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content shadow-lg">
                <div class="modal-header bg-dark text-white border-0 px-4">
                    <h5 class="modal-title fw-bold" id="modalTitle">Konfirmasi Kendaraan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" onclick="resetModal()"></button>
                </div>
                <form action="{{ route('customer.order.store') }}" method="POST" enctype="multipart/form-data" id="orderForm">
                    @csrf
                    <input type="hidden" name="customer_lat" id="lat_input">
                    <input type="hidden" name="customer_long" id="long_input">
                    <input type="hidden" name="total_price" id="total_price_input">
                    
                    <div class="modal-body p-4 text-dark">
                        <div id="step1">
                            <div class="row g-4">
                                <div class="col-md-6 border-end">
                                    <label class="form-label small fw-bold">JENIS LAYANAN</label>
                                    <input type="text" name="service_type" id="service_input" class="form-control bg-light mb-3 fw-bold" readonly>
                                    
                                    <label class="form-label small fw-bold">TIPE MOTOR</label>
                                    <input type="text" name="motor_type" class="form-control mb-3" placeholder="Vario 150 / NMAX / Beat" required>
                                    
                                    <label class="form-label small fw-bold">TAHUN MOTOR</label>
                                    <input type="number" name="motor_year" class="form-control" placeholder="2021" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">PATOKAN LOKASI</label>
                                    <input type="text" name="location_notes" class="form-control mb-3" placeholder="Samping Indomaret / Rumah No. 12" required>
                                    
                                    <label class="form-label small fw-bold">FOTO KONDISI</label>
                                    <input type="file" name="problem_photo" class="form-control mb-3" accept="image/*">
                                    
                                    <label class="form-label small fw-bold">KETERANGAN</label>
                                    <textarea name="problem_description" class="form-control" rows="2" placeholder="Jelaskan kendala motor Anda..."></textarea>
                                </div>
                            </div>
                        </div>

                        <div id="step2" style="display: none;">
                            <div class="bg-light p-4 rounded-4 mb-4 text-center">
                                <p class="mb-1 text-muted fw-bold small">ESTIMASI BIAYA TOTAL</p>
                                <h2 class="fw-bold text-danger mb-0" id="display_total">Rp 0</h2>
                                <small class="text-muted">*Harga sudah termasuk biaya perjalanan GPS</small>
                            </div>
                            <h6 class="fw-bold mb-3 small">METODE PEMBAYARAN</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <input type="radio" class="btn-check" name="payment_method" id="pay_tunai" value="Tunai" checked>
                                    <label class="payment-option-card d-block h-100" for="pay_tunai">
                                        <div class="fw-bold text-success"><i class="bi bi-cash me-2"></i>TUNAI</div>
                                        <small class="text-muted">Bayar setelah selesai.</small>
                                    </label>
                                </div>
                                <div class="col-md-6">
                                    <input type="radio" class="btn-check" name="payment_method" id="pay_nontunai" value="Non-Tunai">
                                    <label class="payment-option-card d-block h-100" for="pay_nontunai">
                                        <div class="fw-bold text-primary"><i class="bi bi-wallet2 me-2"></i>NON-TUNAI</div>
                                        <small class="text-muted">Gopay / Dana / LinkAja.</small>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 px-4 pb-4">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" id="btnBack" style="display: none;" onclick="prevStep()">Kembali</button>
                        <button type="button" class="btn btn-dark rounded-pill px-5 fw-bold" id="btnNext" onclick="nextStep()">Lanjutkan</button>
                        <button type="button" class="btn btn-danger rounded-pill px-5 fw-bold shadow-sm" id="btnSubmit" style="display: none;" onclick="startSearching()">PANGGIL SEKARANG</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Koordinat Bengkel Pusat
        const BENGKEL_LAT = -7.7956; const BENGKEL_LON = 110.3695; 
        var map = L.map('map', {zoomControl: false}).setView([BENGKEL_LAT, BENGKEL_LON], 13);
        var userLat = null, userLon = null, userMarker;
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

        // Tracker GPS Real-time
        if (navigator.geolocation) {
            navigator.geolocation.watchPosition(function(position) {
                userLat = position.coords.latitude; userLon = position.coords.longitude;
                document.getElementById('location-text').innerText = "Lokasi Terdeteksi";
                if (userMarker) { userMarker.setLatLng([userLat, userLon]); } 
                else { map.setView([userLat, userLon], 15); userMarker = L.marker([userLat, userLon]).addTo(map).bindPopup('Anda').openPopup(); }
            }, function(error) {
                console.warn("GPS Belum Aktif!");
            }, { enableHighAccuracy: true });
        }

        function calculateDistance(lat1, lon1, lat2, lon2) {
            var p = 0.017453292519943295; 
            var c = Math.cos;
            var a = 0.5 - c((lat2 - lat1) * p)/2 + c(lat1 * p) * c(lat2 * p) * (1 - c((lon2 - lon1) * p))/2;
            return 12742 * Math.asin(Math.sqrt(a));
        }

        function openOrderModal(serviceName) {
            // Simulasi lokasi jika GPS gagal terdeteksi
            if(!userLat) { 
                userLat = -7.7925; userLon = 110.3658; 
            }
            
            let basePrice = 25000;
            if(serviceName === 'Ganti Aki') basePrice = 50000;
            if(serviceName === 'Emergency Service') basePrice = 75000;

            let distance = calculateDistance(BENGKEL_LAT, BENGKEL_LON, userLat, userLon);
            let travelCost = Math.round(distance * 3000);
            if(travelCost < 10000) travelCost = 10000; 
            
            let total = basePrice + travelCost;
            document.getElementById('service_input').value = serviceName;
            document.getElementById('lat_input').value = userLat;
            document.getElementById('long_input').value = userLon;
            document.getElementById('display_total').innerText = "Rp " + total.toLocaleString('id-ID');
            document.getElementById('total_price_input').value = total;
            new bootstrap.Modal(document.getElementById('orderModal')).show();
        }

        function nextStep() {
            document.getElementById('step1').style.display = 'none';
            document.getElementById('step2').style.display = 'block';
            document.getElementById('btnNext').style.display = 'none';
            document.getElementById('btnBack').style.display = 'inline-block';
            document.getElementById('btnSubmit').style.display = 'inline-block';
            document.getElementById('modalTitle').innerText = 'Rincian Pembayaran';
        }

        function prevStep() {
            document.getElementById('step1').style.display = 'block';
            document.getElementById('step2').style.display = 'none';
            document.getElementById('btnNext').style.display = 'inline-block';
            document.getElementById('btnBack').style.display = 'none';
            document.getElementById('btnSubmit').style.display = 'none';
            document.getElementById('modalTitle').innerText = 'Konfirmasi Kendaraan';
        }

        function startSearching() {
            document.getElementById('searchingOverlay').style.display = 'flex';
            setTimeout(function() { document.getElementById('orderForm').submit(); }, 4000);
        }

        function resetModal() { prevStep(); document.getElementById('orderForm').reset(); }
    </script>
</body>
</html>