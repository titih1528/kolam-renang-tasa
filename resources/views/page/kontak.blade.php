@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-primary">Hubungi Kami</h2>
        <p class="text-muted">Punya pertanyaan, saran, atau ingin reservasi? Jangan ragu untuk menghubungi kami.</p>
    </div>

    <div class="row g-4 justify-content-center">
        <div class="col-md-5">
            <div class="bg-white p-4 rounded-3 shadow-sm h-100">
                <h4 class="fw-bold text-primary mb-4">Info Kontak</h4>
                <p><strong>WhatsApp:</strong> {{ $profil->telepon ?? '+62 819-4437-1997' }}</p>
                @if (!empty($profil?->email))
                    <p><strong>Email:</strong> {{ $profil->email }}</p>
                @endif
                <p><strong>Instagram:</strong> {{ $profil->instagram ?? '@kolamtasa' }}</p>
                <p><strong>Alamat:</strong> {{ $profil->alamat ?? 'Jl. Salak Raya, Pd. Benda, Kec. Pamulang, Kota Tangerang Selatan, Banten 15416' }}</p>
                <p><strong>Jam Operasional:</strong> {{ $profil->jam_operasional ?? 'Senin-Minggu (07.00-17.30 WIB)' }}</p>
                <a href="{{ $profil?->wa_link ?? 'https://wa.me/6281944371997' }}" target="_blank" rel="noopener" class="btn btn-success fw-bold">Chat WhatsApp</a>
                <a href="https://www.google.com/maps/search/?api=1&query=Kolam+Renang+TASA+Pamulang" target="_blank" rel="noopener" class="btn btn-outline-primary">Buka di Google Maps</a>
            </div>
        </div>
        <div class="col-md-5">
            <div class="bg-white p-4 rounded-3 shadow-sm h-100">
                <h4 class="fw-bold text-primary mb-3">Kirim Pesan</h4>

                @if (session('success'))
                    <div class="alert alert-success mb-3" role="alert">{{ session('success') }}</div>
                @endif

                <form action="{{ route('kontak.kirim') }}" method="POST" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama"
                               value="{{ old('nama') }}" placeholder="Nama kamu">
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="kontak" class="form-label">Email / WhatsApp</label>
                        <input type="text" class="form-control @error('kontak') is-invalid @enderror" id="kontak" name="kontak"
                               value="{{ old('kontak') }}" placeholder="Email atau Nomor WA">
                        @error('kontak') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="pesan" class="form-label">Pesan</label>
                        <textarea class="form-control @error('pesan') is-invalid @enderror" id="pesan" name="pesan" rows="3"
                                  placeholder="Tulis pesan kamu di sini...">{{ old('pesan') }}</textarea>
                        @error('pesan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold">Kirim Pesan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="row justify-content-center mt-4">
        <div class="col-md-10">
            <div class="bg-white p-2 rounded-4 shadow-sm">
                <iframe class="map-frame" title="Peta lokasi Kolam Renang TASA" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                        src="https://www.google.com/maps?q=Kolam+Renang+TASA+Pamulang&output=embed" style="height:360px"></iframe>
            </div>
        </div>
    </div>
</div>
@endsection
