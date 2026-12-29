<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') | E-TPP ASN</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<nav class="navbar navbar-expand-md" data-bs-theme="dark">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ route('dashboard') }}">E-TPP ASN</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                aria-controls="menu" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <div class="navbar-nav ms-md-3">
                @foreach ([
                    ['dashboard', 'Dashboard', request()->routeIs('dashboard')],
                    ['pegawai.index', 'Pegawai', request()->routeIs('pegawai.*')],
                    ['parameter.edit', 'Parameter', request()->routeIs('parameter.*')],
                    ['simulasi.create', 'Hitung TPP', request()->routeIs('simulasi.create')],
                    ['simulasi.index', 'Riwayat', request()->routeIs('simulasi.index', 'simulasi.show')],
                ] as [$rute, $label, $aktif])
                    <a @class(['nav-link', 'active' => $aktif]) href="{{ route($rute) }}"
                       @if ($aktif) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </div>
        </div>
    </div>
</nav>

<main class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="m-0">@yield('judul')</h1>
        @yield('aksi')
    </div>

    @if (session('sukses'))
        <div class="alert alert-success" role="status">{{ session('sukses') }}</div>
    @endif

    @yield('isi')

    <p class="redup small mt-4 mb-0">Prototipe untuk simulasi, bukan penetapan pembayaran TPP resmi.</p>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
@stack('skrip')
</body>
</html>
