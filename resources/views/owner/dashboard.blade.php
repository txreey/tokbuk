<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dashboard Owner</title>
    <link rel="stylesheet" href="{{ asset('css/Owner.css') }}">
</head>
<body>
    <!-- Navbar -->
    <div class="navbar">
        <div>Owner Toko Buku</div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
        <a href="{{ route('owner') }}">Dashboard</a>
        <a href="#">Laporan Penjualan</a>
        <a href="#">Statistik</a>
    </div>

    <!-- Content -->
    <div class="content">
        <h2>Selamat datang, {{ ucfirst(Auth::user()->role) }} {{ Auth::user()->name }}</h2>
        <h3>Daftar Buku</h3>
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Penerbit</th>
                    <th>Pengarang</th>
                    <th>Tahun Terbit</th>
                    <th>Cover</th>
                </tr>
            </thead>
            <tbody>
                @foreach($buku as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->kode_buku }}</td>
                    <td>{{ $item->judul_buku }}</td>
                    <td>{{ $item->penerbit }}</td>
                    <td>{{ $item->pengarang }}</td>
                    <td>{{ $item->tahun_terbit }}</td>
                    <td>
                        @if($item->cover)
                            <img src="{{ asset('storage/'.$item->cover) }}" width="60">
                        @else
                            Tidak ada cover
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
