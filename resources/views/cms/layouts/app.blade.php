{{-- layout cms template falcon: sidebar vertikal + konten dengan topbar sticky --}}
<!DOCTYPE html>
<html data-bs-theme="light" lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') · CMS {{ config('desa.nama') }}</title>
    @include('cms.layouts.partials.head')
    @stack('styles')
</head>
<body>
<main class="main" id="top">
    <div class="container-fluid" data-layout="container">
        @include('cms.layouts.partials.sidebar')
        <div class="content">
            @include('cms.layouts.partials.topbar')
            @include('cms.layouts.partials.alert')

            @hasSection('page-title')
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <h4 class="mb-0">@yield('page-title')</h4>
                        @hasSection('page-subtitle')<p class="text-600 fs-10 mb-0">@yield('page-subtitle')</p>@endif
                    </div>
                    <div class="d-flex gap-2">@yield('page-actions')</div>
                </div>
            @endif

            @yield('content')

            <footer class="footer">
                <div class="row g-0 justify-content-between fs-10 mt-4 mb-3">
                    <div class="col-12 col-sm-auto text-center">
                        <p class="mb-0 text-600">CMS Desa {{ config('desa.nama') }} &copy; {{ date('Y') }}</p>
                    </div>
                </div>
            </footer>
        </div>
    </div>
</main>

{{-- form hapus bersama: tombol [data-delete] mengisi action lalu konfirmasi --}}
<form id="cms-delete-form" method="POST" class="d-none">@csrf @method('DELETE')</form>
<div class="modal fade" id="cms-confirm" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body p-4 text-center">
                <span class="fas fa-exclamation-triangle text-warning fs-4 mb-3 d-block"></span>
                <h5 class="mb-2" id="cms-confirm-title">Hapus data?</h5>
                <p class="text-600 mb-0" id="cms-confirm-text">Data yang dihapus tidak dapat dikembalikan.</p>
            </div>
            <div class="modal-footer justify-content-center border-0 pt-0 pb-4">
                <button class="btn btn-falcon-default btn-sm" type="button" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-danger btn-sm" type="button" id="cms-confirm-ok">Ya, hapus</button>
            </div>
        </div>
    </div>
</div>

@include('cms.layouts.partials.scripts')
@stack('scripts')
</body>
</html>
