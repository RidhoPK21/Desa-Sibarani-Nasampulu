<?php

use App\Enums\RoleName;
use App\Models\Pengaduan;
use App\Models\PermohonanInformasi;
use App\Support\Uploads\FileStorage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;

beforeEach(fn () => Storage::fake(FileStorage::PRIVATE_DISK));

function kirimAduan(array $override = []): TestResponse
{
    return test()->postJson('/api/v1/public/pengaduan', array_merge([
        'nama' => 'Rina Sitorus', 'telepon' => '+62 812-3456-7890', 'kategori' => 'infrastruktur',
        'judul' => 'Jalan rusak', 'isi' => 'Jalan menuju dermaga rusak parah sejak bulan lalu.',
    ], $override));
}

function ajukanPpid(array $override = []): TestResponse
{
    return test()->postJson('/api/v1/public/permohonan-informasi', array_merge([
        'nama' => 'Budi Simanjuntak', 'nomor_identitas' => '1212010101010001', 'alamat' => 'Dusun I', 'telepon' => '081298765432',
        'rincian_informasi' => 'Salinan APBDes 2026', 'tujuan_penggunaan' => 'Penelitian', 'cara_memperoleh' => 'salinan_softcopy',
        'cara_mendapatkan' => 'langsung', 'persetujuan' => true,
    ], $override));
}

it('warga mengirim pengaduan dan melacaknya dengan nomor tiket + hp', function () {
    $res = kirimAduan(['lampiran' => UploadedFile::fake()->image('foto.jpg')])->assertCreated();
    $nomor = $res->json('data.nomor_tiket');
    expect($nomor)->toMatch('/^ADU-\d{8}-[A-Z0-9]{6}$/');

    $aduan = Pengaduan::query()->firstOrFail();
    expect($aduan->telepon)->toBe('081234567890')->and($aduan->status->value)->toBe('baru');
    Storage::disk(FileStorage::PRIVATE_DISK)->assertExists($aduan->lampiran_path);

    $this->getJson('/api/v1/public/pengaduan/lacak?'.http_build_query(['nomor' => $nomor, 'telepon' => '081234567890']))
        ->assertOk()->assertJsonPath('data.status.value', 'baru')->assertJsonMissingPath('data.telepon');
    $this->getJson('/api/v1/public/pengaduan/lacak?'.http_build_query(['nomor' => $nomor, 'telepon' => '081200000000']))->assertNotFound();
});

it('honeypot dan validasi menolak kiriman spam', function () {
    kirimAduan(['website' => 'http://spam.test'])->assertUnprocessable()->assertJsonValidationErrors('website');
    kirimAduan(['telepon' => '12345'])->assertUnprocessable()->assertJsonValidationErrors('telepon');
    expect(Pengaduan::count())->toBe(0);
});

it('kiriman publik dibatasi rate limit', function () {
    foreach (range(1, 5) as $_) {
        kirimAduan()->assertCreated();
    }
    kirimAduan()->assertTooManyRequests();
});

it('admin menanggapi pengaduan dan status final tidak bisa dibuka lagi', function () {
    kirimAduan()->assertCreated();
    $aduan = Pengaduan::query()->firstOrFail();
    $user = actingAsRole(RoleName::Operator);

    $this->getJson('/api/v1/admin/pengaduan')->assertOk()->assertJsonPath('meta.ringkasan.baru', 1);
    $this->putJson("/api/v1/admin/pengaduan/{$aduan->id}", ['status' => 'selesai'])->assertUnprocessable()->assertJsonValidationErrors('tanggapan');
    $this->putJson("/api/v1/admin/pengaduan/{$aduan->id}", ['status' => 'selesai', 'tanggapan' => 'Sudah diperbaiki.'])
        ->assertOk()->assertJsonPath('data.status.value', 'selesai');

    expect($aduan->fresh()->ditangani_oleh)->toBe($user->id);
    $this->putJson("/api/v1/admin/pengaduan/{$aduan->id}", ['status' => 'diproses'])->assertConflict();
    $this->deleteJson("/api/v1/admin/pengaduan/{$aduan->id}")->assertForbidden();
});

it('permohonan informasi mendapat batas waktu 10 hari kerja dan nik terenkripsi', function () {
    ajukanPpid()->assertCreated()->assertJsonPath('data.status.value', 'diterima');
    ajukanPpid(['cara_mendapatkan' => 'email'])->assertUnprocessable()->assertJsonValidationErrors('email');

    $p = PermohonanInformasi::query()->firstOrFail();
    expect($p->batas_waktu->isWeekend())->toBeFalse()
        ->and($p->batas_waktu->greaterThan(now()->addDays(11)))->toBeTrue()
        ->and(DB::table('permohonan_informasi')->value('nomor_identitas'))->not->toBe('1212010101010001')
        ->and($p->nomorIdentitasSamaran())->toBe('1212********0001');
});

it('permohonan dikabulkan dengan lampiran bisa diunduh lewat tautan bertanda tangan', function () {
    $nomor = ajukanPpid()->json('data.nomor_registrasi');
    $p = PermohonanInformasi::query()->firstOrFail();
    actingAsRole(RoleName::Admin);

    $this->putJson("/api/v1/admin/permohonan-informasi/{$p->id}", ['status' => 'diproses', 'perpanjang' => true])->assertOk();
    $this->putJson("/api/v1/admin/permohonan-informasi/{$p->id}", ['status' => 'diproses', 'perpanjang' => true])->assertConflict();
    $this->put("/api/v1/admin/permohonan-informasi/{$p->id}", [
        'status' => 'dikabulkan', 'jawaban' => 'Terlampir.', 'lampiran' => UploadedFile::fake()->create('apbdes.pdf', 100, 'application/pdf'),
    ], ['Accept' => 'application/json'])->assertOk();

    $url = $this->getJson('/api/v1/public/permohonan-informasi/lacak?'.http_build_query(['nomor' => $nomor, 'telepon' => '081298765432']))
        ->assertOk()->assertJsonPath('data.status.value', 'dikabulkan')->json('data.lampiran_url');
    expect($url)->toContain('signature=');
    $this->get($url)->assertOk();
    $this->get(strtok($url, '?'))->assertForbidden();
    $this->putJson("/api/v1/admin/permohonan-informasi/{$p->id}", ['status' => 'ditolak', 'alasan_penolakan' => 'x'])->assertConflict();
});

it('cms menampilkan daftar dan detail layanan warga', function () {
    kirimAduan()->assertCreated();
    ajukanPpid()->assertCreated();
    $this->actingAs(cmsUser(RoleName::Operator));

    $this->get(route('cms.pengaduan.index'))->assertOk()->assertSee('Jalan rusak');
    $this->get(route('cms.pengaduan.show', Pengaduan::first()))->assertOk()->assertSee('Rina Sitorus');
    $this->put(route('cms.pengaduan.update', Pengaduan::first()), ['status' => 'diproses', 'kategori' => 'infrastruktur'])
        ->assertRedirect(route('cms.pengaduan.show', Pengaduan::first()));
    $this->get(route('cms.permohonan-informasi.index'))->assertOk()->assertSee('Salinan APBDes 2026');
    $this->get(route('cms.permohonan-informasi.show', PermohonanInformasi::first()))->assertOk()->assertSee('1212********0001');
    $this->get(route('cms.dashboard'))->assertOk()->assertSee('Pengaduan Baru');
});
