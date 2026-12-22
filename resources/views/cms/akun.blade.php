@extends('cms.layouts.app')
@section('title', 'Akun Saya')
@section('page-title', 'Akun Saya')

@section('content')
<div class="row g-3">
    <div class="col-lg-6">
        <form method="POST" action="{{ route('cms.akun.profil') }}" class="card h-100 cms-form">
            @csrf @method('PUT')
            <div class="card-header bg-body-tertiary"><h6 class="mb-0">Profil</h6></div>
            <div class="card-body row">
                <div class="col-12 mb-3"><label class="form-label">Username</label><input class="form-control" value="{{ $user->username }}" disabled></div>
                <div class="col-12 mb-3">
                    <label class="form-label cms-required" for="name">Nama</label>
                    <input id="name" name="name" class="form-control @error('name', 'profil') is-invalid @enderror" value="{{ old('name', $user->name) }}" required maxlength="150">
                    @error('name', 'profil')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label cms-required" for="email">Email</label>
                    <input id="email" name="email" type="email" class="form-control @error('email', 'profil') is-invalid @enderror" value="{{ old('email', $user->email) }}" required maxlength="255">
                    @error('email', 'profil')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 fs-10 text-600">Role: {{ $user->getRoleNames()->implode(', ') }} · Login terakhir: {{ $user->last_login_at?->translatedFormat('d F Y H:i') ?? '-' }} dari {{ $user->last_login_ip ?? '-' }}</div>
            </div>
            <div class="card-footer d-flex justify-content-end"><button class="btn btn-primary btn-sm" type="submit"><span class="fas fa-save me-1"></span>Simpan Profil</button></div>
        </form>
    </div>
    <div class="col-lg-6">
        <form method="POST" action="{{ route('cms.akun.password') }}" class="card h-100 cms-form" autocomplete="off">
            @csrf @method('PUT')
            <div class="card-header bg-body-tertiary"><h6 class="mb-0">Ganti Password</h6></div>
            <div class="card-body">
                @foreach (['current_password' => 'Password Saat Ini', 'password' => 'Password Baru', 'password_confirmation' => 'Ulangi Password Baru'] as $f => $l)
                    <div class="mb-3">
                        <label class="form-label cms-required" for="{{ $f }}">{{ $l }}</label>
                        <input id="{{ $f }}" name="{{ $f }}" type="password" class="form-control @error($f, 'password') is-invalid @enderror" required autocomplete="{{ $f === 'current_password' ? 'current-password' : 'new-password' }}">
                        @error($f, 'password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                @endforeach
                <div class="form-text">Min. 10 karakter dengan huruf besar, huruf kecil, angka, dan simbol. Sesi di perangkat lain akan diakhiri.</div>
            </div>
            <div class="card-footer d-flex justify-content-end"><button class="btn btn-warning btn-sm" type="submit"><span class="fas fa-key me-1"></span>Ganti Password</button></div>
        </form>
    </div>
</div>
@endsection
