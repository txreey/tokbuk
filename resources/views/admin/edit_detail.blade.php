@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h2>Edit Detail Buku</h2>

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

    <form action="{{ route('admin.updateDetail', $detail->id) }}" method="POST" class="form">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="id_buku">Judul Buku</label>
            <select name="id_buku" id="id_buku" required>
                @foreach($buku as $b)
                    <option value="{{ $b->id }}" {{ $b->id == $detail->id_buku ? 'selected' : '' }}>
                        {{ $b->judul_buku }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="stok">Stok</label>
            <input type="number" name="stok" id="stok" value="{{ $detail->stok }}" required min="0">
        </div>

        <div class="form-group">
            <label for="harga">Harga</label>
            <input type="number" step="0.01" name="harga" id="harga" value="{{ $detail->harga }}" required min="0">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-save">Update</button>
            <a href="{{ route('admin.detail') }}" class="btn btn-cancel">Batal</a>
        </div>
    </form>
</div>
@endsection
