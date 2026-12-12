@extends('layout.admin')

@section('title', 'Detail Cerita')
@section('subtitle', 'Informasi lengkap data cerita')

@section('content')
<div class="card border-0 shadow-sm" style="max-width: 750px;">
    <div class="card-body">
        <div class="row g-4">
            <div class="col-md-4">
                <img src="{{ $book->image_url }}" class="img-fluid rounded shadow-sm" alt="{{ $book->title }}">
            </div>
            <div class="col-md-8">
                <span class="badge bg-info text-dark mb-2">{{ $book->category->name }}</span>
                <h3 class="fw-bold">{{ $book->title }}</h3>
                <p class="text-muted mb-2">Penulis: <strong>{{ $book->author }}</strong></p>
                <h5 class="text-primary fw-bold mb-3">Rp {{ number_format($book->price, 0, ',', '.') }}</h5>
                <p><strong>Stok Tersedia:</strong> {{ $book->stock }} eksemplar</p>
                <p class="text-secondary">{{ $book->description ?: 'Tidak ada sinopsis.' }}</p>
                <hr>
                <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-warning">Edit</a>
                <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection