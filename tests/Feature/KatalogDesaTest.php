<?php

use App\Enums\RoleName;
use App\Models\Galeri;
use App\Models\Lokasi;
use App\Models\Produk;
use App\Models\Wisata;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => Storage::fake('public'));

it('admin mengelola lokasi dan titik tampil di peta publik bersama wisata', function () {
    actingAsRole(RoleName::Operator);

    $this->postJson('/api/v1/admin/lokasi', ['kategori' => 'pendidikan', 'nama' => 'SD Negeri 173', 'latitude' => 2.36, 'longitude' => 99.16])
        ->assertCreated()->assertJsonPath('data.slug', 'sd-negeri-173')->assertJsonPath('data.kategori.value', 'pendidikan');
    $this->postJson('/api/v1/admin/lokasi', ['kategori' => 'pendidikan', 'nama' => 'X', 'latitude' => 120, 'longitude' => 99])
        ->assertUnprocessable()->assertJsonValidationErrors('latitude');
    $this->postJson('/api/v1/admin/lokasi', ['kategori' => 'kesehatan', 'nama' => 'Poskesdes', 'latitude' => 2.37, 'longitude' => 99.17, 'is_published' => false])->assertCreated();
    $this->postJson('/api/v1/admin/wisata', ['nama' => 'Pantai Pasir Putih', 'latitude' => 2.35, 'longitude' => 99.15, 'harga_tiket' => 0, 'fasilitas' => ['Parkir', 'Parkir', 'Toilet']])
        ->assertCreated()->assertJsonPath('data.harga_tiket_label', 'Gratis')->assertJsonPath('data.fasilitas', ['Parkir', 'Toilet']);
    $this->postJson('/api/v1/admin/wisata', ['nama' => 'Tanpa Titik', 'latitude' => 2.35])->assertUnprocessable()->assertJsonValidationErrors('longitude');
    $this->deleteJson('/api/v1/admin/lokasi/'.Lokasi::first()->id)->assertForbidden();

    $peta = $this->getJson('/api/v1/public/peta')->assertOk();
    expect(collect($peta->json('data.titik'))->pluck('nama')->sort()->values()->all())->toBe(['Pantai Pasir Putih', 'SD Negeri 173'])
        ->and(collect($peta->json('data.kategori'))->firstWhere('value', 'pendidikan')['jumlah'])->toBe(1);
    $this->getJson('/api/v1/public/peta?kategori=kesehatan')->assertOk()->assertJsonCount(0, 'data.titik');
    $this->getJson('/api/v1/public/peta?kategori=ngawur')->assertUnprocessable();
    $this->getJson('/api/v1/public/lokasi?kategori=pendidikan')->assertOk()->assertJsonCount(1, 'data');
});

it('produk umkm: wa dinormalisasi, harga coret divalidasi, nomor wa tidak bocor ke publik', function () {
    actingAsRole(RoleName::Admin);
    $base = ['kategori' => 'makanan', 'nama' => 'Kacang Sihobuk', 'harga' => 35000, 'nama_usaha' => 'UMKM Boru', 'whatsapp' => '+62 812-3456-7890'];

    $this->postJson('/api/v1/admin/produk', $base + ['harga_coret' => 30000])->assertUnprocessable()->assertJsonValidationErrors('harga_coret');
    $this->post('/api/v1/admin/produk', $base + ['harga_coret' => 40000, 'gambar' => UploadedFile::fake()->image('k.jpg', 1200, 900)], ['Accept' => 'application/json'])
        ->assertCreated()->assertJsonPath('data.diskon_persen', 13)->assertJsonPath('data.whatsapp', '081234567890');

    $produk = Produk::firstOrFail();
    Storage::disk('public')->assertExists($produk->gambar);
    $this->getJson('/api/v1/public/produk/'.$produk->slug)->assertOk()
        ->assertJsonMissingPath('data.whatsapp')->assertJsonPath('data.whatsapp_url', fn ($u) => str_starts_with($u, 'https://wa.me/6281234567890?text='));
    $this->getJson('/api/v1/public/produk?tersedia=1')->assertOk()->assertJsonCount(1, 'data');
});

it('konten draft tidak tampil di publik dan cache dibuang saat data berubah', function () {
    actingAsRole(RoleName::Admin);
    $id = $this->postJson('/api/v1/admin/potensi', ['kategori' => 'perikanan', 'judul' => 'Keramba Mujair', 'konten' => '<p>ok</p><script>alert(1)</script>', 'is_published' => false])
        ->assertCreated()->json('data.id');

    $this->getJson('/api/v1/public/potensi')->assertOk()->assertJsonCount(0, 'data');
    $this->getJson('/api/v1/public/potensi/keramba-mujair')->assertNotFound();

    $this->putJson("/api/v1/admin/potensi/{$id}", ['is_published' => true])->assertOk();
    $this->getJson('/api/v1/public/potensi')->assertOk()->assertJsonCount(1, 'data')->assertJsonMissingPath('data.0.konten');
    expect($this->getJson('/api/v1/public/potensi/keramba-mujair')->json('data.konten'))->not->toContain('<script');
});

it('galeri: unggah banyak foto, ubah keterangan, hapus sebagian', function () {
    actingAsRole(RoleName::Admin);
    $res = $this->post('/api/v1/admin/galeri', [
        'judul' => 'Festival Danau', 'tanggal' => '2026-12-01',
        'foto' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg'), UploadedFile::fake()->image('c.jpg')],
    ], ['Accept' => 'application/json'])->assertCreated()->assertJsonCount(3, 'data.foto');

    $galeri = Galeri::with('foto')->firstOrFail();
    [$satu, $dua] = [$galeri->foto[0], $galeri->foto[1]];
    $this->post("/api/v1/admin/galeri/{$galeri->id}", [
        '_method' => 'PUT', 'hapus_foto' => [$satu->id], 'keterangan_foto' => [$dua->id => 'Tari tor-tor'],
        'foto' => [UploadedFile::fake()->image('d.jpg')],
    ], ['Accept' => 'application/json'])->assertOk()->assertJsonCount(3, 'data.foto')->assertJsonPath('data.foto.0.keterangan', 'Tari tor-tor');

    Storage::disk('public')->assertMissing($satu->path);
    $this->getJson('/api/v1/public/galeri')->assertOk()->assertJsonPath('data.0.jumlah_foto', 3)->assertJsonMissingPath('data.0.foto');
    $this->getJson('/api/v1/public/galeri/festival-danau')->assertOk()->assertJsonCount(3, 'data.foto');
});

it('cms katalog: halaman daftar dan form terbuka, simpan wisata dari textarea fasilitas', function () {
    $this->actingAs(cmsUser(RoleName::Admin));
    foreach (['lokasi', 'potensi', 'wisata', 'produk', 'galeri'] as $modul) {
        $this->get(route("cms.{$modul}.index"))->assertOk();
        $this->get(route("cms.{$modul}.create"))->assertOk();
    }

    $this->post(route('cms.wisata.store'), ['nama' => 'Bukit Pandang', 'fasilitas' => "Parkir\nToilet\n", 'is_published' => '1', 'is_unggulan' => '0'])
        ->assertRedirect(route('cms.wisata.index'));
    $wisata = Wisata::firstOrFail();
    expect($wisata->fasilitas)->toBe(['Parkir', 'Toilet']);
    $this->get(route('cms.wisata.edit', $wisata))->assertOk()->assertSee('Bukit Pandang');
});
