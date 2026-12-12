@php
    use Illuminate\Support\Facades\Auth;
@endphp

<div class="d-flex flex-column flex-shrink-0 p-3 text-white sidebar-ceritaku">
    <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <i class="bi bi-book-half fs-4 me-2" style="color: #FBD18B;"></i>
        <span class="fs-5 fw-bold">Admin Ceritaku</span>
    </a>
    <hr class="border-secondary">
    <ul class="nav nav-pills flex-column mb-auto gap-1">
        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="{{ route('admin.books.index') }}" class="nav-link {{ request()->routeIs('admin.books.*') ? 'active' : '' }}">
                <i class="bi bi-journal-bookmark me-2"></i> Data Buku / Cerita
            </a>
        </li>
        <li>
            <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags me-2"></i> Data Kategori
            </a>
        </li>
        <li>
            <a href="{{ route('admin.orders.index') }}" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <i class="bi bi-receipt me-2"></i> Daftar Penjualan
            </a>
        </li>
    </ul>
    <hr class="border-secondary">
    <div class="small mb-2" style="color: #D5CEC2;">
        <div class="fw-semibold text-white">{{ Auth::user()->name }}</div>
        <div>{{ Auth::user()->email }}</div>
    </div>
    <div class="d-grid gap-2">
        <a href="{{ route('profile.edit') }}" class="btn btn-outline-light btn-sm">
            <i class="bi bi-person-gear me-1"></i> Profil Saya
        </a>
        <a href="{{ route('user.beranda') }}" class="btn btn-sm fw-semibold" style="background-color: #A8DDD0; color: #3A2E27;">
            <i class="bi bi-globe me-1"></i> Lihat Website
        </a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-coral btn-sm w-100">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
            </button>
        </form>
    </div>
</div>