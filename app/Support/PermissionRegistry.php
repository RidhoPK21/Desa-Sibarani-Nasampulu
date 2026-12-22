<?php

namespace App\Support;

use App\Enums\RoleName;

// sumber tunggal daftar permission (format modul.aksi) dan pembagian default per role
final class PermissionRegistry
{
    // modul => [label, daftar aksi]
    public const MODULES = [
        'dashboard' => ['Dashboard', ['view']],
        'profil-desa' => ['Profil Desa', ['view', 'update']],
        'lembaga' => ['Lembaga Desa', ['view', 'create', 'update', 'delete']],
        'pengaturan' => ['Pengaturan Situs', ['view', 'update']],
        'perangkat-desa' => ['Perangkat Desa', ['view', 'create', 'update', 'delete']],
        'banner' => ['Banner', ['view', 'create', 'update', 'delete']],
        'berita' => ['Berita', ['view', 'create', 'update', 'delete', 'publish']],
        'kegiatan' => ['Kegiatan', ['view', 'create', 'update', 'delete']],
        'dokumen-ppid' => ['Dokumen PPID', ['view', 'create', 'update', 'delete']],
        'apbdes' => ['APBDes', ['view', 'create', 'update', 'delete']],
        'idm' => ['Indeks Desa Membangun', ['view', 'create', 'update', 'delete']],
        'dusun' => ['Dusun & Statistik', ['view', 'create', 'update', 'delete']],
        'users' => ['Pengguna', ['view', 'create', 'update', 'delete']],
        'roles' => ['Role & Hak Akses', ['view', 'create', 'update', 'delete']],
        'lokasi' => ['Peta & Lokasi Desa', ['view', 'create', 'update', 'delete']],
        'potensi' => ['Potensi Desa', ['view', 'create', 'update', 'delete']],
        'wisata' => ['Wisata', ['view', 'create', 'update', 'delete']],
        'produk' => ['Produk UMKM', ['view', 'create', 'update', 'delete']],
        'galeri' => ['Galeri', ['view', 'create', 'update', 'delete']],
        'bansos' => ['Bantuan Sosial', ['view', 'create', 'update', 'delete']],
        'stunting' => ['Data Stunting', ['view', 'create', 'update', 'delete']],
        'sdgs' => ['SDGs Desa', ['view', 'update', 'delete']],
        'mutasi-penduduk' => ['Mutasi Penduduk', ['view', 'create', 'update', 'delete']],
        'pengaduan' => ['Pengaduan Warga', ['view', 'update', 'delete']],
        'permohonan-informasi' => ['Permohonan Informasi (PPID)', ['view', 'update', 'delete']],
        'activity-log' => ['Log Aktivitas', ['view']],
        'error-log' => ['Log Error', ['view']],
    ];

    /** @return list<array{name: string, group: string, description: string}> */
    public static function all(): array
    {
        $list = [];
        foreach (self::MODULES as $module => [$label, $actions]) {
            foreach ($actions as $action) {
                $list[] = ['name' => "{$module}.{$action}", 'group' => $module, 'description' => ucfirst($action).' '.$label];
            }
        }

        return $list;
    }

    /** @return list<string> */
    public static function names(): array
    {
        return array_column(self::all(), 'name');
    }

    // super-admin tidak dipetakan karena melewati semua cek lewat Gate::before
    /** @return list<string> */
    public static function forRole(RoleName $role): array
    {
        $all = self::names();

        return match ($role) {
            RoleName::SuperAdmin => $all,
            // admin desa kelola semua konten, tapi tidak boleh kelola akun/role/log error
            RoleName::Admin => array_values(array_filter($all, fn ($p) => ! preg_match('/^(users|roles|error-log)\./', $p))),
            // operator hanya input konten harian, tanpa hapus, tanpa publish berita, tanpa data keuangan/statistik
            RoleName::Operator => [
                'dashboard.view', 'profil-desa.view',
                'perangkat-desa.view', 'perangkat-desa.create', 'perangkat-desa.update',
                'banner.view', 'banner.create', 'banner.update',
                'berita.view', 'berita.create', 'berita.update',
                'kegiatan.view', 'kegiatan.create', 'kegiatan.update',
                'dokumen-ppid.view', 'dokumen-ppid.create', 'dokumen-ppid.update',
                'pengaduan.view', 'pengaduan.update',
                'lokasi.view', 'lokasi.create', 'lokasi.update',
                'potensi.view', 'potensi.create', 'potensi.update',
                'wisata.view', 'wisata.create', 'wisata.update',
                'produk.view', 'produk.create', 'produk.update',
                'galeri.view', 'galeri.create', 'galeri.update',
                'lembaga.view', 'lembaga.create', 'lembaga.update',
                'bansos.view', 'bansos.create', 'bansos.update',
                'stunting.view', 'stunting.create', 'stunting.update',
                'sdgs.view', 'sdgs.update',
                'mutasi-penduduk.view', 'mutasi-penduduk.create', 'mutasi-penduduk.update',
                'permohonan-informasi.view', 'permohonan-informasi.update',
            ],
        };
    }
}
