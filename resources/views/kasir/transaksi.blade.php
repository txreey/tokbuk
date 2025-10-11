@extends('kasir.layouts.app')

@section('content')
    <div class="content">
        <h2 class="mb-3">Halaman Transaksi</h2>

        {{-- Filter & Search --}}
        <div class="d-flex mb-3">
            <select id="filterKategori" class="form-select me-2" style="width:200px">
                <option value="">Semua Kategori</option>
                @foreach ($kategori as $kat)
                    <option value="{{ $kat->id }}">{{ $kat->kategori }}</option>
                @endforeach
            </select>
            <input type="text" id="searchInput" class="form-control" placeholder="Cari buku...">
        </div>

        {{-- Grid Buku --}}
        <div class="row" id="bookContainer">
            @foreach ($buku as $b)
                <div class="col-md-3 mb-4 book-card" data-id="{{ $b->id }}" data-kategori="{{ $b->kategori_id }}"
                    data-judul="{{ strtolower($b->judul_buku) }}">
                    <div class="card h-100 shadow-sm">
                        <img src="{{ $b->cover ? asset('storage/' . $b->cover) : 'https://via.placeholder.com/200' }}"
                            class="card-img-top" style="height:200px;object-fit:cover;">
                        <div class="card-body">
                            <h5 class="card-title">{{ $b->judul_buku }}</h5>
                            <p class="card-text mb-1"><strong>Kategori:</strong> {{ $b->Tbkategori->kategori ?? '-' }}</p>
                            <p class="card-text mb-1"><strong>Pengarang:</strong> {{ $b->pengarang }}</p>
                            <p class="card-text mb-1"><strong>Harga:</strong>
                                Rp{{ number_format($b->detail->harga ?? 0, 0, ',', '.') }}</p>
                            <p class="card-text stok-display"><strong>Stok:</strong> {{ $b->detail->stok ?? 0 }}</p>
                        </div>
                        <div class="card-footer text-center">
                            {{-- tambahkan kondisi stok --}}
                            @if (($b->detail->stok ?? 0) > 0)
                                <button class="btn btn-sm btn-primary btn-add" data-id="{{ $b->id }}"
                                    data-judul="{{ $b->judul_buku }}" data-harga="{{ $b->detail->harga ?? 0 }}">
                                    🛒 Tambah
                                </button>
                                <div class="qty-control d-none">
                                    <button class="btn btn-sm btn-danger btn-minus"
                                        data-id="{{ $b->id }}">-</button>
                                    <span class="mx-2 qty" id="qty-{{ $b->id }}">0</span>
                                    <button class="btn btn-sm btn-success btn-plus"
                                        data-id="{{ $b->id }}">+</button>
                                </div>
                            @else
                                <button class="btn btn-sm btn-secondary" disabled>❌ Habis</button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach

        </div>

        {{-- Floating Cart Button --}}
        <div id="cartAlert"
            class="btn btn-success position-fixed bottom-0 end-0 m-4 d-none shadow-lg rounded-pill px-4 py-3">
            🛍️ <strong><span id="cartTotal">0</span> item</strong> |
            <span id="cartPrice">Rp0</span>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        let cart = {};
        let originalStok = {}; // stok awal tiap buku

        // Simpan stok awal
        document.querySelectorAll('.book-card').forEach(card => {
            const id = card.dataset.id;
            const stokText = card.querySelector('.stok-display').textContent.replace(/\D/g, '');
            originalStok[id] = parseInt(stokText);
        });

        function updateCartUI() {
            let totalQty = 0;
            let totalHarga = 0;

            Object.values(cart).forEach(item => {
                totalQty += item.qty;
                totalHarga += item.qty * item.harga;
            });

            const alertBox = document.getElementById('cartAlert');
            if (totalQty > 0) {
                alertBox.classList.remove('d-none');
                document.getElementById('cartTotal').innerText = totalQty;
                document.getElementById('cartPrice').innerText = "Rp" + totalHarga.toLocaleString();
            } else {
                alertBox.classList.add('d-none');
            }
        }

        // Tambah ke keranjang
        document.querySelectorAll('.btn-add').forEach(btn => {
            btn.addEventListener('click', function() {
                let id = this.dataset.id;
                let judul = this.dataset.judul;
                let harga = parseInt(this.dataset.harga);

                const stokEl = this.closest('.book-card').querySelector('.stok-display');
                let stokNow = parseInt(stokEl.textContent.replace(/\D/g, ''));

                if (stokNow <= 0) {
                    alert("Stok habis!");
                    return;
                }

                cart[id] = {
                    judul,
                    harga,
                    qty: 1
                };
                stokNow -= 1;
                stokEl.innerHTML = `<strong>Stok:</strong> ${stokNow}`;

                this.classList.add('d-none');
                this.nextElementSibling.classList.remove('d-none');
                document.getElementById('qty-' + id).innerText = 1;

                updateCartUI();
            });
        });

        // Tombol plus
        document.querySelectorAll('.btn-plus').forEach(btn => {
            btn.addEventListener('click', function() {
                let id = this.dataset.id;
                const card = this.closest('.book-card');
                const stokEl = card.querySelector('.stok-display');
                let stokNow = parseInt(stokEl.textContent.replace(/\D/g, ''));

                if (stokNow <= 0) {
                    alert("Stok sudah habis!");
                    return;
                }

                cart[id].qty++;
                stokNow -= 1;
                stokEl.innerHTML = `<strong>Stok:</strong> ${stokNow}`;
                document.getElementById('qty-' + id).innerText = cart[id].qty;
                updateCartUI();
            });
        });

        // Tombol minus
        document.querySelectorAll('.btn-minus').forEach(btn => {
            btn.addEventListener('click', function() {
                let id = this.dataset.id;
                const card = this.closest('.book-card');
                const stokEl = card.querySelector('.stok-display');
                let stokNow = parseInt(stokEl.textContent.replace(/\D/g, ''));

                cart[id].qty--;
                stokNow += 1;
                stokEl.innerHTML = `<strong>Stok:</strong> ${stokNow}`;

                if (cart[id].qty <= 0) {
                    delete cart[id];
                    this.parentElement.classList.add('d-none');
                    this.parentElement.previousElementSibling.classList.remove('d-none');
                } else {
                    document.getElementById('qty-' + id).innerText = cart[id].qty;
                }

                updateCartUI();
            });
        });

        // Filter kategori
        document.getElementById('filterKategori').addEventListener('change', function() {
            let val = this.value;
            document.querySelectorAll('.book-card').forEach(card => {
                card.style.display = (val === "" || card.dataset.kategori === val) ? "" : "none";
            });
        });

        // Search
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let keyword = this.value.toLowerCase();
            document.querySelectorAll('.book-card').forEach(card => {
                let judul = card.dataset.judul;
                card.style.display = judul.includes(keyword) ? "" : "none";
            });
        });

        // Popup modal keranjang
// Popup modal keranjang
document.getElementById('cartAlert').addEventListener('click', function() {
    if (Object.keys(cart).length === 0) return;

    const totalBayar = Object.values(cart).reduce((a, b) => a + b.harga * b.qty, 0);

    let html = `
        <table class="table table-bordered">
            <thead><tr><th>Buku</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr></thead>
            <tbody>
                ${Object.entries(cart).map(([id, item]) => `
                    <tr>
                        <td>${item.judul}</td>
                        <td>${item.qty}</td>
                        <td>Rp${item.harga.toLocaleString()}</td>
                        <td>Rp${(item.qty * item.harga).toLocaleString()}</td>
                    </tr>
                `).join('')}
            </tbody>
        </table>

        <div class="mt-3">
            <label class="fw-bold">Total Bayar:</label>
            <input type="text" id="totalBayar" class="form-control mb-3" readonly 
                   value="Rp${totalBayar.toLocaleString('id-ID')}">

            <label class="fw-bold">Metode Pembayaran:</label>
            <select id="metodePembayaran" class="form-select mb-3">
                <option value="" disabled selected>-- Pilih Metode --</option>
                <option value="cash">Cash</option>
                <option value="cashless">Cashless</option>
            </select>

            <div id="cashSection" style="display:none;">
                <label>Uang Pembeli:</label>
                <input type="number" id="uangPembeli" class="form-control mb-2" placeholder="Masukkan nominal">
                <label>Diskon (opsional):</label>
                <input type="number" id="diskon" class="form-control mb-2" placeholder="0">
                <label>Kembalian:</label>
                <input type="text" id="kembalian" class="form-control mb-3" readonly>
            </div>
        </div>
    `;

    Swal.fire({
        title: '🛒 Keranjang Belanja',
        html: html,
        showCancelButton: true,
        confirmButtonText: '🧾 Cetak Struk',
        cancelButtonText: '❌ Batal',
        showDenyButton: true,
        denyButtonText: '➕ Tambah Barang',
        width: 700,
        didOpen: () => {
            const metode = document.getElementById('metodePembayaran');
            const cashSection = document.getElementById('cashSection');
            const uangEl = document.getElementById('uangPembeli');
            const diskonEl = document.getElementById('diskon');
            const kembaliEl = document.getElementById('kembalian');
            const confirmBtn = Swal.getConfirmButton();

            confirmBtn.disabled = true; // awalnya disable

            metode.addEventListener('change', () => {
                if (metode.value === 'cash') {
                    cashSection.style.display = 'block';
                    confirmBtn.disabled = true;
                } else {
                    cashSection.style.display = 'none';
                    confirmBtn.disabled = false;
                }
            });

            function hitungKembalian() {
                const uang = parseInt(uangEl.value) || 0;
                const diskon = parseInt(diskonEl.value) || 0;
                const total = totalBayar - diskon;
                const kembali = uang - total;

                if (uang >= total) {
                    kembaliEl.value = "Rp" + kembali.toLocaleString('id-ID');
                    confirmBtn.disabled = false;
                } else {
                    kembaliEl.value = "Uang kurang";
                    confirmBtn.disabled = true;
                }
            }

            uangEl?.addEventListener('input', hitungKembalian);
            diskonEl?.addEventListener('input', hitungKembalian);
        }
    }).then(async (result) => {
        if (result.isDenied) {
            Swal.close();
            return;
        }

        if (result.isDismissed) {
            // 🔁 kembalikan stok ke awal
            document.querySelectorAll('.book-card').forEach(card => {
                const id = card.dataset.id;
                const stokEl = card.querySelector('.stok-display');
                if (originalStok[id] !== undefined) {
                    stokEl.innerHTML = `<strong>Stok:</strong> ${originalStok[id]}`;
                }

                const btnAdd = card.querySelector('.btn-add');
                const qtyControl = card.querySelector('.qty-control');
                if (btnAdd && qtyControl) {
                    btnAdd.classList.remove('d-none');
                    qtyControl.classList.add('d-none');
                }
            });

            cart = {};
            updateCartUI();

            Swal.fire({
                icon: 'info',
                title: 'Transaksi Dibatalkan',
                text: 'Keranjang dan stok dikembalikan 🧹',
                timer: 2000,
                showConfirmButton: false
            });
            return;
        }

        if (result.isConfirmed) {
            // kirim ke server
            try {
                const response = await fetch("{{ route('kasir.checkout') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ cart })
                });

                const data = await response.json();

                if (data.success) {
                    Swal.fire('Berhasil!', 'Transaksi disimpan & struk siap dicetak ✅', 'success');
                    window.location.href = data.redirect;
                } else {
                    Swal.fire('Gagal', data.message || 'Terjadi kesalahan', 'error');
                }
            } catch (error) {
                Swal.fire('Error', error.message, 'error');
            }
        }
    });
});

    </script>
@endsection
