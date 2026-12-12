@extends('layout.user')

@section('title', 'Riwayat Pesanan - Ceritaku')

@section('content')
<div class="container my-4">
    <h3 class="fw-bold mb-4" style="color: #4A3B32;">Riwayat Belanja Saya</h3>

    @forelse ($orders as $order)
        <div class="card border-0 shadow-sm rounded-4 mb-3 bg-white">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <div>
                    <span class="fw-bold">#ORD-{{ $order->id }}</span>
                    <span class="text-muted small ms-2">{{ $order->created_at->format('d M Y, H:i') }}</span>
                </div>
                <span class="badge bg-success">{{ ucfirst($order->status) }}</span>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @foreach ($order->items as $item)
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <span class="fw-semibold">{{ $item->book ? $item->book->title : 'Buku dihapus' }}</span>
                                <span class="text-muted small">({{ $item->quantity }}x @ Rp {{ number_format($item->price, 0, ',', '.') }})</span>
                            </div>
                            <span class="fw-semibold">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>
                <div class="text-end mt-3 pt-2 border-top">
                    <span class="text-muted me-2">Total Bayar:</span>
                    <span class="fw-bold fs-5" style="color: #DE7272;">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    @empty
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
            <h5 class="fw-bold mb-2">Belum ada riwayat pesanan</h5>
            <p class="text-muted mb-4">Pesanan yang sudah kamu checkout akan muncul di sini.</p>
            <div>
                <a href="{{ route('user.katalog') }}" class="btn btn-coral px-4">Mulai Belanja</a>
            </div>
        </div>
    @endforelse

    <div class="mt-3 d-flex justify-content-center">
        {{ $orders->links() }}
    </div>
</div> 
@endsection