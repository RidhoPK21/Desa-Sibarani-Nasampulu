<?php

// menu sidebar cms: item hanya tampil bila user punya permission-nya
return [
    ['label' => 'Dashboard', 'icon' => 'fas fa-chart-pie', 'route' => 'cms.dashboard', 'permission' => 'dashboard.view'],

    ['heading' => 'Profil & Pemerintahan'],
    ['label' => 'Profil Desa', 'icon' => 'fas fa-landmark', 'route' => 'cms.profil-desa.edit', 'permission' => 'profil-desa.view'],
    ['label' => 'Perangkat Desa', 'icon' => 'fas fa-user-tie', 'route' => 'cms.perangkat-desa.index', 'permission' => 'perangkat-desa.view'],
    ['label' => 'Lembaga Desa', 'icon' => 'fas fa-sitemap', 'route' => 'cms.lembaga.index', 'permission' => 'lembaga.view'],
    ['label' => 'Dusun & Penduduk', 'icon' => 'fas fa-users', 'route' => 'cms.dusun.index', 'permission' => 'dusun.view'],

    ['heading' => 'Konten'],
    ['label' => 'Banner', 'icon' => 'fas fa-images', 'route' => 'cms.banner.index', 'permission' => 'banner.view'],
    ['label' => 'Berita', 'icon' => 'fas fa-newspaper', 'route' => 'cms.berita.index', 'permission' => 'berita.view'],
    ['label' => 'Kegiatan', 'icon' => 'fas fa-calendar-alt', 'route' => 'cms.kegiatan.index', 'permission' => 'kegiatan.view'],
    ['label' => 'Dokumen PPID', 'icon' => 'fas fa-file-alt', 'route' => 'cms.dokumen-ppid.index', 'permission' => 'dokumen-ppid.view'],

    ['heading' => 'Katalog Desa'],
    ['label' => 'Peta & Lokasi', 'icon' => 'fas fa-map-marked-alt', 'route' => 'cms.lokasi.index', 'permission' => 'lokasi.view'],
    ['label' => 'Potensi Desa', 'icon' => 'fas fa-seedling', 'route' => 'cms.potensi.index', 'permission' => 'potensi.view'],
    ['label' => 'Wisata', 'icon' => 'fas fa-umbrella-beach', 'route' => 'cms.wisata.index', 'permission' => 'wisata.view'],
    ['label' => 'Produk UMKM', 'icon' => 'fas fa-store', 'route' => 'cms.produk.index', 'permission' => 'produk.view'],
    ['label' => 'Galeri', 'icon' => 'fas fa-images', 'route' => 'cms.galeri.index', 'permission' => 'galeri.view'],

    ['heading' => 'Layanan Warga'],
    ['label' => 'Pengaduan', 'icon' => 'fas fa-bullhorn', 'route' => 'cms.pengaduan.index', 'permission' => 'pengaduan.view', 'badge' => 'pengaduan'],
    ['label' => 'Permohonan Informasi', 'icon' => 'fas fa-envelope-open-text', 'route' => 'cms.permohonan-informasi.index', 'permission' => 'permohonan-informasi.view', 'badge' => 'permohonan-informasi'],

    ['heading' => 'Keuangan & Pembangunan'],
    ['label' => 'APBDes', 'icon' => 'fas fa-wallet', 'route' => 'cms.apbdes.index', 'permission' => 'apbdes.view'],
    ['label' => 'Indeks Desa Membangun', 'icon' => 'fas fa-chart-line', 'route' => 'cms.idm.index', 'permission' => 'idm.view'],
    ['label' => 'SDGs Desa', 'icon' => 'fas fa-bullseye', 'route' => 'cms.sdgs.index', 'permission' => 'sdgs.view'],

    ['heading' => 'Infografis'],
    ['label' => 'Bantuan Sosial', 'icon' => 'fas fa-hand-holding-heart', 'route' => 'cms.bansos.index', 'permission' => 'bansos.view'],
    ['label' => 'Stunting', 'icon' => 'fas fa-baby', 'route' => 'cms.stunting.index', 'permission' => 'stunting.view'],
    ['label' => 'Mutasi Penduduk', 'icon' => 'fas fa-exchange-alt', 'route' => 'cms.mutasi-penduduk.index', 'permission' => 'mutasi-penduduk.view'],

    ['heading' => 'Pengaturan'],
    ['label' => 'Pengaturan Situs', 'icon' => 'fas fa-sliders-h', 'route' => 'cms.pengaturan.edit', 'permission' => 'pengaturan.view'],
    ['label' => 'Pengguna', 'icon' => 'fas fa-user-cog', 'route' => 'cms.users.index', 'permission' => 'users.view'],
    ['label' => 'Role & Hak Akses', 'icon' => 'fas fa-user-shield', 'route' => 'cms.roles.index', 'permission' => 'roles.view'],
    ['label' => 'Log Aktivitas', 'icon' => 'fas fa-history', 'route' => 'cms.activity-logs.index', 'permission' => 'activity-log.view'],
    ['label' => 'Log Error', 'icon' => 'fas fa-bug', 'route' => 'cms.error-logs.index', 'permission' => 'error-log.view'],
];
