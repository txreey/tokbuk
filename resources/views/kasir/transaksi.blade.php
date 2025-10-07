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
                            <button class="btn btn-sm btn-primary btn-add" data-id="{{ $b->id }}"
                                data-judul="{{ $b->judul_buku }}" data-harga="{{ $b->detail->harga ?? 0 }}">
                                🛒 Tambah
                            </button>
                            <div class="qty-control d-none">
                                <button class="btn btn-sm btn-danger btn-minus" data-id="{{ $b->id }}">-</button>
                                <span class="mx-2 qty" id="qty-{{ $b->id }}">0</span>
                                <button class="btn btn-sm btn-success btn-plus" data-id="{{ $b->id }}">+</button>
                            </div>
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

                cart[id] = {
                    judul,
                    harga,
                    qty: 1
                };

                this.classList.add('d-none');
                this.nextElementSibling.classList.remove('d-none');
                document.getElementById('qty-' + id).innerText = 1;

                updateCartUI();
            });
        });

        // Plus
        document.querySelectorAll('.btn-plus').forEach(btn => {
            btn.addEventListener('click', function() {
                let id = this.dataset.id;
                cart[id].qty++;
                document.getElementById('qty-' + id).innerText = cart[id].qty;
                updateCartUI();
            });
        });

        // Minus
        document.querySelectorAll('.btn-minus').forEach(btn => {
            btn.addEventListener('click', function() {
                let id = this.dataset.id;
                cart[id].qty--;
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

        // Checkout pakai SweetAlert
        document.getElementById('cartAlert').addEventListener('click', async function() {
            if (Object.keys(cart).length === 0) return;

            if (!confirm("Yakin ingin checkout dan cetak struk?")) return;

            try {
                const response = await fetch("{{ route('kasir.checkout') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        cart: cart
                    })
                });

                const data = await response.json();

                if (data.success) {
                    // update stok di UI (realtime)
                    data.updated.forEach(item => {
                        const card = document.querySelector(`[data-id='${item.id}']`);
                        if (card) {
                            const stokEl = card.closest('.book-card').querySelector(
                                '.card-text:last-child');
                            stokEl.innerHTML = `<strong>Stok:</strong> ${item.stok}`;
                        }
                    });

                    alert("Transaksi berhasil! Stok diperbarui otomatis ✅");
                    window.location.href = data.redirect;
                } else {
                    alert("Gagal checkout: " + (data.message || 'Terjadi kesalahan'));
                }
            } catch (error) {
                alert("Error: " + error.message);
            }
        });
    </script>
@endsection
