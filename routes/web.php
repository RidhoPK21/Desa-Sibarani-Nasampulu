<?php

use App\Http\Controllers\Cms\AkunController;
use App\Http\Controllers\Cms\ApbdesController;
use App\Http\Controllers\Cms\AuthController;
use App\Http\Controllers\Cms\BannerController;
use App\Http\Controllers\Cms\BansosController;
use App\Http\Controllers\Cms\BeritaController;
use App\Http\Controllers\Cms\DashboardController;
use App\Http\Controllers\Cms\DokumenPpidController;
use App\Http\Controllers\Cms\DusunController;
use App\Http\Controllers\Cms\GaleriController;
use App\Http\Controllers\Cms\IdmController;
use App\Http\Controllers\Cms\KegiatanController;
use App\Http\Controllers\Cms\LembagaController;
use App\Http\Controllers\Cms\LogController;
use App\Http\Controllers\Cms\LokasiController;
use App\Http\Controllers\Cms\MutasiPendudukController;
use App\Http\Controllers\Cms\PengaduanController;
use App\Http\Controllers\Cms\PengaturanSitusController;
use App\Http\Controllers\Cms\PerangkatDesaController;
use App\Http\Controllers\Cms\PermohonanInformasiController;
use App\Http\Controllers\Cms\PotensiController;
use App\Http\Controllers\Cms\ProdukController;
use App\Http\Controllers\Cms\ProfilDesaController;
use App\Http\Controllers\Cms\RoleController;
use App\Http\Controllers\Cms\SdgsController;
use App\Http\Controllers\Cms\StuntingController;
use App\Http\Controllers\Cms\UserController;
use App\Http\Controllers\Cms\WisataController;
use Illuminate\Support\Facades\Route;

// tampilan website publik menyusul; sementara root diarahkan ke cms
Route::redirect('/', '/cms');

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.attempt');
});

Route::prefix('cms')->name('cms.')->middleware(['auth:web', 'auth.session', 'cms.active'])->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->middleware('permission:dashboard.view')->name('dashboard');

    Route::get('akun', [AkunController::class, 'edit'])->name('akun.edit');
    Route::put('akun/profil', [AkunController::class, 'updateProfile'])->name('akun.profil');
    Route::put('akun/password', [AkunController::class, 'updatePassword'])->name('akun.password');

    Route::get('profil-desa', [ProfilDesaController::class, 'edit'])->middleware('permission:profil-desa.view')->name('profil-desa.edit');
    Route::put('profil-desa', [ProfilDesaController::class, 'update'])->middleware('permission:profil-desa.update')->name('profil-desa.update');

    // resource cms dengan permission per aksi, mengikuti nama permission api (modul.aksi)
    $crud = function (string $uri, string $controller, string $perm, string $param, array $extra = []) {
        Route::get($uri, [$controller, 'index'])->middleware("permission:{$perm}.view")->name("{$uri}.index");
        Route::get("{$uri}/tambah", [$controller, 'create'])->middleware("permission:{$perm}.create")->name("{$uri}.create");
        Route::post($uri, [$controller, 'store'])->middleware("permission:{$perm}.create")->name("{$uri}.store");
        foreach ($extra as [$method, $path, $action, $ability]) {
            Route::{$method}("{$uri}/{$path}", [$controller, $action])->middleware("permission:{$perm}.{$ability}")->name("{$uri}.{$action}")
                ->defaults('reorder_table', str_replace('-', '_', $uri));
        }
        Route::get("{$uri}/{{$param}}/ubah", [$controller, 'edit'])->middleware("permission:{$perm}.update")->name("{$uri}.edit");
        Route::put("{$uri}/{{$param}}", [$controller, 'update'])->middleware("permission:{$perm}.update")->name("{$uri}.update");
        Route::delete("{$uri}/{{$param}}", [$controller, 'destroy'])->middleware("permission:{$perm}.delete")->name("{$uri}.destroy");
    };

    $crud('perangkat-desa', PerangkatDesaController::class, 'perangkat-desa', 'perangkatDesa', [['put', 'urutan', 'reorder', 'update']]);
    $crud('banner', BannerController::class, 'banner', 'banner', [['put', 'urutan', 'reorder', 'update']]);
    $crud('berita', BeritaController::class, 'berita', 'berita', [['patch', '{berita}/publish', 'publish', 'publish']]);
    $crud('kegiatan', KegiatanController::class, 'kegiatan', 'kegiatan');
    $crud('lembaga', LembagaController::class, 'lembaga', 'lembaga');
    Route::get('pengaturan', [PengaturanSitusController::class, 'edit'])->middleware('permission:pengaturan.view')->name('pengaturan.edit');
    Route::put('pengaturan', [PengaturanSitusController::class, 'update'])->middleware('permission:pengaturan.update')->name('pengaturan.update');
    $crud('bansos', BansosController::class, 'bansos', 'bansos');
    $crud('stunting', StuntingController::class, 'stunting', 'stunting');
    $crud('mutasi-penduduk', MutasiPendudukController::class, 'mutasi-penduduk', 'mutasiPenduduk');
    Route::get('sdgs', [SdgsController::class, 'index'])->middleware('permission:sdgs.view')->name('sdgs.index');
    Route::post('sdgs/tambah', [SdgsController::class, 'create'])->middleware('permission:sdgs.update')->name('sdgs.create');
    Route::get('sdgs/{tahun}/ubah', [SdgsController::class, 'edit'])->middleware('permission:sdgs.update')->whereNumber('tahun')->name('sdgs.edit');
    Route::put('sdgs/{tahun}', [SdgsController::class, 'update'])->middleware('permission:sdgs.update')->whereNumber('tahun')->name('sdgs.update');
    Route::delete('sdgs/{tahun}', [SdgsController::class, 'destroy'])->middleware('permission:sdgs.delete')->whereNumber('tahun')->name('sdgs.destroy');
    $crud('lokasi', LokasiController::class, 'lokasi', 'lokasi');
    $crud('potensi', PotensiController::class, 'potensi', 'potensi');
    $crud('wisata', WisataController::class, 'wisata', 'wisata');
    $crud('produk', ProdukController::class, 'produk', 'produk');
    $crud('galeri', GaleriController::class, 'galeri', 'galeri');
    $crud('dokumen-ppid', DokumenPpidController::class, 'dokumen-ppid', 'dokumenPpid');
    $crud('apbdes', ApbdesController::class, 'apbdes', 'apbdes', [
        ['get', '{apbdes}', 'show', 'view'],
        ['get', '{apbdes}/perubahan', 'createRevision', 'create'],
        ['post', '{apbdes}/perubahan', 'revise', 'create'],
        ['patch', '{apbdes}/aktifkan', 'activate', 'update'],
    ]);
    // layanan warga: data masuk dari form publik, cms hanya menindaklanjuti
    foreach (['pengaduan' => [PengaduanController::class, 'pengaduan'], 'permohonan-informasi' => [PermohonanInformasiController::class, 'permohonan']] as $uri => [$ctrl, $param]) {
        Route::get($uri, [$ctrl, 'index'])->middleware("permission:{$uri}.view")->name("{$uri}.index");
        Route::get("{$uri}/{{$param}}", [$ctrl, 'show'])->middleware("permission:{$uri}.view")->whereUuid($param)->name("{$uri}.show");
        Route::get("{$uri}/{{$param}}/lampiran", [$ctrl, 'lampiran'])->middleware("permission:{$uri}.view")->whereUuid($param)->name("{$uri}.lampiran");
        Route::put("{$uri}/{{$param}}", [$ctrl, 'update'])->middleware("permission:{$uri}.update")->whereUuid($param)->name("{$uri}.update");
        Route::delete("{$uri}/{{$param}}", [$ctrl, 'destroy'])->middleware("permission:{$uri}.delete")->whereUuid($param)->name("{$uri}.destroy");
    }

    $crud('idm', IdmController::class, 'idm', 'idm');
    $crud('dusun', DusunController::class, 'dusun', 'dusun');
    $crud('users', UserController::class, 'users', 'user');
    $crud('roles', RoleController::class, 'roles', 'role');

    Route::get('activity-logs', [LogController::class, 'activity'])->middleware('permission:activity-log.view')->name('activity-logs.index');
    Route::get('error-logs', [LogController::class, 'errors'])->middleware('permission:error-log.view')->name('error-logs.index');
    Route::get('error-logs/{errorLog}', [LogController::class, 'errorDetail'])->middleware('permission:error-log.view')->name('error-logs.show');
});
