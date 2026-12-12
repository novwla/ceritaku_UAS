@extends('layout.user')

@section('title', 'Keranjang Belanja - Ceritaku')

@section('content')
<div class="container my-4">
    <h3 class="fw-bold mb-4" style="color: #4A3B32;">Keranjang Belanja Saya</h3>

    @if (empty($cart))
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
            <h5 class="fw-bold mb-2">Keranjangmu masih kosong</h5>
            <p class="text-muted mb-4">Yuk pilih buku cerita favoritmu terlebih dahulu.</p>
            <div>
                <a href="{{ route('user.katalog') }}" class="btn btn-coral px-4">Jelajahi Cerita</a>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Buku / Cerita</th>
                            <th>Harga Satuan</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th width="100">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cart as $id => $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" style="width: 50px; height: 70px; object-fit: cover; border-radius: 8px;">
                                        <div>
                                            <div class="fw-bold">{{ $item['title'] }}</div>
                                            <small class="text-muted">oleh {{ $item['author'] }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                                <td><span class="badge bg-secondary">{{ $item['quantity'] }}</span></td>
                                <td class="fw-bold" style="color: #DE7272;">
                                    Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                </td>
                                <td>
                                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="3" class="text-end fw-bold fs-5">Total Pembayaran:</td>
                            <td colspan="2" class="fw-bold fs-5" style="color: #DE7272;">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4">
            <a href="{{ route('user.katalog') }}" class="btn btn-outline-coral">&larr; Lanjut Belanja</a>

            <form action="{{ route('cart.checkout') }}" method="POST" onsubmit="return confirm('Proses checkout sekarang? Stok buku akan otomatis berkurang.')">
                @csrf
                <button type="submit" class="btn btn-coral btn-lg px-4">
                    Checkout Sekarang
                </button>
            </form>
        </div>
    @endif
</div>
@endsection