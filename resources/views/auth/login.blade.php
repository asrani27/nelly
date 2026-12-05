@extends('layouts.app')

@section('title', 'Masuk Akun')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white text-center py-4 border-0">
                    <span class="fs-1">🍩</span>
                    <h4 class="fw-bold text-dark mt-2 mb-1">Masuk ke Akun Anda</h4>
                    <small class="text-muted">Toko Kue Sari Rasa Donut &amp; Bakery Banjarbaru</small>
                </div>
                <div class="card-body p-4 pt-0">
                    <form action="{{ route('login.post') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Username atau Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
                                <input type="text" name="login" id="loginInput" class="form-control border-start-0 @error('login') is-invalid @enderror" value="{{ old('login') }}" placeholder="Masukkan username atau email" required autofocus>
                            </div>
                            @error('login')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                                <input type="password" name="password" id="passwordInput" class="form-control border-start-0 @error('password') is-invalid @enderror" placeholder="Masukkan password" required>
                            </div>
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4 form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label small" for="remember">Ingat Saya</label>
                        </div>

                        <button type="submit" class="btn btn-sr-primary w-100 py-2 rounded-3 shadow-sm mb-3">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang
                        </button>
                    </form>

                    <div class="text-center small text-muted mb-4">
                        Belum punya akun pelanggan? <a href="{{ route('register') }}" class="fw-bold text-decoration-none">Daftar Akun Baru</a>
                    </div>

                    <!-- Quick Demo Credentials Box for Testing -->
                    <div class="p-3 bg-light rounded-3 border">
                        <div class="fw-bold small text-secondary mb-2 text-center">
                            <i class="bi bi-key-fill text-warning me-1"></i> Demo Akun Cepat (Klik untuk Isi Otomatis):
                        </div>
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-outline-danger btn-sm text-start" onclick="fillCreds('admin', 'password')">
                                <i class="bi bi-shield-lock-fill me-1"></i> <strong>Admin / Kasir:</strong> <code>admin</code> / <code>password</code>
                            </button>
                            <button type="button" class="btn btn-outline-dark btn-sm text-start" onclick="fillCreds('manager', 'password')">
                                <i class="bi bi-briefcase-fill me-1"></i> <strong>Manager / Owner:</strong> <code>manager</code> / <code>password</code>
                            </button>
                            <button type="button" class="btn btn-outline-primary btn-sm text-start" onclick="fillCreds('pelanggan', 'password')">
                                <i class="bi bi-person-fill me-1"></i> <strong>Pelanggan:</strong> <code>pelanggan</code> / <code>password</code>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function fillCreds(username, password) {
        document.getElementById('loginInput').value = username;
        document.getElementById('passwordInput').value = password;
    }
</script>
@endpush
