@extends('layout.user')

@section('title', 'Ceritaku - Baca dan Koleksi Cerita Pilihan')

@section('content')
<div class="container my-4">
    <!-- Hero Banner Gambar dari Aset Ceritaku -->
    <div id="heroCeritaku" class="carousel slide rounded-4 overflow-hidden shadow-sm mb-4" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCeritaku" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroCeritaku" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroCeritaku" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="{{ asset('assetsCeritaku/gambar/banner1.jpg') }}" class="d-block w-100" style="max-height: 360px; object-fit: cover;" alt="Banner 1">
            </div>
            <div class="carousel-item">
                <img src="{{ asset('assetsCeritaku/gambar/banner2.jpg') }}" class="d-block w-100" style="max-height: 360px; object-fit: cover;" alt="Banner 2">
            </div>
            <div class="carousel-item">
                <img src="{{ asset('assetsCeritaku/gambar/banner3.gif') }}" class="d-block w-100" style="max-height: 360px; object-fit: cover;" alt="Banner 3">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCeritaku" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCeritaku" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <!-- Barisan Pill Genre Cepat Ala Wattpad -->
    <div class="d-flex flex-wrap align-items-center gap-2 mb-5">
        <span class="fw-bold small text-muted me-1">Jelajahi Genre:</span>
        <a href="{{ route('user.katalog') }}" class="btn btn-coral btn-sm rounded-pill px-3">Semua Cerita</a>
        @foreach ($categories as $cat)
            <a href="{{ route('user.katalog', ['category_id' => $cat->id]) }}"
               class="btn btn-sm rounded-pill px-3 fw-semibold"
               style="background-color: #FFF3C4; color: #6B531B; border: 1px solid #F3DF9B;">
                {{ $cat->name }}
            </a>
        @endforeach
    </div>

    <!-- Section: Cerita pilihan untuk kamu -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="fw-bold mb-0" style="color: #4A3B32;">Cerita pilihan untuk kamu</h3>
            <small class="text-muted">Klik sampul cerita untuk membaca sinopsis lengkap</small>
        </div>
        <a href="{{ route('user.katalog') }}" class="text-decoration-none fw-semibold" style="color: #DE7272;">Lihat semua &rarr;</a>
    </div>

    <div class="row g-4">
        @forelse ($latestBooks as $book)
            <div class="col-6 col-md-4 col-lg-2">
                <div class="story-card h-100 d-flex flex-column">
                    <!-- Klik Cover untuk Buka Modal Sinopsis -->
                    <a href="#" data-bs-toggle="modal" data-bs-target="#detailBook{{ $book->id }}" class="text-decoration-none">
                        <img src="{{ $book->image_url }}" class="story-cover mb-2" alt="{{ $book->title }}">
                    </a>

                    <div class="mb-1">
                        <span class="badge-genre">{{ $book->category->name }}</span>
                    </div>

                    <a href="#" data-bs-toggle="modal" data-bs-target="#detailBook{{ $book->id }}" class="text-decoration-none text-dark">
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
            <div class="modal fade" id="detailBook{{ $book->id }}" tabindex="-1" aria-hidden="true">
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
                <p class="text-muted">Belum ada cerita tersedia.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection