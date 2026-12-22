<?php

use App\Enums\RoleName;
use App\Models\Apbdes;
use App\Models\Berita;
use App\Models\Kegiatan;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => Storage::fake('public'));

it('konten berita dibersihkan dari xss', function () {
    actingAsRole(RoleName::Admin);

    $id = $this->postJson('/api/v1/admin/berita', [
        'judul' => 'TEST - Berita', 'konten' => '<p onclick="alert(1)">Halo</p><script>alert(1)</script><a href="javascript:alert(1)">x</a>',
    ])->assertCreated()->json('data.id');

    expect(Berita::find($id)->konten)->not->toContain('<script')->not->toContain('onclick')->not->toContain('javascript:');
});

it('operator tidak bisa publish, admin bisa', function () {
    actingAsRole(RoleName::Operator);
    $id = $this->postJson('/api/v1/admin/berita', ['judul' => 'TEST - Draft', 'konten' => '<p>x</p>', 'is_published' => true])
        ->assertCreated()->json('data.id');
    expect(Berita::find($id)->is_published)->toBeFalse();
    $this->patchJson("/api/v1/admin/berita/{$id}/publish", ['is_published' => true])->assertForbidden();

    actingAsRole(RoleName::Admin);
    $this->patchJson("/api/v1/admin/berita/{$id}/publish", ['is_published' => true])->assertOk();
    expect(Berita::find($id)->is_published)->toBeTrue();
});

it('publik hanya melihat berita tayang', function () {
    $draft = Berita::factory()->create();
    $tayang = Berita::factory()->published()->create();

    $this->getJson('/api/v1/public/berita')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $tayang->id);
    $this->getJson("/api/v1/public/berita/{$draft->slug}")->assertNotFound();
    $this->getJson("/api/v1/public/berita/{$tayang->slug}")->assertOk();
});

it('cache publik dibuang saat data berubah', function () {
    $berita = Berita::factory()->published()->create();
    $this->getJson('/api/v1/public/berita')->assertJsonCount(1, 'data');

    actingAsRole(RoleName::Admin);
    $this->deleteJson("/api/v1/admin/berita/{$berita->id}")->assertOk();

    $this->getJson('/api/v1/public/berita')->assertJsonCount(0, 'data');
});

it('upload: non-gambar ditolak, gambar di-encode ulang dengan nama acak', function () {
    actingAsRole(RoleName::Admin);

    $this->post('/api/v1/admin/berita', ['judul' => 'TEST - G', 'konten' => 'x', 'gambar' => UploadedFile::fake()->create('shell.php.jpg', 10, 'application/x-php')], ['Accept' => 'application/json'])
        ->assertJsonValidationErrors('gambar');

    $id = $this->post('/api/v1/admin/berita', ['judul' => 'TEST - G', 'konten' => 'x', 'gambar' => UploadedFile::fake()->image('foto.png', 800, 600)], ['Accept' => 'application/json'])
        ->assertCreated()->json('data.id');
    $path = Berita::find($id)->gambar;
    Storage::disk('public')->assertExists($path);
    expect($path)->not->toContain('foto');
});

it('dokumen ppid menolak tipe berbahaya', function () {
    actingAsRole(RoleName::Admin);

    $this->post('/api/v1/admin/dokumen-ppid', ['judul' => 'TEST - Dok', 'jenis' => 'berkala', 'file' => UploadedFile::fake()->create('x.html', 5, 'text/html')], ['Accept' => 'application/json'])
        ->assertJsonValidationErrors('file');
    $this->post('/api/v1/admin/dokumen-ppid', ['judul' => 'TEST - Dok', 'jenis' => 'berkala', 'file' => UploadedFile::fake()->create('laporan.pdf', 20, 'application/pdf')], ['Accept' => 'application/json'])
        ->assertCreated();
});

it('banner menolak tautan javascript', function () {
    actingAsRole(RoleName::Admin);

    $this->post('/api/v1/admin/banner', ['judul' => 'TEST - B', 'tautan' => 'javascript:alert(1)', 'gambar' => UploadedFile::fake()->image('b.jpg')], ['Accept' => 'application/json'])
        ->assertJsonValidationErrors('tautan');
});

function apbdesItems(int $dana = 1000): array
{
    return [
        ['jenis' => 'pendapatan', 'uraian' => 'Dana Desa', 'anggaran' => $dana, 'realisasi' => 500],
        ['jenis' => 'belanja', 'bidang' => 'pelaksanaan_pembangunan', 'uraian' => 'Jalan', 'anggaran' => 800, 'realisasi' => 200],
    ];
}

it('apbdes versioning: perubahan membuat versi baru dan hanya satu aktif', function () {
    actingAsRole(RoleName::Admin);

    $id = $this->postJson('/api/v1/admin/apbdes', ['tahun' => 2026, 'versi' => 99, 'items' => apbdesItems()])->assertCreated()->json('data.id');
    expect(Apbdes::find($id)->versi)->toBe(1);
    $this->postJson('/api/v1/admin/apbdes', ['tahun' => 2026, 'items' => apbdesItems()])->assertJsonValidationErrors('tahun');

    $this->postJson("/api/v1/admin/apbdes/{$id}/perubahan", ['keterangan' => 'Penyesuaian', 'items' => apbdesItems(2000)])->assertCreated();

    expect(Apbdes::where('tahun', 2026)->where('is_aktif', true)->value('versi'))->toBe(2);
    $this->getJson('/api/v1/public/apbdes/2026')->assertOk()->assertJsonPath('data.versi', 2);
});

it('idm status dihitung otomatis', function () {
    actingAsRole(RoleName::Admin);

    $this->postJson('/api/v1/admin/idm', ['tahun' => 2026, 'skor_iks' => 0.8, 'skor_ike' => 0.7, 'skor_ikl' => 0.65, 'status' => 'mandiri'])
        ->assertCreated()->assertJsonPath('data.status.value', 'maju');
    $this->postJson('/api/v1/admin/idm', ['tahun' => 2027, 'skor_iks' => 2, 'skor_ike' => 0.7, 'skor_ikl' => 0.65])
        ->assertJsonValidationErrors('skor_iks');
});

it('dusun menolak label statistik ganda', function () {
    actingAsRole(RoleName::Admin);

    $this->postJson('/api/v1/admin/dusun', ['kode' => 'D01', 'nama' => 'TEST - Dusun', 'penduduk_laki' => 1, 'penduduk_perempuan' => 1,
        'statistik' => [['kategori' => 'agama', 'label' => 'Kristen', 'jumlah' => 2], ['kategori' => 'agama', 'label' => 'kristen', 'jumlah' => 1]]])
        ->assertUnprocessable();
    $this->postJson('/api/v1/admin/dusun', ['kode' => 'D01', 'nama' => 'TEST - Dusun', 'penduduk_laki' => 1, 'penduduk_perempuan' => 1,
        'statistik' => [['kategori' => 'agama', 'label' => 'Kristen', 'jumlah' => 2]]])->assertCreated();

    $this->getJson('/api/v1/public/statistik-penduduk')->assertOk();
});

it('kegiatan filter status dan per_page dibatasi', function () {
    Kegiatan::factory()->create(['is_published' => true, 'tanggal_mulai' => now()->subDay(), 'tanggal_selesai' => now()->addDay()]);
    Kegiatan::factory()->create(['is_published' => true, 'tanggal_mulai' => now()->addDays(3), 'tanggal_selesai' => null]);

    $this->getJson('/api/v1/public/kegiatan?status=berlangsung')->assertOk()->assertJsonCount(1, 'data');
    $this->getJson('/api/v1/public/kegiatan?status=ngawur')->assertUnprocessable();
    $this->getJson('/api/v1/public/kegiatan?per_page=1000')->assertUnprocessable();
});

it('error 500 tidak membocorkan pesan exception', function () {
    config(['app.debug' => false]);
    Route::middleware('api')->get('/api/v1/test-crash', fn () => throw new RuntimeException('SQL rahasia'));

    $res = $this->getJson('/api/v1/test-crash')->assertStatus(500);
    expect($res->getContent())->not->toContain('SQL rahasia')->and($res->json('error_id'))->not->toBeNull();
});
