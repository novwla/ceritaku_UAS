@extends('layout.admin')

@section('title', 'Daftar Penjualan')
@section('subtitle', 'Riwayat seluruh transaksi pesanan dari pembeli')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>No. Order</th>
                    <th>Nama Pembeli</th>
                    <th>Detail Item Dibeli</th>
                    <th>Total Bayar</th>
                    <th>Status</th>
                    <th>Waktu Transaksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td class="fw-bold">#ORD-{{ $order->id }}</td>
                        <td>
                            <div>{{ $order->user->name }}</div>
                            <small class="text-muted">{{ $order->user->email }}</small>
                        </td>
                        <td>
                            <ul class="mb-0 ps-3 small">
                                @foreach ($order->items as $item)
                                    <li>
                                        {{ $item->book ? $item->book->title : 'Buku dihapus' }}
                                        ({{ $item->quantity }}x @ Rp {{ number_format($item->price, 0, ',', '.') }})
                                    </li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="fw-bold text-success">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td><span class="badge bg-success">{{ ucfirst($order->status) }}</span></td>
                        <td>{{ $order->created_at->format('d M Y, H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada pesanan yang masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $orders->links() }}
</div>
@endsection