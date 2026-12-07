{{-- Tanya jawab pengunjung --}}
@php
    $faq = [
        ['Jam berapa kolam renang TASA buka?', 'Kolam renang TASA buka setiap hari, Senin sampai Minggu, pukul 07.00 - 17.30 WIB.'],
        ['Berapa harga tiket masuknya?', 'Tiket hari biasa (weekday) Rp 20.000 dan tiket hari libur / weekend Rp 25.000. Harga bisa berubah, jadi pastikan dulu lewat WhatsApp.'],
        ['Berapa kedalaman kolamnya, aman untuk anak?', 'Ada dua kolam. Kolam anak-anak sedalam 60 cm, sedangkan kolam remaja dan dewasa landai dari 90 cm hingga 2 meter. Tim life-guard berjaga, dan tersedia sewa ban berenang untuk anak.'],
        ['Apakah ada les renang anak?', 'Ada. Les renang untuk usia 1-10 tahun dengan coach bersertifikasi, satu paket 4 pertemuan (2x seminggu) dengan durasi 60 menit per sesi.'],
        ['Apakah ada kelas hidroterapi?', 'Ada. Kelas pagi untuk umum, kelas khusus perempuan, dan kelas kelompok kecil. Mulai Rp 25.000 per pertemuan.'],
        ['Apakah ada tempat parkir?', 'Ada. Parkir menampung 110 motor dan 50 mobil, diawasi kamera CCTV.'],
        ['Di mana lokasi TASA?', 'Jl. Salak Raya, Pd. Benda, Kec. Pamulang, Kota Tangerang Selatan, Banten 15416.'],
        ['Apakah bisa mengadakan acara di TASA?', 'Bisa. TASA melayani pernikahan konsep garden party, lamaran dan syukuran, kegiatan komunitas, sampai sewa tempat. Hubungi kami untuk detailnya.'],
    ];
@endphp
<section class="container py-5" id="faq">
    <div class="section-head">
        <span class="eyebrow">FAQ</span>
        <h2>Tanya jawab seputar TASA</h2>
        <div class="bar"></div>
    </div>
    <div class="accordion mx-auto" id="faqAccordion" style="max-width: 820px">
        @foreach ($faq as $i => [$tanya, $jawab])
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button {{ $i ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}">
                        {{ $tanya }}
                    </button>
                </h2>
                <div id="faq{{ $i }}" class="accordion-collapse collapse {{ $i ? '' : 'show' }}" data-bs-parent="#faqAccordion">
                    <div class="accordion-body text-secondary">{{ $jawab }}</div>
                </div>
            </div>
        @endforeach
    </div>
</section>
