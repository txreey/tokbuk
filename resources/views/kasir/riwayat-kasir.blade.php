@extends('kasir.layouts.app')

@section('content')
<div class="content">
    <h2 class="mb-3">👨‍💼 Riwayat Kasir</h2>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Tanggal</th>
                <th>Nama Kasir</th>
                <th>Total Transaksi</th>
                <th>Total Item Terjual</th>
                <th>Total Penjualan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kasirData as $data)
            <tr>
                <td>{{ \Carbon\Carbon::parse($data->tanggal)->format('d-m-Y') }}</td>
                <td>{{ $data->kasir->name ?? '-' }}</td>
                <td>{{ $data->total_transaksi }}</td>
                <td>{{ $data->total_item }}</td>
                <td>Rp{{ number_format($data->total_belanja, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
