<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Rental Mobil')</title>

    <!-- Bootstrap 5 (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- CSS tambahan (public/css/style.css) -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand navbar-dark bg-rental mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('paket.index') }}">🚘 Rental Mobil</a>

        @auth
            <div class="navbar-nav align-items-center">
                <a class="nav-link {{ request()->routeIs('paket.create') ? 'active' : '' }}"
                   href="{{ route('paket.create') }}">Tambah Paket</a>
                <a class="nav-link {{ request()->routeIs('paket.index') ? 'active' : '' }}"
                   href="{{ route('paket.index') }}">Data Paket</a>

                <span class="navbar-text text-white-50 ms-3 me-2">👤 {{ Auth::user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            </div>
        @endauth
    </div>
</nav>

<div class="container">

    <!-- Pesan sukses dari controller: ->with('success', '...') -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            ✅ {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<footer class="text-center text-muted small py-3">
    &copy; {{ date('Y') }} Rental Mobil &middot; Modul Paket Rental
</footer>

<!-- Bootstrap JS (CDN) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
