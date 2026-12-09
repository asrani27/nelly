<div class="col-md-3 col-lg-2 admin-sidebar p-3 d-flex flex-column">
    <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center text-white text-decoration-none mb-3 pb-3 border-bottom border-secondary">
        <span class="fs-3 me-2">🍩</span>
        <div>
            <div class="fw-bold fs-6">SARI RASA</div>
            <small class="badge bg-danger">Panel Admin / Kasir</small>
        </div>
    </a>

    <ul class="nav flex-column mb-auto">
        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-header text-uppercase text-secondary small fw-bold mt-3 mb-2 px-2">Master Data</li>
        <li class="nav-item">
            <a href="{{ route('admin.kategori.index') }}" class="nav-link {{ request()->routeIs('admin.kategori*') ? 'active' : '' }}">
                <i class="bi bi-tags me-2"></i> Kategori Produk
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.produk.index') }}" class="nav-link {{ request()->routeIs('admin.produk*') ? 'active' : '' }}">
                <i class="bi bi-box-seam me-2"></i> Master Produk
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.wilayah.index') }}" class="nav-link {{ request()->routeIs('admin.wilayah*') ? 'active' : '' }}">
                <i class="bi bi-geo-alt me-2"></i> Wilayah &amp; Ongkir
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.bank.index') }}" class="nav-link {{ request()->routeIs('admin.bank*') ? 'active' : '' }}">
                <i class="bi bi-credit-card me-2"></i> Rekening Bank
            </a>
        </li>

        <li class="nav-header text-uppercase text-secondary small fw-bold mt-3 mb-2 px-2">Transaksi Toko</li>
        <li class="nav-item">
            <a href="{{ route('admin.kasir.index') }}" class="nav-link {{ request()->routeIs('admin.kasir*') ? 'active' : '' }}">
                <i class="bi bi-calculator me-2"></i> Kasir / Penjualan Offline
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.pesanan.index') }}" class="nav-link {{ request()->routeIs('admin.pesanan*') ? 'active' : '' }}">
                <i class="bi bi-receipt-cutoff me-2"></i> Data Pesanan
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.verifikasi.index') }}" class="nav-link {{ request()->routeIs('admin.verifikasi*') ? 'active' : '' }}">
                <i class="bi bi-check2-circle me-2"></i> Verifikasi Bayar
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.pelanggan.index') }}" class="nav-link {{ request()->routeIs('admin.pelanggan*') ? 'active' : '' }}">
                <i class="bi bi-people me-2"></i> Data Pelanggan
            </a>
        </li>
    </ul>

    <hr class="border-secondary">
    <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle fs-4 me-2"></i>
            <div>
                <div class="small fw-bold">{{ auth()->user()->nama_lengkap }}</div>
                <small class="text-secondary" style="font-size: 11px;">Admin Kasir</small>
            </div>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark text-small shadow">
            <li><a class="dropdown-item" href="{{ route('home') }}" target="_blank"><i class="bi bi-shop me-2"></i>Katalog Toko</a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                </form>
            </li>
        </ul>
    </div>
</div>
