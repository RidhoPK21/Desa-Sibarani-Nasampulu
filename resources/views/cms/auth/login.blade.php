<!DOCTYPE html>
<html data-bs-theme="light" lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk · CMS {{ config('desa.nama') }}</title>
    @include('cms.layouts.partials.head')
</head>
<body>
<main class="main" id="top">
    <div class="container-fluid">
        <div class="row min-vh-100 flex-center g-0">
            <div class="col-lg-8 col-xxl-5 py-3 position-relative">
                <img class="bg-auth-circle-shape" src="{{ asset('falcon/img/illustrations/bg-shape.png') }}" alt="" width="250">
                <img class="bg-auth-circle-shape-2" src="{{ asset('falcon/img/illustrations/shape-1.png') }}" alt="" width="150">
                <div class="card overflow-hidden z-1">
                    <div class="card-body p-0">
                        <div class="row g-0 h-100">
                            <div class="col-md-5 text-center bg-card-gradient">
                                <div class="position-relative p-4 pt-md-5 pb-md-7" data-bs-theme="light">
                                    <div class="bg-holder bg-auth-card-shape" style="background-image:url({{ asset('falcon/img/illustrations/half-circle.png') }});"></div>
                                    <div class="z-1 position-relative">
                                        <span class="cms-brand-mark mb-3" style="width:64px;height:64px;font-size:1.75rem;"><span class="fas fa-leaf"></span></span>
                                        <h4 class="text-white mb-1">Desa {{ config('desa.nama') }}</h4>
                                        <p class="opacity-75 text-white mb-0">Sistem Pengelolaan Konten & Informasi Desa</p>
                                    </div>
                                </div>
                                <div class="mt-3 mb-4 mt-md-4 mb-md-5" data-bs-theme="light">
                                    <p class="mb-0 mt-4 mt-md-5 fs-10 fw-semi-bold text-white opacity-75">Horas! Selamat bekerja melayani warga.</p>
                                </div>
                            </div>
                            <div class="col-md-7 d-flex flex-center">
                                <div class="p-4 p-md-5 flex-grow-1">
                                    <h3 class="mb-1">Masuk</h3>
                                    <p class="text-600 fs-10 mb-4">Gunakan username atau email akun CMS Anda.</p>
                                    @include('cms.layouts.partials.alert')
                                    <form method="POST" action="{{ route('login.attempt') }}" class="cms-form" autocomplete="on">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label" for="login">Username / Email</label>
                                            <input class="form-control" id="login" type="text" name="login" value="{{ old('login') }}" autocomplete="username" required autofocus maxlength="255">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="password">Password</label>
                                            <div class="input-group">
                                                <input class="form-control" id="password" type="password" name="password" autocomplete="current-password" required maxlength="255">
                                                <button class="btn btn-falcon-default" type="button" onclick="var p=document.getElementById('password');p.type=p.type==='password'?'text':'password'" aria-label="Tampilkan password"><span class="fas fa-eye"></span></button>
                                            </div>
                                        </div>
                                        <div class="form-check mb-0">
                                            <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1">
                                            <label class="form-check-label mb-0" for="remember">Ingat saya</label>
                                        </div>
                                        <button class="btn btn-primary d-block w-100 mt-3" type="submit">Masuk</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<script src="{{ asset('falcon/vendors/bootstrap/bootstrap.min.js') }}"></script>
<script src="{{ asset('falcon/vendors/fontawesome/all.min.js') }}"></script>
</body>
</html>
