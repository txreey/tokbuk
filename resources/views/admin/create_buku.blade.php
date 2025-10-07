@extends('admin.layouts.app')

@section('content')
            <div class="navbar">
                <h2>Tambah Buku</h2>
            </div>

            <div class="content">
                @if ($errors->any())
                    <div class="alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.buku.store') }}" method="POST" enctype="multipart/form-data"
                    class="form-buku">
                    @csrf
                    {{-- <label>Kode Buku</label>
                    <input type="text" name="kode_buku" value="{{ old('kode_buku') }}" required> --}}

                    <label>Judul Buku</label>
                    <input type="text" name="judul_buku" value="{{ old('judul_buku') }}" required>

                    <label>Penerbit</label>
                    <input type="text" name="penerbit" value="{{ old('penerbit') }}" required>

                    <label>Pengarang</label>
                    <input type="text" name="pengarang" value="{{ old('pengarang') }}" required>

                    <label>Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit') }}" required>

                    <label>Cover (opsional)</label>
                    <input type="file" name="cover" accept="image/*">

                    <label for="kategori">Kategori</label>
                    <select id="kategori" name="kategori_id" required>
                        <option value="" hidden>Pilih Kategori</option>
                        @foreach ($kategori_buku as $kategori)
                            <option value="{{ $kategori->id }}"
                                {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->kategori }}</option>
                        @endforeach
                    </select>

                    <button type="submit" class="btn-save">Simpan Buku</button>
                    <a href="{{ route('admin.buku') }}" class="btn-cancel">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
@endsection
