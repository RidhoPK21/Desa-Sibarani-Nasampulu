<?php

use App\Enums\RoleName;
use App\Models\Dusun;

function dusunUji(array $attrs = []): Dusun
{
    return Dusun::query()->create(array_merge(['kode' => 'D'.random_int(10, 99), 'nama' => 'Dusun Uji', 'penduduk_laki' => 100, 'penduduk_perempuan' => 110], $attrs));
}

it('bansos: total dihitung otomatis, duplikat ditolak, infografis publik terangkum per tahun', function () {
    actingAsRole(RoleName::Operator);
    $base = ['tahun' => 2026, 'jenis' => 'blt_dd', 'nama_program' => 'BLT DD 2026', 'sumber_dana' => 'dana_desa', 'jumlah_penerima' => 40, 'nilai_per_penerima' => 3600000];

    $this->postJson('/api/v1/admin/bansos', $base)->assertCreated()->assertJsonPath('data.total_anggaran', 144000000);
    $this->postJson('/api/v1/admin/bansos', $base)->assertUnprocessable()->assertJsonValidationErrors('nama_program');
    $this->postJson('/api/v1/admin/bansos', ['tahun' => 2026, 'jenis' => 'pkh', 'nama_program' => 'PKH', 'sumber_dana' => 'apbn', 'jumlah_penerima' => 60, 'total_anggaran' => 180000000])->assertCreated();
    $this->postJson('/api/v1/admin/bansos', ['tahun' => 2025, 'jenis' => 'pkh', 'nama_program' => 'PKH', 'sumber_dana' => 'apbn', 'jumlah_penerima' => 55])->assertCreated();

    $this->getJson('/api/v1/public/infografis/bansos')->assertOk()
        ->assertJsonPath('data.tahun', 2026)
        ->assertJsonPath('data.tahun_tersedia', [2026, 2025])
        ->assertJsonPath('data.ringkasan', ['jumlah_program' => 2, 'jumlah_penerima' => 100, 'total_anggaran' => 324000000])
        ->assertJsonCount(2, 'data.per_sumber_dana')
        ->assertJsonPath('data.tren.0.tahun', 2025);
    $this->getJson('/api/v1/public/infografis/bansos?tahun=2025')->assertOk()->assertJsonPath('data.ringkasan.jumlah_penerima', 55);
});

it('stunting: validasi kasus vs balita, rekap desa unik, prevalensi publik', function () {
    actingAsRole(RoleName::Admin);
    [$a, $b] = [dusunUji(['kode' => 'DA']), dusunUji(['kode' => 'DB', 'nama' => 'Dusun B'])];

    $this->postJson('/api/v1/admin/stunting', ['tahun' => 2026, 'dusun_id' => $a->id, 'jumlah_balita' => 10, 'balita_stunting' => 12])
        ->assertUnprocessable()->assertJsonValidationErrors('balita_stunting');
    $this->postJson('/api/v1/admin/stunting', ['tahun' => 2026, 'dusun_id' => $a->id, 'jumlah_balita' => 40, 'balita_stunting' => 6])->assertCreated()->assertJsonPath('data.prevalensi_stunting', 15);
    $this->postJson('/api/v1/admin/stunting', ['tahun' => 2026, 'dusun_id' => $b->id, 'jumlah_balita' => 60, 'balita_stunting' => 4])->assertCreated();
    $this->postJson('/api/v1/admin/stunting', ['tahun' => 2026, 'dusun_id' => $b->id, 'jumlah_balita' => 1])->assertUnprocessable()->assertJsonValidationErrors('tahun');

    // tanpa baris rekap desa: dijumlah dari dusun
    $this->getJson('/api/v1/public/infografis/stunting')->assertOk()
        ->assertJsonPath('data.desa.jumlah_balita', 100)->assertJsonPath('data.desa.prevalensi_stunting', 10)
        ->assertJsonCount(2, 'data.per_dusun');

    // rekap desa resmi mengalahkan penjumlahan dusun, dan hanya boleh satu per tahun
    $this->postJson('/api/v1/admin/stunting', ['tahun' => 2026, 'jumlah_balita' => 110, 'balita_stunting' => 11])->assertCreated();
    $this->postJson('/api/v1/admin/stunting', ['tahun' => 2026, 'jumlah_balita' => 5])->assertUnprocessable();
    $this->getJson('/api/v1/public/infografis/stunting?tahun=2026')->assertOk()->assertJsonPath('data.desa.jumlah_balita', 110);
});

it('sdgs: simpan 18 tujuan sekaligus, nomor tujuan divalidasi, rata-rata publik', function () {
    actingAsRole(RoleName::Admin);
    $skor = array_combine(range(1, 18), array_fill(0, 18, 50));
    $skor[1] = 80;

    $this->putJson('/api/v1/admin/sdgs/2026', ['skor' => $skor])->assertOk()->assertJsonCount(18, 'data.tujuan')->assertJsonPath('data.tujuan.0.kategori', 'baik');
    $this->putJson('/api/v1/admin/sdgs/2026', ['skor' => ['19' => 50]])->assertUnprocessable();
    $this->putJson('/api/v1/admin/sdgs/2026', ['skor' => ['2' => 101]])->assertUnprocessable()->assertJsonValidationErrors('skor.2');
    $this->putJson('/api/v1/admin/sdgs/2026', ['skor' => ['18' => null]])->assertOk()->assertJsonPath('data.tujuan.17.skor', null);

    $this->getJson('/api/v1/admin/sdgs')->assertOk()->assertJsonPath('data.0.jumlah_tujuan', 17);
    $this->getJson('/api/v1/public/infografis/sdgs')->assertOk()->assertJsonPath('data.tahun', 2026)->assertJsonPath('data.rata_rata', 51.76);
    $this->deleteJson('/api/v1/admin/sdgs/2026')->assertOk();
    $this->deleteJson('/api/v1/admin/sdgs/2026')->assertNotFound();
});

it('penduduk: wajib pilih tidak melebihi penduduk, mutasi direkap per bulan', function () {
    actingAsRole(RoleName::Admin);
    $d = dusunUji();
    $this->putJson("/api/v1/admin/dusun/{$d->id}", ['wajib_pilih_laki' => 101])->assertUnprocessable()->assertJsonValidationErrors('wajib_pilih_laki');
    $this->putJson("/api/v1/admin/dusun/{$d->id}", ['wajib_pilih_laki' => 70, 'wajib_pilih_perempuan' => 80, 'penduduk_sementara' => 5])->assertOk();

    $this->postJson('/api/v1/admin/mutasi-penduduk', ['tahun' => 2026, 'bulan' => 3, 'lahir_laki' => 2, 'lahir_perempuan' => 1, 'meninggal_laki' => 1, 'pindah_perempuan' => 2])
        ->assertCreated()->assertJsonPath('data.selisih', 0);
    $this->postJson('/api/v1/admin/mutasi-penduduk', ['tahun' => 2026, 'bulan' => 3])->assertUnprocessable()->assertJsonValidationErrors('bulan');
    $this->postJson('/api/v1/admin/mutasi-penduduk', ['tahun' => (int) now()->year + 1, 'bulan' => 1])->assertUnprocessable();
    $this->postJson('/api/v1/admin/mutasi-penduduk', ['tahun' => 2026, 'bulan' => 3, 'dusun_id' => $d->id, 'datang_laki' => 4])->assertCreated();

    $this->getJson('/api/v1/public/infografis/penduduk?tahun=2026')->assertOk()
        ->assertJsonPath('data.wajib_pilih', ['laki' => 70, 'perempuan' => 80, 'total' => 150])
        ->assertJsonPath('data.penduduk_sementara', 5)
        ->assertJsonPath('data.mutasi.per_bulan.2', ['bulan' => 3, 'lahir' => 3, 'meninggal' => 1, 'datang' => 4, 'pindah' => 2])
        ->assertJsonPath('data.mutasi.pertumbuhan_alami', 2)
        ->assertJsonPath('data.mutasi.migrasi_neto', 2);
});

it('cms infografis: halaman terbuka dan sdgs bisa diisi dari form', function () {
    $this->actingAs(cmsUser(RoleName::Admin));
    foreach (['bansos', 'stunting', 'mutasi-penduduk'] as $modul) {
        $this->get(route("cms.{$modul}.index"))->assertOk();
        $this->get(route("cms.{$modul}.create"))->assertOk();
    }
    $this->get(route('cms.sdgs.index'))->assertOk();
    $this->post(route('cms.sdgs.create'), ['tahun' => 2026])->assertRedirect(route('cms.sdgs.edit', 2026));
    $this->get(route('cms.sdgs.edit', 2026))->assertOk()->assertSee('Desa Tanpa Kemiskinan');
    $this->put(route('cms.sdgs.update', 2026), ['skor' => ['1' => '70', '2' => '', '3' => '55.5']])->assertRedirect(route('cms.sdgs.index'));
    $this->get(route('cms.sdgs.index'))->assertOk()->assertSee('62,75');
});
