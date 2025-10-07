@extends('admin.layouts.app') {{-- sesuaikan dengan lokasi layout kamu --}}

@section('content')
    <div class="navbar">
        <h2>Tambah User</h2>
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

        {{-- form tambah user --}}
        <form action="{{ route('admin.store_user') }}" method="POST" class="form-buku">
            @csrf
            <label for="name">Nama</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap" required>

            <label for="email">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>

            <label for="password">Password</label>
            <input type="password" name="password" placeholder="Minimal 6 karakter" required>

            <label for="role">Role</label>
            <select name="role" required>
                <option value="" hidden>Pilih Role</option>
                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="owner" {{ old('role') == 'owner' ? 'selected' : '' }}>Owner</option>
                <option value="kasir" {{ old('role') == 'kasir' ? 'selected' : '' }}>Kasir</option>
            </select>

            <button type="submit" class="btn-save">Simpan</button>
            <a href="{{ route('admin.user') }}" class="btn-cancel">Batal</a>
        </form>
    </div>
@endsection
