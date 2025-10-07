@extends('admin.layouts.app')

@section('content')
    <div class="navbar">
        <h2>Edit User</h2>
    </div>

    <div class="content">
        {{-- Error Validation --}}
        @if ($errors->any())
            <div class="alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.update_user', $user->id) }}" method="POST" class="form">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nama</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" placeholder="Kosongkan jika tidak diubah">
            </div>

            <div class="form-group">
                <label for="role">Role</label>
                <select name="role" required>
                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="owner" {{ $user->role == 'owner' ? 'selected' : '' }}>Owner</option>
                    <option value="kasir" {{ $user->role == 'kasir' ? 'selected' : '' }}>Kasir</option>
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-save">Update</button>
                <a href="{{ route('admin.user') }}" class="btn-cancel">Kembali</a>
            </div>
        </form>
    </div>
@endsection
