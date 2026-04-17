@extends('layouts.app')

@section('title', 'Login - Pengaduan Sarana Sekolah')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
            <img src="{{asset('img/logo.png')}}" alt="" width="40px; height:auto;">
        <h5 class="text-center fw-800 mb-1" style="font-weight:800; color:#0a2342;">Pengaduan Sarana Sekolah</h5>
        <p class="text-center text-muted mb-4" style="font-size:0.85rem;">Masuk untuk melaporkan dan mengelola pengaduan</p>

        @if($errors->any())
        <div class="alert alert-danger alert-custom mb-3">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ $errors->first() }}
        </div>

        @endif
        @if(session('success'))
            <div class="alert alert-success py-2 small">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email / Username</label>
                <div class="input-group">
                    <span class="input-group-text" style="border:1.5px solid #d5e3f5; border-right:0; background:#f0f7ff;">
                        <i class="bi bi-person" style="color:#2979d0;"></i>
                    </span>
                    <input type="text" name="email" class="form-control" placeholder="Masukkan email"
                           value="{{ old('email') }}" required
                           style="border-left:0;">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text" style="border:1.5px solid #d5e3f5; border-right:0; background:#f0f7ff;">
                        <i class="bi bi-lock" style="color:#2979d0;"></i>
                    </span>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password"
                           required style="border-left:0;">
                </div>
            </div>

            <button type="submit" class="btn btn-primary-custom w-100 text-white">
                <i class="bi bi-box-arrow-in-right me-2"></i> Masuk
            </button>
        </form>

        <div class="text-center mt-4">
            <p class="text-muted" style="font-size:0.8rem;">Belum punya akun?
                <a href="{{ route('register') }}" style="color:#2979d0; font-weight:600;">Daftar di sini</a>
            </p>
        </div>

        <hr class="my-3">
        <div class="d-flex gap-2">
            <div class="flex-fill text-center p-2 rounded" style="background:#f0f7ff; font-size:0.75rem;">
                <div class="fw-600" style="color:#0a2342;">👤 Siswa</div>
                <div class="text-muted">Buat & pantau pengaduan</div>
            </div>
            <div class="flex-fill text-center p-2 rounded" style="background:#fff3e6; font-size:0.75rem;">
                <div class="fw-600" style="color:#ff6b35;">🔧 Admin</div>
                <div class="text-muted">Kelola semua pengaduan</div>
            </div>
        </div>
    </div>
</div>
@endsection
