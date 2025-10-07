@extends('kasir.layouts.app')

@section('content')
<div class="content">

    {{-- ================= STRUK ================= --}}
    <div id="print-area" class="card p-3 shadow" style="max-width:400px;margin:auto;font-family:monospace">
        {{-- Header toko --}}
        <div class="text-center mb-2">
            <h5 class="fw-bold">TOKBUK TXREEY</h5>
            <p>Jl. Raya Warung Kadu</p>
        </div>
        <hr>

        {{-- Info Kasir & Transaksi --}}
        <p><strong>Kasir:</strong> {{ $transaksi->kasir->name ?? '-' }}</p>
        <p><strong>Email:</strong> {{ $transaksi->kasir->email ?? '-' }}</p>
        <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d-m-Y H:i') }}</p>
        <hr>

        {{-- Daftar Buku --}}
        <table class="table table-sm mb-2">
            <thead class="text-center border-bottom">
                <tr>
                    <th style="width:40%">Buku</th>
                    <th style="width:15%">Qty</th>
                    <th style="width:20%">Harga</th>
                    <th style="width:25%">Sub</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksi->detail as $d)
                    <tr>
                        <td>{{ $d->buku->judul_buku ?? '-' }}</td>
                        <td>x{{ $d->qty }}</td>
                        <td>Rp{{ number_format($d->harga, 0, ',', '.') }}</td>
                        <td>Rp{{ number_format($d->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Tidak ada item</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <hr>

        {{-- Total --}}
        <p><strong>Total Item:</strong> {{ $transaksi->total_item }}</p>
        <p><strong>Total Belanja:</strong> Rp{{ number_format($transaksi->total_belanja, 0, ',', '.') }}</p>
        <hr>

        {{-- Footer --}}
        <div class="text-center mt-3">
            <p>-- Terima Kasih --<br>Belanja di TokBuk Txreey lagi ya 🙌</p>
        </div>
    </div>

    {{-- ================= Tombol ================= --}}
    <div class="mt-3 text-center">
        <a href="{{ route('kasir.transaksi') }}" class="btn btn-secondary">
            ⬅ Kembali ke Transaksi
        </a>
        <button id="btnPrint" class="btn btn-success">
            🖨 Cetak Struk
        </button>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('btnPrint').addEventListener('click', function() {
    // buat biar yang ke-print cuma struknya aja
    const printContent = document.getElementById('print-area').innerHTML;
    const original = document.body.innerHTML;
    document.body.innerHTML = printContent;
    window.print();
    document.body.innerHTML = original;
});

// auto popup cetak setelah checkout
window.addEventListener('load', () => {
    // kalau baru selesai transaksi, otomatis buka print
    if (performance.getEntriesByType("navigation")[0].type === "navigate") {
        setTimeout(() => {
            window.print();
        }, 1000);
    }
});
</script>
@endsection
