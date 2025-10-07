@extends('admin.layouts.app')

@section('content')
    <div class="navbar">
        <h2>Manajemen Buku</h2>
        <div class="search-box">
            <form action="{{ route('admin.buku') }}" method="GET">
                <input type="text" name="keyword" placeholder="Cari buku..." value="{{ request('keyword') }}">
                <button type="submit">Cari</button>
            </form>
        </div>
    </div><br><br>

    <div class="content">
        <div class="table-header">
            <a href="{{ route('admin.create_buku') }}" class="btn-add">+ Tambah Buku</a>
        </div><br><br>

        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Penerbit</th>
                    <th>Pengarang</th>
                    <th>Tahun Terbit</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($buku as $index => $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->judul_buku }}</td>
                        <td>{{ $item->penerbit }}</td>
                        <td>{{ $item->pengarang }}</td>
                        <td>{{ $item->tahun_terbit }}</td>
                        <td>
                            <a href="{{ route('admin.buku.edit', $item->id) }}" class="btn-edit">Edit</a>
                            <button type="button" class="btn-detail" onclick="openModal({{ $item->id }})">
                                Rincian
                            </button>
                            <form action="{{ route('admin.buku.destroy', $item->id) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete"
                                    onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <!-- Pagination -->
        <div class="pagination">
            {{ $buku->links() }}
        </div>


        <!-- MODAL RINCIAN -->
        <div id="modalRincian" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeModal()">&times;</span>
                <div id="modal-body"></div>
                {{-- <div class="modal-footer">
                    <button class="btn-cancel" onclick="closeModal()">Tutup</button>
                </div> --}}
            </div>
        </div>
    </div>

    <script>
        function openModal(id) {
            fetch(`/admin/buku/${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('modal-body').innerHTML = `
                <div class="rincian-container">
                    <div>
                        <img src="/storage/${data.cover}" alt="Cover Buku">
                    </div>
                    <div class="rincian-info">
                        <div class="modal-header">
                            <h3>Rincian Buku</h3>
                        </div>
                        <div class="rincian-grid">
                            <div>
                                <p><strong>Kode Buku:</strong> ${data.kode_buku}</p>
                                <p><strong>Judul Buku:</strong> ${data.judul_buku}</p>
                                <p><strong>Penerbit:</strong> ${data.penerbit}</p>
                                <p><strong>Pengarang:</strong> ${data.pengarang}</p>
                                <p><strong>Tahun Terbit:</strong> ${data.tahun_terbit}</p>
                            </div>
                            <div>
                                <p><strong>Kategori:</strong> ${data.kategori}</p>
                                <p><strong>Jenis:</strong> ${data.jenis}</p>
                                <p><strong>Stok:</strong> ${data.stok}</p>
                                <p><strong>Harga:</strong> Rp ${parseInt(data.harga).toLocaleString()}</p>
                            </div>
                        </div>
                    </div>
                </div>
            `;
                    document.getElementById('modalRincian').style.display = "block";
                });

        }

        function closeModal() {
            document.getElementById('modalRincian').style.display = "none";
        } <
        <!-- Pagination -->
        <div class="pagination">
            {{ $buku->links() }}
        </div>
    </script>
@endsection
