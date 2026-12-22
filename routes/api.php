<?php

use App\Http\Controllers\Api\V1\Admin\ApbdesController;
use App\Http\Controllers\Api\V1\Admin\BannerController;
use App\Http\Controllers\Api\V1\Admin\BansosController;
use App\Http\Controllers\Api\V1\Admin\BeritaController;
use App\Http\Controllers\Api\V1\Admin\DashboardController;
use App\Http\Controllers\Api\V1\Admin\DokumenPpidController;
use App\Http\Controllers\Api\V1\Admin\DusunController;
use App\Http\Controllers\Api\V1\Admin\GaleriController;
use App\Http\Controllers\Api\V1\Admin\IdmController;
use App\Http\Controllers\Api\V1\Admin\KegiatanController;
use App\Http\Controllers\Api\V1\Admin\LembagaController;
use App\Http\Controllers\Api\V1\Admin\LogController;
use App\Http\Controllers\Api\V1\Admin\LokasiController;
use App\Http\Controllers\Api\V1\Admin\MutasiPendudukController;
use App\Http\Controllers\Api\V1\Admin\PengaduanController;
use App\Http\Controllers\Api\V1\Admin\PengaturanSitusController;
use App\Http\Controllers\Api\V1\Admin\PerangkatDesaController;
use App\Http\Controllers\Api\V1\Admin\PermohonanInformasiController;
use App\Http\Controllers\Api\V1\Admin\PotensiController;
use App\Http\Controllers\Api\V1\Admin\ProdukController;
use App\Http\Controllers\Api\V1\Admin\ProfilDesaController;
use App\Http\Controllers\Api\V1\Admin\RoleController;
use App\Http\Controllers\Api\V1\Admin\SdgsController;
use App\Http\Controllers\Api\V1\Admin\StuntingController;
use App\Http\Controllers\Api\V1\Admin\UserController;
use App\Http\Controllers\Api\V1\Admin\WisataController;
use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\Public\InfografisController;
use App\Http\Controllers\Api\V1\Public\KatalogController;
use App\Http\Controllers\Api\V1\Public\LayananController;
use App\Http\Controllers\Api\V1\Public\PortalController;
use App\Http\Controllers\Api\V1\Public\PublicController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // ===== Auth =====
    Route::prefix('auth')->name('auth.')->group(function () {
        Route::post('login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login');

        Route::middleware(['auth:sanctum', 'active', 'throttle:admin'])->group(function () {
            Route::get('me', [AuthController::class, 'me'])->name('me');
            Route::put('profile', [AuthController::class, 'updateProfile'])->name('profile');
            Route::put('password', [AuthController::class, 'changePassword'])->name('password');
            Route::post('logout', [AuthController::class, 'logout'])->name('logout');
            Route::post('logout-all', [AuthController::class, 'logoutAll'])->name('logout-all');
        });
    });

    // ===== Publik (warga) =====
    Route::prefix('public')->name('public.')->middleware('throttle:public')->controller(PublicController::class)->group(function () {
        Route::get('beranda', 'beranda')->name('beranda');
        Route::get('profil', 'profil')->name('profil.show');
        Route::get('perangkat-desa', 'perangkatDesa')->name('perangkat-desa.index');
        Route::get('banner', 'banner')->name('banner.index');
        Route::get('berita', 'beritaIndex')->name('berita.index');
        Route::get('berita/{slug}', 'beritaShow')->where('slug', '[a-z0-9-]+')->name('berita.show');
        Route::get('kegiatan', 'kegiatanIndex')->name('kegiatan.index');
        Route::get('kegiatan/{slug}', 'kegiatanShow')->where('slug', '[a-z0-9-]+')->name('kegiatan.show');
        Route::get('dokumen-ppid', 'dokumenIndex')->name('dokumen-ppid.index');
        Route::get('dokumen-ppid/{id}', 'dokumenShow')->whereUuid('id')->name('dokumen-ppid.show');
        Route::get('apbdes', 'apbdesIndex')->name('apbdes.index');
        Route::get('apbdes/{tahun}', 'apbdesShow')->whereNumber('tahun')->name('apbdes.show');
        Route::get('apbdes/{tahun}/riwayat', 'apbdesRiwayat')->whereNumber('tahun')->name('apbdes.riwayat');
        Route::get('idm', 'idm')->name('idm.index');
        Route::get('dusun', 'dusun')->name('dusun.index');
        Route::get('statistik-penduduk', 'statistikPenduduk')->name('statistik-penduduk');
    });

    // ===== Portal: kelembagaan, pengaturan, kunjungan, pencarian (publik) =====
    Route::prefix('public')->name('public.')->controller(PortalController::class)->group(function () {
        Route::middleware('throttle:public')->group(function () {
            Route::get('sotk', 'sotk')->name('sotk');
            Route::get('lembaga', 'lembagaIndex')->name('lembaga.index');
            Route::get('lembaga/{slug}', 'lembagaShow')->where('slug', '[a-z0-9-]+')->name('lembaga.show');
            Route::get('pengaturan', 'pengaturan')->name('pengaturan');
            Route::get('statistik-kunjungan', 'statistikKunjungan')->name('statistik-kunjungan');
        });
        Route::post('kunjungan', 'catatKunjungan')->middleware('throttle:kunjungan')->name('kunjungan');
        Route::get('cari', 'cari')->middleware('throttle:cari')->name('cari');
    });

    // ===== Infografis (publik) =====
    Route::prefix('public/infografis')->name('public.infografis.')->middleware('throttle:public')->controller(InfografisController::class)->group(function () {
        foreach (['penduduk', 'bansos', 'stunting', 'sdgs'] as $jenis) {
            Route::get($jenis, $jenis)->name($jenis);
        }
    });

    // ===== Katalog desa (publik) =====
    Route::prefix('public')->name('public.')->middleware('throttle:public')->controller(KatalogController::class)->group(function () {
        Route::get('peta', 'peta')->name('peta.index');
        Route::get('lokasi', 'lokasiIndex')->name('lokasi.index');
        Route::get('lokasi/{slug}', 'lokasiShow')->where('slug', '[a-z0-9-]+')->name('lokasi.show');
        Route::get('potensi', 'potensiIndex')->name('potensi.index');
        Route::get('potensi/{slug}', 'potensiShow')->where('slug', '[a-z0-9-]+')->name('potensi.show');
        Route::get('wisata', 'wisataIndex')->name('wisata.index');
        Route::get('wisata/{slug}', 'wisataShow')->where('slug', '[a-z0-9-]+')->name('wisata.show');
        Route::get('produk', 'produkIndex')->name('produk.index');
        Route::get('produk/{slug}', 'produkShow')->where('slug', '[a-z0-9-]+')->name('produk.show');
        Route::get('galeri', 'galeriIndex')->name('galeri.index');
        Route::get('galeri/{slug}', 'galeriShow')->where('slug', '[a-z0-9-]+')->name('galeri.show');
    });

    // ===== Layanan warga (form publik) =====
    Route::prefix('public')->name('public.')->controller(LayananController::class)->group(function () {
        Route::get('layanan/referensi', 'referensi')->middleware('throttle:public')->name('layanan.referensi');
        Route::post('pengaduan', 'kirimPengaduan')->middleware('throttle:submission')->name('pengaduan.store');
        Route::get('pengaduan/lacak', 'lacakPengaduan')->middleware('throttle:lacak')->name('pengaduan.lacak');
        Route::post('permohonan-informasi', 'ajukanPermohonan')->middleware('throttle:submission')->name('permohonan-informasi.store');
        Route::get('permohonan-informasi/lacak', 'lacakPermohonan')->middleware('throttle:lacak')->name('permohonan-informasi.lacak');
        Route::get('permohonan-informasi/{permohonan}/jawaban', 'unduhJawaban')->middleware(['signed', 'throttle:lacak'])->whereUuid('permohonan')->name('permohonan-informasi.lampiran');
    });

    // ===== Admin / CMS: wajib token aktif + permission per aksi =====
    Route::prefix('admin')->name('admin.')->middleware(['auth:sanctum', 'active', 'throttle:admin'])->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->middleware('permission:dashboard.view')->name('dashboard');
        Route::get('referensi', [DashboardController::class, 'referensi'])->name('referensi');

        Route::get('profil-desa', [ProfilDesaController::class, 'show'])->middleware('permission:profil-desa.view')->name('profil-desa.show');
        Route::put('profil-desa', [ProfilDesaController::class, 'update'])->middleware('permission:profil-desa.update')->name('profil-desa.update');

        // modul CRUD standar: index/store/show/update/destroy dengan permission modul.aksi
        $crud = function (string $uri, string $controller, string $permission, string $param, array $extra = []) {
            Route::prefix($uri)->name($uri.'.')->controller($controller)->group(function () use ($permission, $param, $extra, $uri) {
                foreach ($extra as [$method, $path, $action, $ability]) {
                    Route::{$method}($path, $action)->middleware("permission:{$permission}.{$ability}")->name($action)
                        ->defaults('reorder_table', str_replace('-', '_', $uri));
                }
                Route::get('/', 'index')->middleware("permission:{$permission}.view")->name('index');
                Route::post('/', 'store')->middleware("permission:{$permission}.create")->name('store');
                Route::get("{{$param}}", 'show')->middleware("permission:{$permission}.view")->name('show');
                Route::put("{{$param}}", 'update')->middleware("permission:{$permission}.update")->name('update');
                Route::delete("{{$param}}", 'destroy')->middleware("permission:{$permission}.delete")->name('destroy');
            });
        };

        Route::pattern('perangkatDesa', '[0-9a-fA-F-]{36}');
        Route::pattern('banner', '[0-9a-fA-F-]{36}');
        Route::pattern('berita', '[0-9a-fA-F-]{36}');
        Route::pattern('kegiatan', '[0-9a-fA-F-]{36}');
        Route::pattern('dokumenPpid', '[0-9a-fA-F-]{36}');
        Route::pattern('apbdes', '[0-9a-fA-F-]{36}');
        Route::pattern('idm', '[0-9a-fA-F-]{36}');
        Route::pattern('dusun', '[0-9a-fA-F-]{36}');
        Route::pattern('user', '[0-9a-fA-F-]{36}');
        Route::pattern('errorLog', '[0-9a-fA-F-]{36}');
        Route::pattern('role', '[0-9]+');
        Route::pattern('pengaduan', '[0-9a-fA-F-]{36}');
        Route::pattern('permohonan', '[0-9a-fA-F-]{36}');
        foreach (['lokasi', 'potensi', 'wisata', 'produk', 'galeri', 'bansos', 'stunting', 'mutasiPenduduk', 'lembaga'] as $p) {
            Route::pattern($p, '[0-9a-fA-F-]{36}');
        }

        $crud('perangkat-desa', PerangkatDesaController::class, 'perangkat-desa', 'perangkatDesa', [['put', 'urutan', 'reorder', 'update']]);
        $crud('banner', BannerController::class, 'banner', 'banner', [['put', 'urutan', 'reorder', 'update']]);
        $crud('berita', BeritaController::class, 'berita', 'berita', [['patch', '{berita}/publish', 'publish', 'publish']]);
        $crud('kegiatan', KegiatanController::class, 'kegiatan', 'kegiatan');
        $crud('lembaga', LembagaController::class, 'lembaga', 'lembaga');
        Route::get('pengaturan', [PengaturanSitusController::class, 'show'])->middleware('permission:pengaturan.view')->name('pengaturan.show');
        Route::put('pengaturan', [PengaturanSitusController::class, 'update'])->middleware('permission:pengaturan.update')->name('pengaturan.update');
        Route::get('statistik-kunjungan', [PengaturanSitusController::class, 'statistikKunjungan'])->middleware('permission:dashboard.view')->name('statistik-kunjungan');
        $crud('bansos', BansosController::class, 'bansos', 'bansos');
        $crud('stunting', StuntingController::class, 'stunting', 'stunting');
        $crud('mutasi-penduduk', MutasiPendudukController::class, 'mutasi-penduduk', 'mutasiPenduduk');
        Route::prefix('sdgs')->name('sdgs.')->controller(SdgsController::class)->group(function () {
            Route::get('/', 'index')->middleware('permission:sdgs.view')->name('index');
            Route::get('{tahun}', 'show')->middleware('permission:sdgs.view')->whereNumber('tahun')->name('show');
            Route::put('{tahun}', 'update')->middleware('permission:sdgs.update')->whereNumber('tahun')->name('update');
            Route::delete('{tahun}', 'destroy')->middleware('permission:sdgs.delete')->whereNumber('tahun')->name('destroy');
        });
        $crud('lokasi', LokasiController::class, 'lokasi', 'lokasi');
        $crud('potensi', PotensiController::class, 'potensi', 'potensi');
        $crud('wisata', WisataController::class, 'wisata', 'wisata');
        $crud('produk', ProdukController::class, 'produk', 'produk');
        $crud('galeri', GaleriController::class, 'galeri', 'galeri');
        $crud('dokumen-ppid', DokumenPpidController::class, 'dokumen-ppid', 'dokumenPpid');
        $crud('apbdes', ApbdesController::class, 'apbdes', 'apbdes', [
            ['post', '{apbdes}/perubahan', 'revise', 'update'],
            ['patch', '{apbdes}/aktifkan', 'activate', 'update'],
        ]);
        $crud('idm', IdmController::class, 'idm', 'idm');
        $crud('dusun', DusunController::class, 'dusun', 'dusun');
        $crud('users', UserController::class, 'users', 'user');
        $crud('roles', RoleController::class, 'roles', 'role');
        // layanan warga: tidak ada store dari admin (masuk lewat form publik)
        foreach (['pengaduan' => [PengaduanController::class, 'pengaduan'], 'permohonan-informasi' => [PermohonanInformasiController::class, 'permohonan']] as $uri => [$ctrl, $param]) {
            Route::prefix($uri)->name($uri.'.')->controller($ctrl)->group(function () use ($uri, $param) {
                Route::get('/', 'index')->middleware("permission:{$uri}.view")->name('index');
                Route::get("{{$param}}", 'show')->middleware("permission:{$uri}.view")->name('show');
                Route::get("{{$param}}/lampiran", 'lampiran')->middleware("permission:{$uri}.view")->name('lampiran');
                Route::put("{{$param}}", 'update')->middleware("permission:{$uri}.update")->name('update');
                Route::delete("{{$param}}", 'destroy')->middleware("permission:{$uri}.delete")->name('destroy');
            });
        }

        Route::get('permissions', [RoleController::class, 'permissions'])->middleware('permission:roles.view')->name('permissions.index');

        Route::get('activity-logs', [LogController::class, 'activity'])->middleware('permission:activity-log.view')->name('activity-logs.index');
        Route::get('error-logs', [LogController::class, 'errors'])->middleware('permission:error-log.view')->name('error-logs.index');
        Route::get('error-logs/{errorLog}', [LogController::class, 'errorDetail'])->middleware('permission:error-log.view')->name('error-logs.show');
    });
});
