@extends('admin.layouts.app')

@section('content')
    <div class="navbar">
        <h2>Manajemen Kategori</h2>
        <div class="search-box">
            <form action="{{ route('admin.buku') }}" method="GET">
                <input type="text" name="keyword" placeholder="Cari buku..." value="{{ request('keyword') }}">
                <button type="submit">Cari</button>
            </form>
        </div><br><br>
    </div>
    <div class="content">
        <div class="table-header">
            <a href="{{ route('admin.create_kategori') }}" class="btn-add">+ Tambah Kategori</a>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kategori</th>
                    <th>Jenis</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($kategori as $index => $item)
                    <tr>
                        <td>{{ $kategori->firstItem() + $index }}</td>
                        <td>{{ $item->kategori }}</td>
                        <td>{{ $item->jenis }}</td>
                        <td>
                            <a href="{{ route('admin.edit_kategori', $item->id) }}" class="btn-edit">Edit</a>
                            <form action="{{ route('admin.delete_kategori', $item->id) }}" method="POST"
                                style="display:inline-block" onsubmit="return confirm('Yakin mau hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <!-- Pagination -->
        <div class="pagination">
            {{ $kategori->links() }}
        </div>

    </div>
    </body>

    </html>
@endsection
