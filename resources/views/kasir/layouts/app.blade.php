<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kasir Dashboard')</title>
    <link rel="stylesheet" href="{{ asset('css/Kasir/kasir.css') }}">
    <link rel="stylesheet" href="{{ asset('css/Kasir/transaksi.css') }}">
    <link rel="stylesheet" href="{{ asset('css/Kasir/checkout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/Kasir/struk.css') }}">

    <!-- Bootstrap JS (penting buat modal!) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Optional: Bootstrap JS (kalau butuh komponen interaktif seperti modal, dropdown, carousel) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <div class="sidebar">
        <div class="logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
            <span>TokBuk Txreey</span>
        </div>

        <a href="{{ route('kasir') }}" class="{{ request()->is('/kasir*') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('kasir.transaksi') }}"
            class="{{ request()->is('/transaksi*') ? 'active' : '' }}">Transaksi</a>
        <li><a href="{{ route('kasir.riwayat') }}">📦 Riwayat Transaksi</a></li>
        <li><a href="{{ route('kasir.riwayatKasir') }}">👨‍💼 Riwayat Kasir</a></li>

        {{-- <a href="{{ route('kasir.laporan') }}" class="{{ request()->is('/laporan*') ? 'active' : '' }}">Laporan</a> --}}

        <div class="logout">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        @yield('content')
    </div>

    <!-- SweetAlert (kalau mau pakai di child view) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Script Bootstrap --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- SweetAlert (kalau mau pakai di child view) --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Tempat Inject Script dari Child View --}}
    @yield('scripts')

</body>

</html>
