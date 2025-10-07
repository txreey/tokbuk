@extends('admin.layouts.appDashboard')

@section('content')
    {{-- Navbar --}}
    <div class="navbar bg-dark text-white p-3 mb-4 d-flex justify-content-between">
        <h2>Dashboard</h2>
        <div><span>Hi Admin</span></div>
    </div>

    <div class="container">

        {{-- Summary Cards --}}
        <div class="row mb-4 text-center">
            <div class="col-md-4">
                <div class="summary-card">
                    <h5>Total Users</h5>
                    <h2>{{ $totalUsers }}</h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="summary-card">
                    <h5>Total Buku</h5>
                    <h2>{{ $totalBuku }}</h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="summary-card">
                    <h5>Total Kategori</h5>
                    <h2>{{ $totalKategori }}</h2>
                </div>
            </div>
        </div>

        {{-- Buku Terbaru --}}
        <h3 class="mb-3">Buku Terbaru</h3>
        <div class="row">
            @foreach ($bukuTerbaru as $buku)
                <div class="col-md-3 mb-4">
                    <div class="product-card">
                        <img src="{{ asset('storage/' . $buku->cover) }}" alt="{{ $buku->judul_buku }}">
                        <div class="product-info">
                            <div class="title">{{ $buku->judul_buku }}</div>
                            <div class="author">{{ $buku->pengarang }}</div>
                            <div class="price">Rp{{ number_format($buku->detail->harga ?? 0,0,',','.') }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
