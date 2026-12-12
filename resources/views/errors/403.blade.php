@extends('layout.user')

@section('title', '403 - Akses Ditolak')

@section('content')
<div class="container py-5 text-center">
    <h1 class="display-1 fw-bold text-danger">403</h1>
    <h3 class="mb-3">Akses Ditolak</h3>
    <p class="text-muted mb-4">
        {{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk membuka halaman ini.' }}
    </p>
    <a href="{{ route('user.beranda') }}" class="btn btn-primary">Kembali ke Beranda</a>
</div>
@endsection