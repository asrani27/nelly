@extends('layouts.app')

@section('title', 'Profil Saya - Toko Kue Sari Rasa')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <div class="d-flex align-items-center mb-4 pb-3 border-bottom">
                    <div class="fs-1 me-3 text-primary"><i class="bi bi-person-circle"></i></div>
                    <div>
                        <h4 class="fw-bold mb-0">{{ $user->nama_lengkap }}</h4>
                        <div class="text-muted small">{{ $user->email }} &bull; Peran: <span class="badge bg-secondary">{{ ucfirst($user->role?->nama_role) }}</span></div>
                    </div>
                </div>

                <form action="{{ route('profil.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap', $user->nama_lengkap) }}" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Username</label>
                            <input type="text" class="form-control bg-light" value="{{ $user->username }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nomor Telepon / WhatsApp</label>
                        <input type="text" name="telepon" class="form-control" value="{{ old('telepon', $user->telepon) }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Alamat Default Pengiriman</label>
                        <textarea name="alamat" rows="3" class="form-control" required>{{ old('alamat', $user->alamat) }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-sr-primary rounded-pill px-4 py-2 fw-semibold">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan Profil
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
