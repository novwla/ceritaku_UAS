@extends('layout.user')

@section('title', 'Jelajahi Cerita - Ceritaku')

@section('content')
<div class="container my-4">
    <div class="mb-3">
        <h3 class="fw-bold mb-0" style="color: #4A3B32;">Jelajahi Semua Cerita</h3>
        <small class="text-muted">Klik sampul cerita untuk melihat sinopsis sebelum membeli</small>
    </div>

    <!-- Form Search & Filter Kategori (Method GET) -->
    <form action="{{ route('user.katalog') }}" method="GET" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul cerita atau penulis...">
        </div>
        <div class="col-md-4">
            <select name="category_id" class="form-select">
                <option value="">-- Semua Genre / Kategori --</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-coral w-100">Cari</button>
            <a href="{{ route('user.katalog') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="row g-4">
        @forelse ($books as $book)
            <div class="col-6 col-md-4 col-lg-2">
                <div class="story-card h-100 d-flex flex-column">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#katalogBook{{ $book->id }}" class="text-decoration-none">
                        <img src="{{ $book->image_url }}" class="story-cover mb-2" alt="{{ $book->title }}">
                    </a>

                    <div class="mb-1">
                        <span class="badge-genre">{{ $book->category->name }}</span>
                    </div>

                    <a href="#" data-bs-toggle="modal" data-bs-target="#katalogBook{{ $book->id }}" class="text-decoration-none text-dark">
                        <h6 class="fw-bold mb-1 text-truncate" title="{{ $book->title }}">{{ $book->title }}</h6>
                    </a>

                    <small class="text-muted d-block mb-1">oleh {{ $book->author }}</small>
                    <div class="fw-bold small mb-2" style="color: #DE7272;">
                        Rp {{ number_format($book->price, 0, ',', '.') }}
                        <span class="text-muted fw-normal">(Stok: {{ $book->stock }})</span>
                    </div>

                    <div class="mt-auto">
                        @if ($book->stock > 0)
                            <form action="{{ route('cart.add', $book) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-coral btn-sm w-100">
                                    + Keranjang
                                </button>
                            </form>
                        @else
                            <button class="btn btn-secondary btn-sm w-100" disabled>Habis</button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Modal Detail & Sinopsis Cerita -->
            <div class="modal fade" id="katalogBook{{ $book->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content border-0 rounded-4 overflow-hidden" style="background-color: #FDFBF0;">
                        <div class="modal-header border-0 pb-0">
                            <span class="badge-genre">{{ $book->category->name }}</span>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="row g-4 align-items-center">
                                <div class="col-md-4 text-center">
                                    <img src="{{ $book->image_url }}" class="img-fluid rounded-4 shadow" style="aspect-ratio: 2/3; object-fit: cover; max-height: 300px;" alt="{{ $book->title }}">
                                </div>
                                <div class="col-md-8">
                                    <h3 class="fw-bold mb-1" style="color: #4A3B32;">{{ $book->title }}</h3>
                                    <p class="text-muted mb-3">Ditulis oleh <strong>{{ $book->author }}</strong></p>

                                    <div class="p-3 rounded-3 mb-3 bg-white border">
                                        <div class="small fw-bold text-uppercase text-muted mb-1">Sinopsis Cerita</div>
                                        <p class="mb-0 small" style="line-height: 1.6;">
                                            {{ $book->description ?: 'Belum ada sinopsis untuk cerita ini.' }}
                                        </p>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <small class="text-muted d-block">Harga Koleksi</small>
                                            <span class="fs-4 fw-bold" style="color: #DE7272;">Rp {{ number_format($book->price, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="text-end">
                                            <small class="text-muted d-block">Ketersediaan</small>
                                            @if ($book->stock > 0)
                                                <span class="badge bg-success">Tersedia {{ $book->stock }} eksemplar</span>
                                            @else
                                                <span class="badge bg-danger">Stok Habis</span>
                                            @endif
                                        </div>
                                    </div>

                                    @if ($book->stock > 0)
                                        <form action="{{ route('cart.add', $book) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-coral w-100 py-2">
                                                Tambahkan ke Keranjang
                                            </button>
                                        </form>
                                    @else
                                        <button class="btn btn-secondary w-100 py-2" disabled>Stok Habis</button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">Cerita yang dicari tidak ditemukan.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $books->links() }}
    </div>
</div>
@endsection