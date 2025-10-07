@extends('admin.layouts.app')

@section('content')
    <div class="navbar">
        <h2>Tambah Detail Buku</h2>
    </div>

    <div class="content">
        {{-- Error Validation --}}
        @if($errors->any())
            <div class="alert-danger">
                <ul>
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.storeDetail') }}" method="POST" class="form-buku">
            @csrf

            <label for="id_buku">Judul Buku</label>
            <select name="id_buku" id="id_buku" required>
                <option value="" hidden>-- Pilih Buku --</option>
                @foreach($buku as $b)
                    <option value="{{ $b->id }}" {{ old('id_buku') == $b->id ? 'selected' : '' }}>
                        {{ $b->judul_buku }}
                    </option>
                @endforeach
            </select>

            <label for="stok">Stok</label>
            <input type="number" name="stok" id="stok" value="{{ old('stok') }}" placeholder="Jumlah stok" required min="0">

            <label for="harga">Harga</label>
            <input type="number" step="0.01" name="harga" id="harga" value="{{ old('harga') }}" placeholder="Harga buku" required min="0">

            <button type="submit" class="btn-save">Simpan</button>
            <a href="{{ route('admin.detail') }}" class="btn-cancel">Batal</a>
        </form>
    </div>
@endsection
