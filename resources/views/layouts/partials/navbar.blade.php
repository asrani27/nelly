<div class="py-1 px-3 bg-sr-primary text-white text-center small">
    <i class="bi bi-geo-alt-fill me-1"></i> Toko Kue Sari Rasa - Jl. Ahmad Yani Km. 21, Landasan Ulin Utara, Banjarbaru | 
    <i class="bi bi-clock-fill ms-2 me-1"></i> Buka Setiap Hari 07.00 - 21.00 WITA | 
    <i class="bi bi-telephone-fill ms-2 me-1"></i> 0812-5555-8899
</div>

<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top py-2 shadow-sm">
    <div class="container">
        <a class="navbar-brand navbar-brand-sr d-flex align-items-center" href="{{ route('home') }}">
            <span class="fs-3 me-2">🍩</span>
            <div>
                <div class="fs-5 lh-1 fw-bold text-dark">SARI RASA</div>
                <small class="text-muted fw-normal" style="font-size: 11px; letter-spacing: 1px;">DONUT &amp; BAKERY</small>
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active fw-bold text-primary' : '' }}" href="{{ route('home') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('katalog*') ? 'active fw-bold text-primary' : '' }}" href="{{ route('katalog') }}">Katalog Kue</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}#tentang-kami">Tentang Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}#kontak-lokasi">Lokasi Toko</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                @php $cartCount = array_sum(array_column(session('cart', []), 'jumlah')); @endphp
                <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary position-relative rounded-pill px-3 py-1">
                    <i class="bi bi-bag-heart-fill text-warning me-1"></i> Keranjang
                    @if($cartCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>

                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-danger btn-sm rounded-pill px-3">
                            <i class="bi bi-speedometer2 me-1"></i> Panel Admin
                        </a>
                    @elseif(auth()->user()->isManager())
                        <a href="{{ route('manager.dashboard') }}" class="btn btn-dark btn-sm rounded-pill px-3">
                            <i class="bi bi-graph-up-arrow me-1"></i> Panel Manager
                        </a>
                    @endif

                    <div class="dropdown">
                        <button class="btn btn-sr-outline dropdown-toggle rounded-pill px-3 py-1 d-flex align-items-center" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i> {{ Str::words(auth()->user()->nama_lengkap, 2, '') }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                            <li class="px-3 py-2 border-bottom">
                                <div class="fw-bold">{{ auth()->user()->nama_lengkap }}</div>
                                <small class="text-muted">{{ auth()->user()->email }}</small>
                                <div><span class="badge bg-light text-dark border">{{ ucfirst(auth()->user()->role?->nama_role) }}</span></div>
                            </li>
                            <li><a class="dropdown-item py-2" href="{{ route('pesanan.riwayat') }}"><i class="bi bi-receipt me-2 text-primary"></i>Riwayat Pesanan</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('profil') }}"><i class="bi bi-person-gear me-2 text-primary"></i>Profil Saya</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sr-outline rounded-pill px-3 py-1">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-sr-primary rounded-pill px-3 py-1">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>
