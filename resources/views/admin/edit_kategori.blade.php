@extends('admin.layouts.app')

@section('content')
<!-- Main content -->
<div class="main">
    <div class="navbar">
        <h2>Edit Kategori</h2>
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

        <form action="{{ route('admin.update_kategori', $kategori->id) }}" method="POST" class="form">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="kategori">Kategori</label>
                <input type="text" id="kategori" name="kategori" value="{{ old('kategori', $kategori->kategori) }}" required>
            </div>

            <div class="form-group">
                <label for="jenis">Jenis</label>
                <input type="text" id="jenis" name="jenis" value="{{ old('jenis', $kategori->jenis) }}" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-save">Update Kategori</button>
                <a href="{{ route('admin.kategori') }}" class="btn-cancel">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
