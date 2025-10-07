@extends('admin.layouts.app')

@section('content')
    <div class="container mt-4">
        <h2 class="mb-4">Daftar Detail Buku</h2>

        {{-- Notifikasi sukses --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ route('admin.createDetail') }}" class="btn btn-primary mb-3">+ Tambah Detail</a>

        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Judul Buku</th>
                    <th>Stok</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($detail as $d)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $d->buku->judul_buku ?? '-' }}</td>
                        <td>{{ $d->stok }}</td>
                        <td>Rp {{ number_format($d->harga, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('admin.editDetail', $d->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('admin.destroyDetail', $d->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus detail ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada data detail buku</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <!-- Pagination -->
        <div class="pagination">
            {{ $detail->links() }}
        </div>

    </div>
@endsection
