@extends('kasir.layouts.app')
@section('content')
    <!-- Content -->
    <div class="content">
        <h2>Selamat datang, {{ ucfirst(Auth::user()->role) }} {{ Auth::user()->name }}</h2>
        <p>Silakan pilih menu di sidebar.</p>
    </div>
@endsection
