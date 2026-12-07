<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Home') - Kolam Renang TASA</title>

    {{-- Bootstrap CSS: pakai file lokal (public/Bootstrap) kalau ada, kalau belum ada pakai link online --}}
    @if (file_exists(public_path('Bootstrap/css/bootstrap.min.css')))
        <link href="{{ asset('Bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @endif

    {{-- Gaya tambahan TASA (desain lanjutan) --}}
    <link href="{{ asset('css/tasa.css') }}" rel="stylesheet">

    <style>
        .hero-section {
            background: linear-gradient(rgba(0, 123, 255, 0.75), rgba(0, 86, 179, 0.75)), url('{{ asset('img/taman-area-kolam.jpg') }}') center/cover;
            color: white;
        }
        .card-img-top { height: 220px; object-fit: cover; }
        .card-wahana, .feature-box { transition: transform 0.3s ease; }
        .card-wahana:hover, .feature-box:hover { transform: translateY(-5px); }
        .icon-check {
            width: 42px; height: 42px; background-color: #e0e7ff; color: #2563eb;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-weight: bold; flex-shrink: 0;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    @include('partials.header')

    <main class="flex-grow-1">
        @yield('content')
    </main>

    @include('partials.footer')

    {{-- Tombol WhatsApp melayang --}}
    <a href="{{ $profil?->wa_link ?? 'https://wa.me/6281944371997' }}" target="_blank" rel="noopener" class="wa-float" aria-label="Chat WhatsApp">
        <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 3C9 3 3.3 8.7 3.3 15.7c0 2.5.7 4.8 1.9 6.8L3 29l6.7-2.1c1.9 1 4 1.6 6.3 1.6 7 0 12.7-5.7 12.7-12.7S23 3 16 3zm0 23.1c-2 0-3.9-.6-5.5-1.6l-.4-.2-4 1.2 1.3-3.9-.3-.4a10.4 10.4 0 1 1 8.9 4.9zm5.7-7.8c-.3-.2-1.9-.9-2.2-1-.3-.1-.5-.2-.7.2-.2.3-.8 1-1 1.2-.2.2-.4.2-.7.1-.3-.2-1.4-.5-2.6-1.6-1-.9-1.6-1.9-1.8-2.3-.2-.3 0-.5.1-.6l.5-.6c.2-.2.2-.3.3-.5.1-.2.1-.4 0-.6l-1-2.3c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4-.3.3-1.2 1.2-1.2 2.9s1.2 3.4 1.4 3.6c.2.2 2.4 3.7 5.9 5.1.8.3 1.5.5 2 .7.8.3 1.6.2 2.2.1.7-.1 1.9-.8 2.2-1.5.3-.7.3-1.4.2-1.5-.1-.2-.3-.2-.6-.4z"/></svg>
        <span>Chat WhatsApp</span>
    </a>

    {{-- Bootstrap JS --}}
    @if (file_exists(public_path('Bootstrap/js/bootstrap.bundle.min.js')))
        <script src="{{ asset('Bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    @else
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @endif
    @stack('scripts')
</body>
</html>
