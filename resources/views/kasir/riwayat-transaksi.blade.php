@extends('kasir.layouts.app')

@section('content')
<div class="content">
    <h2 class="mb-3">📊 Riwayat Transaksi</h2>

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark text-center">
            <tr>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th>Item</th>
                <th>Total Belanja</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($riwayat as $r)
            <tr class="text-center">
                <td>{{ \Carbon\Carbon::parse($r->tanggal)->format('d-m-Y H:i') }}</td>
                <td>{{ $r->kasir->name ?? '-' }}</td>
                <td>{{ $r->total_item }}</td>
                <td>Rp{{ number_format($r->total_belanja, 0, ',', '.') }}</td>
                <td>
                    <button class="btn btn-sm btn-info btn-detail" 
                        data-id="{{ $r->id }}">Detail</button>
                    <a href="{{ route('kasir.struk', $r->id) }}" 
                        class="btn btn-sm btn-primary">Struk</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <hr>

    {{-- TOTAL KESELURUHAN --}}
    <div class="text-end">
        <h5>Total Penjualan: <strong>Rp{{ number_format($total_penjualan, 0, ',', '.') }}</strong></h5>
    </div>
</div>

<!-- Modal Detail Transaksi -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content shadow-lg">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title" id="detailModalLabel">📖 Detail Transaksi</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="loadingSpinner" class="text-center py-4" style="display: none;">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
          <p class="mt-2">Memuat detail transaksi...</p>
        </div>

        <div id="detailContent" style="display: none;">
          <table class="table table-bordered text-center">
            <thead class="table-secondary">
              <tr>
                <th>Judul Buku</th>
                <th>Harga Satuan</th>
                <th>Qty</th>
                <th>Subtotal</th>
              </tr>
            </thead>
            <tbody id="detailTableBody"></tbody>
          </table>
          <div class="text-end mt-3">
              <h6><strong>Total Belanja:</strong> <span id="modalTotalBelanja"></span></h6>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = new bootstrap.Modal(document.getElementById('detailModal'));
    const spinner = document.getElementById('loadingSpinner');
    const content = document.getElementById('detailContent');
    const tbody = document.getElementById('detailTableBody');
    const totalDisplay = document.getElementById('modalTotalBelanja');

    document.querySelectorAll('.btn-detail').forEach(btn => {
        btn.addEventListener('click', async function () {
            const id = this.dataset.id;

            // Reset isi modal dulu
            tbody.innerHTML = '';
            content.style.display = 'none';
            spinner.style.display = 'block';
            modal.show();

            try {
                const response = await fetch(`/kasir/transaksi/${id}/detail`);
                const data = await response.json();

                if (data.success) {
                    let total = 0;
                    data.details.forEach(item => {
                        const subtotal = item.qty * item.harga;
                        total += subtotal;

                        tbody.innerHTML += `
                            <tr>
                                <td>${item.judul_buku}</td>
                                <td>Rp${item.harga.toLocaleString()}</td>
                                <td>${item.qty}</td>
                                <td>Rp${subtotal.toLocaleString()}</td>
                            </tr>
                        `;
                    });

                    totalDisplay.innerText = 'Rp' + total.toLocaleString();

                    // Setelah data masuk, tampilkan isi dan sembunyikan spinner
                    spinner.style.display = 'none';
                    content.style.display = 'block';
                } else {
                    spinner.innerHTML = `<p class="text-danger">Gagal memuat detail transaksi.</p>`;
                }
            } catch (err) {
                console.error(err);
                spinner.innerHTML = `<p class="text-danger">Terjadi kesalahan saat mengambil data.</p>`;
            }
        });
    });
});
</script>
@endsection