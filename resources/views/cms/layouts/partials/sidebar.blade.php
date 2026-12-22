@php($user = auth()->user())
<nav class="navbar navbar-light navbar-vertical navbar-expand-xl">
    <div class="d-flex align-items-center">
        <div class="toggle-icon-wrapper">
            <button class="btn navbar-toggler-humburger-icon navbar-vertical-toggle" type="button" data-bs-toggle="tooltip" data-bs-placement="left" title="Kecilkan menu" aria-label="Kecilkan menu"><span class="navbar-toggle-icon"><span class="toggle-line"></span></span></button>
        </div>
        <a class="navbar-brand" href="{{ route('cms.dashboard') }}">
            <div class="d-flex align-items-center py-3">
                <span class="cms-brand-mark me-2"><span class="fas fa-leaf"></span></span>
                <span class="cms-brand-text">Desa<br><small>Sibarani Nasampulu</small></span>
            </div>
        </a>
    </div>
    <div class="collapse navbar-collapse" id="navbarVerticalCollapse">
        <div class="navbar-vertical-content scrollbar">
            <ul class="navbar-nav flex-column mb-3" id="navbarVerticalNav">
                @php($pendingHeading = null)
                @foreach (config('cms_menu') as $menu)
                    @if (isset($menu['heading']))
                        @php($pendingHeading = $menu['heading'])
                        @continue
                    @endif
                    @continue(! $user->can($menu['permission']))
                    @if ($pendingHeading)
                        <li class="nav-item">
                            <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                                <div class="col-auto navbar-vertical-label">{{ $pendingHeading }}</div>
                                <div class="col ps-0"><hr class="mb-0 navbar-vertical-divider"></div>
                            </div>
                        </li>
                        @php($pendingHeading = null)
                    @endif
                    @php($prefix = preg_replace('/\.(index|edit|dashboard)$/', '', $menu['route']))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs($menu['route'] === 'cms.dashboard' ? 'cms.dashboard' : $prefix.'.*') ? 'active' : '' }}" href="{{ route($menu['route']) }}">
                            <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="{{ $menu['icon'] }}"></span></span><span class="nav-link-text ps-1">{{ $menu['label'] }}</span>@if (!empty($menu['badge']) && ($jumlah = \App\Support\Layanan::antrean()[$menu['badge']] ?? 0))<span class="badge rounded-pill ms-2 badge-subtle-danger">{{ $jumlah }}</span>@endif</div>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</nav>
