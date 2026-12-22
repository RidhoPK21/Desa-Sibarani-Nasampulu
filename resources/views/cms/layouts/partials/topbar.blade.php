@php($user = auth()->user())
<nav class="navbar navbar-light navbar-glass navbar-top navbar-expand">
    <button class="btn navbar-toggler-humburger-icon navbar-toggler me-1 me-sm-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarVerticalCollapse" aria-controls="navbarVerticalCollapse" aria-expanded="false" aria-label="Buka menu"><span class="navbar-toggle-icon"><span class="toggle-line"></span></span></button>
    <a class="navbar-brand me-1 me-sm-3" href="{{ route('cms.dashboard') }}">
        <div class="d-flex align-items-center"><span class="cms-brand-mark me-2"><span class="fas fa-leaf"></span></span><span class="cms-brand-text d-none d-sm-inline">Desa Sibarani</span></div>
    </a>
    <ul class="navbar-nav navbar-nav-icons ms-auto flex-row align-items-center">
        <li class="nav-item px-2">
            <div class="theme-control-toggle fa-icon-wait">
                <input class="form-check-input ms-0 theme-control-toggle-input" id="themeControlToggle" type="checkbox" data-theme-control="theme" value="dark">
                <label class="mb-0 theme-control-toggle-label theme-control-toggle-light" for="themeControlToggle" data-bs-toggle="tooltip" data-bs-placement="left" title="Mode gelap"><span class="fas fa-sun fs-9"></span></label>
                <label class="mb-0 theme-control-toggle-label theme-control-toggle-dark" for="themeControlToggle" data-bs-toggle="tooltip" data-bs-placement="left" title="Mode terang"><span class="fas fa-moon fs-9"></span></label>
            </div>
        </li>
        <li class="nav-item d-none d-md-block">
            <a class="nav-link" href="{{ url('/api/documentation') }}" target="_blank" rel="noopener" title="Dokumentasi API"><span class="fas fa-book"></span></a>
        </li>
        <li class="nav-item dropdown">
            <a class="nav-link pe-0 ps-2 d-flex align-items-center" id="navbarDropdownUser" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" href="#">
                <span class="d-none d-sm-flex flex-column text-end me-2 lh-1">
                    <span class="fs-10 fw-semi-bold text-700">{{ $user->name }}</span>
                    <span class="fs-11 text-500">{{ $user->getRoleNames()->implode(', ') }}</span>
                </span>
                <div class="avatar avatar-xl"><div class="avatar-name rounded-circle"><span>{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span></div></div>
            </a>
            <div class="dropdown-menu dropdown-caret dropdown-menu-end py-0" aria-labelledby="navbarDropdownUser">
                <div class="bg-white dark__bg-1000 rounded-2 py-2">
                    <a class="dropdown-item" href="{{ route('cms.akun.edit') }}"><span class="fas fa-user-circle me-2"></span>Akun Saya</a>
                    <div class="dropdown-divider my-1"></div>
                    <form method="POST" action="{{ route('cms.logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger"><span class="fas fa-sign-out-alt me-2"></span>Keluar</button>
                    </form>
                </div>
            </div>
        </li>
    </ul>
</nav>
