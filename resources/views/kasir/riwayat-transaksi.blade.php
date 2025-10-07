@extends('kasir.layouts.app')

@section('content')
<div class="content">
    <h2 class="mb-3">📊 Riwayat Transaksi</h2>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th>Item</th>
                <th>Total Belanja</th>
                <th>Total Laba</th>
                <th>Detail</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($riwayat as $r)
            <tr>
                <td>{{ \Carbon\Carbon::parse($r->tanggal)->format('d-m-Y H:i') }}</td>
                <td>{{ $r->kasir->name ?? '-' }}</td>
                <td>{{ $r->total_item }}</td>
                <td>Rp{{ number_format($r->total_belanja, 0, ',', '.') }}</td>
                <td>Rp{{ number_format($r->total_laba, 0, ',', '.') }}</td>
                <td><a href="{{ route('kasir.struk', $r->id) }}" class="btn btn-sm btn-primary">Lihat Struk</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <hr>

    {{-- TOTAL KESELURUHAN --}}
    <div class="text-end">
        <h5>Total Penjualan: <strong>Rp{{ number_format($total_penjualan, 0, ',', '.') }}</strong></h5>
        <h5>Total Laba Bersih: <strong>Rp{{ number_format($total_laba, 0, ',', '.') }}</strong></h5>
    </div>
</div>
@endsection
