<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lacak Status - MotoHelp</title>
    <link href="https:
    <link rel="stylesheet" href="https:
    <link rel="stylesheet" href="https:
    <link rel="stylesheet" href="https:
    
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; overflow: hidden; }
        
       
        .sidebar { height: 100vh; background: #000; color: white; position: fixed; width: 250px; padding-top: 20px; z-index: 1001; }
        .nav-link { color: #adb5bd; padding: 12px 20px; text-decoration: none; display: block; }
        .nav-link.active { background: #333; color: white; border-radius: 5px; }

       
        .main-content { margin-left: 250px; height: 100vh; position: relative; display: flex; align-items: center; justify-content: center; }
        #map_track { position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 1; }

       
        .floating-card {
            position: relative; z-index: 1000;
            width: 100%; max-width: 480px;
            background: white; border-radius: 25px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            padding: 30px; margin: 20px;
            text-align: center;
        }

        .star-rating { font-size: 2.5rem; color: #ddd; cursor: pointer; transition: 0.2s; }
        .star-rating i.active { color: #ffc107; }
        .progress { height: 12px; border-radius: 10px; margin: 20px 0; }
        .btn-kirim { background: #000; color: #fff; border-radius: 12px; font-weight: bold; padding: 12px; width: 100%; border: none; }
        .animate-pulse { animation: pulse 2s infinite; }
        @keyframes pulse { 0% { opacity: 1; } 50% { opacity: 0.4; } 100% { opacity: 1; } }
    </style>
</head>
<body>

    <div class="sidebar shadow d-none d-lg-block">
        <div class="px-4 mb-5"><h3 class="fw-bold text-white">MotoHelp</h3></div>
        <nav class="nav flex-column px-3">
            <a class="nav-link mb-2" href="{{ route('dashboard') }}"><i class="bi bi-house-door me-2"></i> Home</a>
            <a class="nav-link active mb-2" href="#"><i class="bi bi-geo-alt me-2"></i> Lacak Status</a>
            <hr class="border-secondary">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-link nav-link text-danger border-0 w-100 text-start">
                    <i class="bi bi-box-arrow-right me-2"></i> Keluar
                </button>
            </form>
        </nav>
    </div>

    <div class="main-content">
        <div id="map_track"></div>

        <div class="floating-card animate__animated animate__fadeInUp">
            
            {{-- BAGIAN 1: JIKA PESANAN MASIH BERJALAN --}}
            @if($order->status != 'completed')
                
                @if($order->montir)
                    {{-- Tampilan Saat Montir Sudah Ada --}}
                    <div class="mb-4 text-start">
                        <div class="d-flex align-items-center mb-3">
                            <img src="https:
                            <div>
                                <h5 class="fw-bold mb-0">{{ $order->montir->name }}</h5>
                                <small class="text-success fw-bold">
                                    <i class="bi bi-bicycle me-1 animate-pulse"></i> 
                                    {{ Auth::user()->role == 'montir' ? 'Tugas Sedang Berlangsung' : 'Montir Sedang OTW' }}
                                </small>
                            </div>
                        </div>
                        
                        <div id="distance-info" class="mb-2 small fw-bold text-muted text-uppercase">
                            <i class="bi bi-geo-alt-fill text-danger"></i> Menghitung jarak...
                        </div>

                        <div class="progress">
                            <div class="progress-bar bg-primary progress-bar-striped progress-bar-animated" style="width: 75%">
                                {{ $order->status == 'accepted' ? 'PROSES PENANGANAN' : 'OTW LOKASI' }}
                            </div>
                        </div>
                    </div>

                    {{-- Tombol Aksi Sesuai Role --}}
                    @if(Auth::user()->role == 'montir')
                        {{-- Tombol Khusus Montir: Selesaikan Pekerjaan --}}
                        <form action="{{ route('montir.complete_order', $order->id) }}" method="POST" class="mb-3">
                            @csrf
                            <button type="submit" class="btn btn-success w-100 fw-bold py-3 shadow-sm rounded-4">
                                <i class="bi bi-check-circle me-2"></i> SELESAIKAN PEKERJAAN
                            </button>
                        </form>
                    @else
                        {{-- Tombol Khusus Customer: Kontak Montir --}}
                        <div class="d-flex gap-2 mb-3">
                            <a href="https:
                            <a href="tel:{{ $order->montir->phone }}" class="btn btn-outline-danger flex-grow-1 py-2 fw-bold rounded-4"><i class="bi bi-telephone me-2"></i>Telepon</a>
                        </div>
                    @endif

                @else
                    {{-- Tampilan Mencari Montir (Hanya Customer) --}}
                    <div class="py-4">
                        <div class="spinner-border text-danger mb-3" role="status"></div>
                        <h5 class="fw-bold">Mencari Montir...</h5>
                        <p class="text-muted small">Mohon tunggu, kami sedang mencarikan mitra terdekat untuk Anda.</p>
                    </div>
                @endif

                <a href="{{ route('customer.history') }}" class="btn btn-light w-100 border rounded-pill small">Kembali ke Riwayat</a>

            {{-- BAGIAN 2: JIKA PESANAN SUDAH SELESAI --}}
            @else
                <div class="py-2">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                    <h3 class="fw-bold mt-3">Servis Selesai!</h3>
                    
                    @if(Auth::user()->role == 'customer')
                        <p class="text-muted small mb-4">Bagaimana kualitas perbaikan dari <b>{{ $order->montir->name }}</b>?</p>

                        {{-- Form Rating untuk Customer --}}
                        <form action="{{ route('customer.order.rate', $order->id) }}" method="POST">
                            @csrf
                            <div class="star-rating mb-4 d-flex justify-content-center gap-2">
                                <i class="bi bi-star-fill star" data-value="1"></i>
                                <i class="bi bi-star-fill star" data-value="2"></i>
                                <i class="bi bi-star-fill star" data-value="3"></i>
                                <i class="bi bi-star-fill star" data-value="4"></i>
                                <i class="bi bi-star-fill star" data-value="5"></i>
                            </div>
                            <input type="hidden" name="rating" id="rating_input" required>
                            
                            <div class="mb-4 text-start">
                                <label class="form-label small fw-bold">Ulasan Anda (Opsional)</label>
                                <textarea name="review" class="form-control bg-light border-0 rounded-4" rows="3" placeholder="Ceritakan pengalaman servis Anda..."></textarea>
                            </div>
                            <button type="submit" class="btn-kirim shadow">KIRIM ULASAN</button>
                        </form>
                    @else
                        {{-- Tampilan Montir Jika Selesai --}}
                        <p class="text-muted small mb-4">Pekerjaan telah diselesaikan. Terima kasih atas kerja keras Anda!</p>
                        <a href="{{ route('dashboard') }}" class="btn btn-dark w-100 py-2 fw-bold rounded-4">KEMBALI KE DASHBOARD</a>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <script src="https:
    <script>
        
        var custLat = {{ $order->customer_lat }};
        var custLon = {{ $order->customer_long }};
        var mechLat = {{ $order->montir_lat ?? 'null' }};
        var mechLon = {{ $order->montir_long ?? 'null' }};
        var status  = "{{ $order->status }}";

        
        var map = L.map('map_track', { zoomControl: false }).setView([custLat, custLon], 15);
        L.tileLayer('https:

        
        var customerMarker = L.marker([custLat, custLon]).addTo(map)
            .bindPopup('<b>Lokasi Customer</b>').openPopup();

        
        if (mechLat && mechLon && status === 'accepted') {
            var motorIcon = L.icon({
                iconUrl: 'https:
                iconSize: [45, 45],
                iconAnchor: [22, 22]
            });

            var mechanicMarker = L.marker([mechLat, mechLon], {icon: motorIcon}).addTo(map)
                .bindPopup('<b>Lokasi Montir</b>');

            
            function getDistance(lat1, lon1, lat2, lon2) {
                var R = 6371; 
                var dLat = (lat2 - lat1) * Math.PI / 180;
                var dLon = (lon2 - lon1) * Math.PI / 180;
                var a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                        Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                        Math.sin(dLon/2) * Math.sin(dLon/2);
                var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
                return (R * c).toFixed(2);
            }

            var distInfo = document.getElementById('distance-info');
            if(distInfo) {
                var distance = getDistance(custLat, custLon, mechLat, mechLon);
                distInfo.innerHTML = `<i class="bi bi-geo-alt-fill text-danger"></i> Jarak: ${distance} KM`;
            }

            var group = new L.featureGroup([customerMarker, mechanicMarker]);
            map.fitBounds(group.getBounds().pad(0.3));
        }

        
        document.querySelectorAll('.star').forEach(star => {
            star.addEventListener('click', function() {
                let val = this.getAttribute('data-value');
                var input = document.getElementById('rating_input');
                if(input) input.value = val;
                document.querySelectorAll('.star').forEach(s => {
                    s.classList.toggle('active', s.getAttribute('data-value') <= val);
                });
            });
        });

        
        if (status !== 'completed') {
            setTimeout(function(){ 
                window.location.reload(); 
            }, 7000); 
        }
    </script>
</body>
</html>