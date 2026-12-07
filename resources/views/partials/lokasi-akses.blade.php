{{-- Lokasi, jarak, dan parkir --}}
<section class="band-green py-5">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <span class="chip">Lokasi &amp; akses</span>
                <h2 class="fw-bold mb-3">Ruang rekreasi keluarga dan komunitas di titik strategis kota Pamulang</h2>

                <div class="jarak"><span class="km">4 km</span> dari Universitas Pamulang</div>
                <div class="jarak"><span class="km">3 km</span> dari Villa Dago</div>
                <div class="jarak"><span class="km">8 km</span> dari Tol Pamulang</div>

                <div class="park-box mt-3">
                    <div class="fw-bold mb-1">Parkir luas dan aman</div>
                    <div>Kapasitas <strong>110 motor</strong> dan <strong>50 mobil</strong>, diawasi kamera CCTV di setiap area parkir.</div>
                </div>

                <div class="mt-4 d-flex flex-wrap gap-2">
                    <a class="btn btn-light fw-bold" target="_blank" rel="noopener"
                       href="https://www.google.com/maps/search/?api=1&query=Kolam+Renang+TASA+Pamulang">Lihat rute di Google Maps</a>
                    <a class="btn btn-outline-light" href="{{ route('kontak') }}">Hubungi kami</a>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="{{ asset('img/taman-area-kolam.jpg') }}" alt="Area taman dan kolam TASA" class="img-fluid rounded-4 shadow w-100" style="max-height:340px;object-fit:cover">
            </div>
        </div>
    </div>
</section>
