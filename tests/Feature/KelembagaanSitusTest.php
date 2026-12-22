<?php

use App\Enums\RoleName;
use App\Models\Lembaga;
use App\Models\PerangkatDesa;
use App\Models\Wisata;
use Illuminate\Support\Facades\DB;

it('sotk: atasan membentuk pohon dan struktur melingkar ditolak', function () {
    actingAsRole(RoleName::Admin);
    $kades = $this->postJson('/api/v1/admin/perangkat-desa', ['nama' => 'J. Sibarani', 'jabatan' => 'Kepala Desa', 'kelompok' => 'pimpinan'])->assertCreated()->json('data.id');
    $sekdes = $this->postJson('/api/v1/admin/perangkat-desa', ['nama' => 'R. Sitorus', 'jabatan' => 'Sekretaris Desa', 'kelompok' => 'sekretariat', 'atasan_id' => $kades])->assertCreated()->json('data.id');
    $this->postJson('/api/v1/admin/perangkat-desa', ['nama' => 'M. Pardede', 'jabatan' => 'Kaur Keuangan', 'kelompok' => 'sekretariat', 'atasan_id' => $sekdes])->assertCreated();

    $this->putJson("/api/v1/admin/perangkat-desa/{$kades}", ['atasan_id' => $sekdes])->assertUnprocessable()->assertJsonValidationErrors('atasan_id');
    $this->putJson("/api/v1/admin/perangkat-desa/{$kades}", ['atasan_id' => $kades])->assertUnprocessable();

    $bagan = $this->getJson('/api/v1/public/sotk')->assertOk();
    expect($bagan->json('data.bagan'))->toHaveCount(1)
        ->and($bagan->json('data.bagan.0.jabatan'))->toBe('Kepala Desa')
        ->and($bagan->json('data.bagan.0.bawahan.0.bawahan.0.jabatan'))->toBe('Kaur Keuangan')
        ->and(collect($bagan->json('data.per_kelompok'))->pluck('value')->all())->toBe(['pimpinan', 'sekretariat']);
});

it('lembaga: pengurus disimpan berurutan dan diganti utuh saat update', function () {
    actingAsRole(RoleName::Operator);
    $id = $this->postJson('/api/v1/admin/lembaga', ['jenis' => 'bpd', 'nama' => 'Badan Permusyawaratan Desa', 'singkatan' => 'BPD',
        'pengurus' => [['jabatan' => 'Ketua', 'nama' => 'A'], ['jabatan' => 'Sekretaris', 'nama' => 'B']]])
        ->assertCreated()->assertJsonCount(2, 'data.pengurus')->json('data.id');

    $this->putJson("/api/v1/admin/lembaga/{$id}", ['pengurus' => [['jabatan' => 'Ketua', 'nama' => 'C']]])->assertOk()->assertJsonPath('data.pengurus', [['nama' => 'C', 'jabatan' => 'Ketua']]);
    $this->putJson("/api/v1/admin/lembaga/{$id}", ['ringkasan' => 'baru'])->assertOk()->assertJsonCount(1, 'data.pengurus');
    $this->putJson("/api/v1/admin/lembaga/{$id}", ['pengurus' => [['jabatan' => 'Ketua']]])->assertUnprocessable()->assertJsonValidationErrors('pengurus.0.nama');

    $this->getJson('/api/v1/public/lembaga?kategori=bpd')->assertOk()->assertJsonPath('data.0.jumlah_pengurus', 1)->assertJsonMissingPath('data.0.pengurus');
    $this->getJson('/api/v1/public/lembaga/badan-permusyawaratan-desa')->assertOk()->assertJsonPath('data.pengurus.0.nama', 'C');
    $this->deleteJson("/api/v1/admin/lembaga/{$id}")->assertForbidden();
});

it('pengaturan situs: jam layanan 7 hari, status buka dihitung, baris kosong dibuang', function () {
    actingAsRole(RoleName::Admin);
    $this->putJson('/api/v1/admin/pengaturan', ['jam_layanan' => [['hari' => 'senin', 'buka' => '15:00', 'tutup' => '08:00']]])
        ->assertUnprocessable()->assertJsonValidationErrors('jam_layanan.0.tutup');
    $this->putJson('/api/v1/admin/pengaturan', [
        'jam_layanan' => [['hari' => 'senin', 'buka' => '08:00', 'tutup' => '15:00']],
        'kontak_penting' => [['nama' => 'Puskesmas', 'nomor' => '0632-12345'], ['nama' => '', 'nomor' => '']],
        'tautan_terkait' => [['label' => 'Kemendesa', 'url' => 'javascript:alert(1)']],
    ])->assertUnprocessable()->assertJsonValidationErrors('tautan_terkait.0.url');
    $this->putJson('/api/v1/admin/pengaturan', [
        'jam_layanan' => [['hari' => 'senin', 'buka' => '08:00', 'tutup' => '15:00']],
        'kontak_penting' => [['nama' => 'Puskesmas', 'nomor' => '0632-12345'], ['nama' => '', 'nomor' => '']],
    ])->assertOk()->assertJsonCount(7, 'data.jam_layanan')->assertJsonCount(1, 'data.kontak_penting')->assertJsonPath('data.jam_layanan.1.buka', null);

    $this->travelTo(now()->next('Monday')->setTime(9, 0));
    $this->getJson('/api/v1/public/pengaturan')->assertOk()->assertJsonPath('data.status_layanan.buka', true);
    $this->travelTo(now()->setTime(16, 0));
    $this->getJson('/api/v1/public/pengaturan')->assertOk()->assertJsonPath('data.status_layanan.buka', false);
});

it('kunjungan: pengunjung unik per hari, bot diabaikan, statistik bisa disembunyikan', function () {
    $ua = ['User-Agent' => 'Mozilla/5.0 (Windows NT 10.0)'];
    $this->postJson('/api/v1/public/kunjungan', [], $ua)->assertNoContent();
    $this->postJson('/api/v1/public/kunjungan', [], $ua)->assertNoContent();
    $this->postJson('/api/v1/public/kunjungan', [], ['User-Agent' => 'Mozilla/5.0 (iPhone)'])->assertNoContent();
    $this->postJson('/api/v1/public/kunjungan', [], ['User-Agent' => 'Googlebot/2.1'])->assertNoContent();

    $row = DB::table('statistik_kunjungan')->first();
    expect((int) $row->kunjungan)->toBe(3)->and((int) $row->pengunjung)->toBe(2);
    $this->getJson('/api/v1/public/statistik-kunjungan')->assertOk()
        ->assertJsonPath('data.hari_ini', ['kunjungan' => 3, 'pengunjung' => 2])->assertJsonCount(30, 'data.harian_30_hari');

    actingAsRole(RoleName::Admin);
    $this->putJson('/api/v1/admin/pengaturan', ['tampilkan_statistik_kunjungan' => false])->assertOk();
    $this->getJson('/api/v1/public/statistik-kunjungan')->assertNotFound();
    $this->getJson('/api/v1/admin/statistik-kunjungan')->assertOk();
});

it('pencarian global hanya mengembalikan konten terpublikasi', function () {
    Wisata::query()->create(['nama' => 'Pantai Danau Biru', 'slug' => 'pantai-danau-biru', 'is_published' => true]);
    Wisata::query()->create(['nama' => 'Danau Rahasia', 'slug' => 'danau-rahasia', 'is_published' => false]);
    Lembaga::query()->create(['jenis' => 'pkk', 'nama' => 'PKK Danau', 'slug' => 'pkk-danau', 'is_published' => true]);

    $res = $this->getJson('/api/v1/public/cari?q=danau')->assertOk()->assertJsonPath('data.total', 2);
    expect(array_keys($res->json('data.hasil')))->toBe(['wisata', 'lembaga']);
    $this->getJson('/api/v1/public/cari?q=danau&jenis=lembaga')->assertOk()->assertJsonPath('data.total', 1);
    $this->getJson('/api/v1/public/cari?q=da')->assertUnprocessable();
    $this->getJson('/api/v1/public/cari?q=danau&jenis=users')->assertUnprocessable();
    $this->getJson('/api/v1/public/cari?q=100%25')->assertOk()->assertJsonPath('data.total', 0);
});

it('cms: lembaga dengan pengurus, pengaturan, dan dashboard pengunjung', function () {
    $this->actingAs(cmsUser(RoleName::Admin));
    $this->get(route('cms.lembaga.create'))->assertOk();
    $this->post(route('cms.lembaga.store'), ['jenis' => 'pkk', 'nama' => 'TP PKK', 'pengurus' => [['jabatan' => 'Ketua', 'nama' => 'Ny. A']], 'is_published' => '1'])
        ->assertRedirect(route('cms.lembaga.index'));
    $lembaga = Lembaga::firstOrFail();
    expect($lembaga->pengurus()->count())->toBe(1);
    $this->put(route('cms.lembaga.update', $lembaga), ['jenis' => 'pkk', 'nama' => 'TP PKK', 'pengurus' => ''])->assertRedirect();
    expect($lembaga->pengurus()->count())->toBe(0);

    $this->get(route('cms.pengaturan.edit'))->assertOk()->assertSee('Jam Layanan');
    $this->put(route('cms.pengaturan.update'), ['jam_layanan' => [['hari' => 'senin', 'buka' => '08:00', 'tutup' => '15:00']], 'teks_berjalan' => 'Halo'])
        ->assertRedirect(route('cms.pengaturan.edit'));
    $this->get(route('cms.dashboard'))->assertOk()->assertSee('Pengunjung Website');
    $this->get(route('cms.perangkat-desa.create'))->assertOk()->assertSee('Atasan Langsung');
    expect(PerangkatDesa::count())->toBe(0);
});
