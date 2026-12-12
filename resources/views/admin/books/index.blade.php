@extends('layout.admin')

@section('title', 'Data Buku & Cerita')
@section('subtitle', 'Kelola daftar produk cerita, harga, stok, dan sampul')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <a href="{{ route('admin.books.create') }}" class="btn btn-primary">+ Tambah Cerita</a>

    <form action="{{ route('admin.books.index') }}" method="GET" class="d-flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul / penulis...">
        <button type="submit" class="btn btn-outline-primary">Cari</button>
        @if(request('q'))
            <a href="{{ route('admin.books.index') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
    </form>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th width="50">No</th>
                    <th width="70">Cover</th>
                    <th>Judul Cerita</th>
                    <th>Kategori</th>
                    <th>Penulis</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th width="200">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $index => $book)
                    <tr>
                        <td>{{ $books->firstItem() + $index }}</td>
                        <td>
                            <img src="{{ $book->image_url }}" alt="{{ $book->title }}" style="width: 45px; height: 60px; object-fit: cover; border-radius: 6px;">
                        </td>
                        <td class="fw-semibold">{{ $book->title }}</td>
                        <td><span class="badge bg-info text-dark">{{ $book->category->name }}</span></td>
                        <td>{{ $book->author }}</td>
                        <td>Rp {{ number_format($book->price, 0, ',', '.') }}</td>
                        <td>
                            @if($book->stock > 0)
                                <span class="badge bg-success">{{ $book->stock }}</span>
                            @else
                                <span class="badge bg-danger">Habis</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.books.show', $book) }}" class="btn btn-info btn-sm text-white">Detail</a>
                            <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('admin.books.destroy', $book) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus cerita ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Data cerita tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $books->links() }}
</div>
@endsection