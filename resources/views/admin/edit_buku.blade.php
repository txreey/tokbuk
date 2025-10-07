@extends('admin.layouts.app')

@section('content')
<div class="navbar">
    <h2>Edit Buku</h2>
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

    <form action="{{ route('admin.buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data" class="form-buku">
        @csrf
        @method('PUT')

        {{-- kode buku tampil tapi tidak bisa diubah --}}
        <label for="kode_buku">Kode Buku</label>
        <input type="text" id="kode_buku" name="kode_buku" 
               value="{{ old('kode_buku', $buku->kode_buku) }}" readonly>

        <label for="judul_buku">Judul Buku</label>
        <input type="text" id="judul_buku" name="judul_buku" 
               value="{{ old('judul_buku', $buku->judul_buku) }}" required>

        <label for="penerbit">Penerbit</label>
        <input type="text" id="penerbit" name="penerbit" 
               value="{{ old('penerbit', $buku->penerbit) }}" required>

        <label for="pengarang">Pengarang</label>
        <input type="text" id="pengarang" name="pengarang" 
               value="{{ old('pengarang', $buku->pengarang) }}" required>

        <label for="tahun_terbit">Tahun Terbit</label>
        <input type="number" id="tahun_terbit" name="tahun_terbit" 
               value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" required>

        <label for="cover">Cover (opsional)</label>
        @if ($buku->cover)
            <div style="margin-bottom:10px;">
                <img src="{{ asset('storage/'.$buku->cover) }}" width="100" alt="cover lama">
            </div>
        @endif
        <input type="file" id="cover" name="cover" accept="image/*">

        <label for="kategori">Kategori</label>
        <select id="kategori" name="kategori_id" required>
            <option value="" hidden>Pilih Kategori</option>
            @foreach ($kategori as $kat)
                <option value="{{ $kat->id }}" 
                    {{ old('kategori_id', $buku->kategori_id) == $kat->id ? 'selected' : '' }}>
                    {{ $kat->kategori }}
                </option>
            @endforeach
        </select>

        <div class="form-actions" style="margin-top:15px;">
            <button type="submit" class="btn-save">Update Buku</button>
            <a href="{{ route('admin.buku') }}" class="btn-cancel">Batal</a>
        </div>
    </form>
</div>
@endsection
