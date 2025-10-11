<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>
    <link rel="stylesheet" href="{{ asset('css/admin/admin.css') }}">
    <!-- Bootstrap CSS -->
    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> --}}

    <!-- Optional: Bootstrap JS (kalau butuh komponen interaktif seperti modal, dropdown, carousel) -->
    {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> --}}
</head>

<body>
    <div class="sidebar-custom">
        <div class="logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
            <span>TokBuk Txreey</span>
        </div>

        <a href="{{ route('admin') }}" class="{{ request()->is('admin') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('admin.buku') }}" class="{{ request()->is('admin/buku*') ? 'active' : '' }}">Data Buku</a>
        <a href="{{ route('admin.user') }}" class="{{ request()->is('admin/user*') ? 'active' : '' }}">Data User</a>
        <a href="{{ route('admin.detail') }}" class="{{ request()->is('admin/detail*') ? 'active' : '' }}">Detail</a>
        <a href="{{ route('admin.kategori') }}"
            class="{{ request()->is('admin/kategori*') ? 'active' : '' }}">Kategori</a>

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
</body>

</html>
