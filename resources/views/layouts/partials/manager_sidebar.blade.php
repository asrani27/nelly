<div class="col-md-3 col-lg-2 manager-sidebar p-3 d-flex flex-column">
    <a href="{{ route('manager.dashboard') }}" class="d-flex align-items-center text-white text-decoration-none mb-3 pb-3 border-bottom border-secondary">
        <span class="fs-3 me-2">📊</span>
        <div>
            <div class="fw-bold fs-6">SARI RASA</div>
            <small class="badge bg-warning text-dark">Panel Manager / Owner</small>
        </div>
    </a>

    <ul class="nav flex-column mb-auto">
        <li class="nav-item">
            <a href="{{ route('manager.dashboard') }}" class="nav-link {{ request()->routeIs('manager.dashboard') ? 'active' : '' }}">
                <i class="bi bi-graph-up me-2"></i> Dashboard Analytics
            </a>
        </li>

        <li class="nav-header text-uppercase text-secondary small fw-bold mt-3 mb-2 px-2">Manajemen Toko</li>
        <li class="nav-item">
            <a href="{{ route('manager.pegawai.index') }}" class="nav-link {{ request()->routeIs('manager.pegawai*') ? 'active' : '' }}">
                <i class="bi bi-people-fill me-2"></i> Data Pegawai
            </a>
        </li>

        <li class="nav-header text-uppercase text-secondary small fw-bold mt-3 mb-2 px-2">Data Mining K-Means</li>
        <li class="nav-item">
            <a href="{{ route('manager.clustering.index') }}" class="nav-link {{ request()->routeIs('manager.clustering.index') || request()->routeIs('manager.clustering.process') ? 'active' : '' }}">
                <i class="bi bi-cpu me-2"></i> Proses Klaster K-Means
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('manager.clustering.history') }}" class="nav-link {{ request()->routeIs('manager.clustering.history*') || request()->routeIs('manager.clustering.show') ? 'active' : '' }}">
                <i class="bi bi-clock-history me-2"></i> Riwayat Analisis
            </a>
        </li>

        <li class="nav-header text-uppercase text-secondary small fw-bold mt-3 mb-2 px-2">Cetak Laporan Bisnis</li>
        <li class="nav-item">
            <a href="{{ route('manager.laporan.penjualan') }}" class="nav-link {{ request()->routeIs('manager.laporan.penjualan*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph me-2"></i> Laporan Penjualan
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('manager.laporan.pemesanan') }}" class="nav-link {{ request()->routeIs('manager.laporan.pemesanan*') ? 'active' : '' }}">
                <i class="bi bi-truck me-2"></i> Laporan Pemesanan
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('manager.laporan.stok_klaster') }}" class="nav-link {{ request()->routeIs('manager.laporan.stok_klaster*') ? 'active' : '' }}">
                <i class="bi bi-pie-chart me-2"></i> Laporan Stok &amp; Klaster
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('manager.laporan.pelanggan') }}" class="nav-link {{ request()->routeIs('manager.laporan.pelanggan*') ? 'active' : '' }}">
                <i class="bi bi-person-lines-fill me-2"></i> Laporan Pelanggan (LTV)
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('manager.laporan.pegawai') }}" class="nav-link {{ request()->routeIs('manager.laporan.pegawai*') ? 'active' : '' }}">
                <i class="bi bi-person-badge me-2"></i> Laporan Data Pegawai
            </a>
        </li>
    </ul>

    <hr class="border-secondary">
    <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle fs-4 me-2"></i>
            <div>
                <div class="small fw-bold">{{ auth()->user()->nama_lengkap }}</div>
                <small class="text-secondary" style="font-size: 11px;">Owner / Manager</small>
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
