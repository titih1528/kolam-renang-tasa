<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Kolam Renang TASA</title>
    @if (file_exists(public_path('Bootstrap/css/bootstrap.min.css')))
        <link href="{{ asset('Bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @endif
    <style>
        body { background: linear-gradient(rgba(0,123,255,.75), rgba(0,86,179,.85)), url('{{ asset('img/taman-area-kolam.jpg') }}') center/cover; min-height: 100vh; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center">
    <div class="card shadow border-0 rounded-4" style="width: 100%; max-width: 410px;">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <img src="{{ asset('img/logotasa.png') }}" alt="Logo TASA" height="60" class="mb-2">
                <h4 class="fw-bold text-primary mb-0">Login Admin</h4>
                <small class="text-muted">Kolam Renang TASA</small>
            </div>

            @if (session('success'))
                <div class="alert alert-success py-2">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger py-2">{{ session('error') }}</div>
            @endif

            <form action="{{ route('login.proses') }}" method="POST" novalidate>
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror" placeholder="Masukkan email" autofocus>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan password">
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-bold">Login</button>
            </form>

            <div class="text-center mt-3">
                <a href="{{ route('home') }}" class="small text-decoration-none">&larr; Kembali ke website</a>
            </div>
        </div>
    </div>
</body>
</html>
