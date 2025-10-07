@extends('admin.layouts.app')

@section('content')
    <div class="navbar">
        <h2>Tambah Kategori</h2>
    </div>

    <div class="content">
        {{-- tampilkan error validasi --}}
        @if ($errors->any())
            <div class="alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.kategori.store') }}" method="POST" class="form-buku">
            @csrf
            <label for="kategori">Nama Kategori</label>
            <input type="text" name="kategori" value="{{ old('kategori') }}" placeholder="Nama kategori" required>

            <label for="jenis">Jenis</label>
            <input type="text" name="jenis" value="{{ old('jenis') }}" placeholder="Jenis kategori" required>

            <button type="submit" class="btn-save">Simpan Kategori</button>
            <a href="{{ route('admin.kategori') }}" class="btn-cancel">Batal</a>
        </form>
    </div>
@endsection
