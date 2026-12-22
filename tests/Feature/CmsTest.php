<?php

use App\Enums\RoleName;
use App\Models\Apbdes;
use App\Models\Berita;
use App\Models\Dusun;
use App\Models\Idm;
use App\Models\Kegiatan;
use App\Models\PerangkatDesa;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function cmsUser(RoleName $role, array $attrs = []): User
{
    $user = User::factory()->create($attrs);
    $user->assignRole($role->value);

    return $user->fresh();
}

beforeEach(fn () => Storage::fake('public'));

it('tamu diarahkan ke login dan root ke cms', function () {
    $this->get('/')->assertRedirect('/cms');
    $this->get('/cms')->assertRedirect(route('login'));
    $this->get(route('login'))->assertOk()->assertSee('Masuk');
});

it('login cms dengan username, gagal dengan password salah, akun nonaktif ditolak', function () {
    $user = cmsUser(RoleName::Admin, ['username' => 'sekdes', 'password' => 'Rahasia#2026']);

    $this->post(route('login.attempt'), ['login' => 'sekdes', 'password' => 'salah'])->assertSessionHasErrors('login');
    $this->assertGuest();

    $this->post(route('login.attempt'), ['login' => 'sekdes', 'password' => 'Rahasia#2026'])->assertRedirect(route('cms.dashboard'));
    $this->assertAuthenticatedAs($user);

    $this->post(route('cms.logout'))->assertRedirect(route('login'));
    $user->forceFill(['is_active' => false])->save();
    $this->post(route('login.attempt'), ['login' => 'sekdes', 'password' => 'Rahasia#2026'])->assertSessionHasErrors('login');
    $this->assertGuest();
});

it('sesi pengguna yang dinonaktifkan langsung berakhir', function () {
    $user = cmsUser(RoleName::Admin);
    $this->actingAs($user)->get('/cms')->assertOk();
    $user->forceFill(['is_active' => false])->save();

    $this->actingAs($user)->get('/cms')->assertRedirect(route('login'));
});

it('semua halaman cms tampil untuk super admin dengan data demo', function () {
    $this->seed(DemoDataSeeder::class);
    $admin = User::where('username', 'admin')->first();
    $this->actingAs($admin);

    $pages = [
        route('cms.dashboard'), route('cms.akun.edit'), route('cms.profil-desa.edit'),
        route('cms.perangkat-desa.index'), route('cms.perangkat-desa.create'),
        route('cms.banner.index'), route('cms.banner.create'),
        route('cms.berita.index'), route('cms.berita.index', ['status' => 'draft', 'search' => 'a']), route('cms.berita.create'),
        route('cms.berita.edit', Berita::first()),
        route('cms.kegiatan.index'), route('cms.kegiatan.index', ['jenis' => '', 'status' => 'berlangsung']), route('cms.kegiatan.create'),
        route('cms.kegiatan.edit', Kegiatan::first()),
        route('cms.dokumen-ppid.index'), route('cms.dokumen-ppid.create'),
        route('cms.apbdes.index'), route('cms.apbdes.create'),
        route('cms.apbdes.show', Apbdes::where('is_aktif', true)->first()),
        route('cms.apbdes.edit', Apbdes::where('is_aktif', true)->first()),
        route('cms.apbdes.createRevision', Apbdes::where('is_aktif', true)->first()),
        route('cms.idm.index'), route('cms.idm.create'), route('cms.idm.edit', Idm::first()),
        route('cms.dusun.index'), route('cms.dusun.create'), route('cms.dusun.edit', Dusun::first()),
        route('cms.users.index'), route('cms.users.create'), route('cms.users.edit', $admin), route('cms.users.edit', User::where('username', 'operator')->first()),
        route('cms.roles.index'), route('cms.roles.create'), route('cms.roles.edit', Role::findByName('operator', 'web')),
        route('cms.activity-logs.index'), route('cms.error-logs.index'),
    ];

    foreach ($pages as $url) {
        $this->get($url)->assertOk();
    }
});

it('operator hanya melihat menu yang diizinkan dan ditolak di modul lain', function () {
    $this->actingAs(cmsUser(RoleName::Operator));

    $this->get('/cms')->assertOk()->assertSee('Berita')->assertDontSee('Role &amp; Hak Akses', false)->assertDontSee(route('cms.users.index'));
    $this->get(route('cms.users.index'))->assertRedirect(route('cms.dashboard'))->assertSessionHas('error');
    $this->get(route('cms.apbdes.create'))->assertRedirect(route('cms.dashboard'));
});

it('operator membuat berita jadi draft dan tidak bisa publish', function () {
    $this->actingAs(cmsUser(RoleName::Operator));

    $this->post(route('cms.berita.store'), ['judul' => 'TEST - Draft CMS', 'konten' => '<p>Isi</p><script>x</script>', 'is_published' => '1'])
        ->assertRedirect(route('cms.berita.index'));
    $berita = Berita::where('judul', 'TEST - Draft CMS')->first();
    expect($berita->is_published)->toBeFalse()->and($berita->konten)->not->toContain('<script');

    $this->patch(route('cms.berita.publish', $berita), ['is_published' => 1])->assertRedirect()->assertSessionHas('error');
    expect($berita->fresh()->is_published)->toBeFalse();
});

it('admin mengelola berita dengan gambar dan menghapusnya', function () {
    $this->actingAs(cmsUser(RoleName::Admin));

    $this->post(route('cms.berita.store'), [
        'judul' => 'TEST - Berita Gambar', 'konten' => '<p>x</p>', 'is_published' => '1', 'gambar' => UploadedFile::fake()->image('a.jpg', 800, 600),
    ])->assertRedirect(route('cms.berita.index'));
    $berita = Berita::where('judul', 'TEST - Berita Gambar')->first();
    expect($berita->is_published)->toBeTrue();
    Storage::disk('public')->assertExists($berita->gambar);

    $this->put(route('cms.berita.update', $berita), ['judul' => 'TEST - Berita Gambar', 'konten' => '<p>y</p>', 'hapus_gambar' => '1', 'is_published' => '0'])->assertRedirect();
    expect($berita->fresh()->gambar)->toBeNull()->and($berita->fresh()->is_published)->toBeFalse();

    $this->delete(route('cms.berita.destroy', $berita))->assertRedirect(route('cms.berita.index'));
    expect(Berita::find($berita->id))->toBeNull();
});

it('validasi gagal kembali ke form dengan pesan', function () {
    $this->actingAs(cmsUser(RoleName::Admin));

    $this->from(route('cms.kegiatan.create'))
        ->post(route('cms.kegiatan.store'), ['judul' => '', 'jenis' => 'ngawur', 'tanggal_mulai' => '2026-05-10', 'tanggal_selesai' => '2026-05-01'])
        ->assertRedirect(route('cms.kegiatan.create'))
        ->assertSessionHasErrors(['judul', 'jenis', 'tanggal_selesai']);
});

it('apbdes dibuat, dikoreksi, lalu diterbitkan perubahan lewat cms', function () {
    $this->actingAs(cmsUser(RoleName::Admin));
    $items = [
        ['jenis' => 'pendapatan', 'uraian' => 'Dana Desa', 'anggaran' => '1000000', 'realisasi' => ''],
        ['jenis' => 'belanja', 'bidang' => 'pelaksanaan_pembangunan', 'uraian' => 'Jalan', 'anggaran' => '800000', 'realisasi' => '100000'],
    ];

    $this->post(route('cms.apbdes.store'), ['tahun' => 2026, 'items' => $items])->assertRedirect();
    $apbdes = Apbdes::where('tahun', 2026)->first();

    $items[0]['realisasi'] = '500000';
    $this->put(route('cms.apbdes.update', $apbdes), ['keterangan' => 'Isi realisasi', 'items' => $items])->assertRedirect(route('cms.apbdes.show', $apbdes));
    expect($apbdes->fresh()->versi)->toBe(1);

    $this->post(route('cms.apbdes.revise', $apbdes), ['items' => $items])->assertSessionHasErrors('keterangan');
    $this->post(route('cms.apbdes.revise', $apbdes), ['keterangan' => 'Perubahan', 'items' => $items])->assertRedirect();
    expect(Apbdes::where('tahun', 2026)->where('is_aktif', true)->value('versi'))->toBe(2);
});

it('dusun: statistik kategori yang dihapus di form ikut terhapus', function () {
    $this->actingAs(cmsUser(RoleName::Admin));
    $this->post(route('cms.dusun.store'), ['kode' => 'D09', 'nama' => 'TEST - Dusun', 'jumlah_kk' => 1, 'penduduk_laki' => 1, 'penduduk_perempuan' => 1,
        'statistik' => [['kategori' => 'agama', 'label' => 'Kristen', 'jumlah' => 2], ['kategori' => 'usia', 'label' => '0-5', 'jumlah' => 1]]])->assertRedirect();
    $dusun = Dusun::where('kode', 'D09')->first();

    $this->put(route('cms.dusun.update', $dusun), ['kode' => 'D09', 'nama' => 'TEST - Dusun', 'jumlah_kk' => 1, 'penduduk_laki' => 1, 'penduduk_perempuan' => 1,
        'statistik' => [['kategori' => 'agama', 'label' => 'Kristen', 'jumlah' => 3]]])->assertRedirect();

    expect($dusun->statistik()->count())->toBe(1);
});

it('urutan perangkat desa bisa diubah', function () {
    $this->actingAs(cmsUser(RoleName::Admin));
    $this->post(route('cms.perangkat-desa.store'), ['nama' => 'TEST - A', 'jabatan' => 'Kepala Desa', 'is_active' => '1']);
    $this->post(route('cms.perangkat-desa.store'), ['nama' => 'TEST - B', 'jabatan' => 'Sekretaris', 'is_active' => '1']);
    $ids = PerangkatDesa::orderBy('urutan')->pluck('id')->reverse()->values()->all();

    $this->put(route('cms.perangkat-desa.reorder'), ['ids' => $ids])->assertRedirect()->assertSessionHas('success');
    expect(PerangkatDesa::orderBy('urutan')->first()->nama)->toBe('TEST - B');
});

it('role: super-admin tidak bisa diubah, role kustom dibuat dengan permission dicentang', function () {
    $this->actingAs(cmsUser(RoleName::SuperAdmin));

    $this->put(route('cms.roles.update', Role::findByName('super-admin', 'web')), ['description' => 'x'])->assertRedirect()->assertSessionHas('error');
    $this->post(route('cms.roles.store'), ['name' => 'redaktur', 'permissions' => ['berita.view', 'berita.publish']])->assertRedirect(route('cms.roles.index'));

    $role = Role::findByName('redaktur', 'web');
    $this->put(route('cms.roles.update', $role), ['description' => 'Redaksi'])->assertRedirect();
    expect($role->fresh()->permissions)->toHaveCount(0);
});

it('user: edit tanpa password tidak mengubah password; tidak bisa hapus diri sendiri', function () {
    $me = cmsUser(RoleName::SuperAdmin);
    $this->actingAs($me);
    $target = cmsUser(RoleName::Operator, ['password' => 'Lama#Sekali2026']);
    $hash = $target->password;

    $this->put(route('cms.users.update', $target), ['name' => 'TEST - Ganti Nama', 'email' => $target->email, 'password' => '', 'password_confirmation' => '', 'roles' => ['operator'], 'is_active' => '1'])
        ->assertRedirect(route('cms.users.index'));
    expect($target->fresh()->password)->toBe($hash)->and($target->fresh()->name)->toBe('TEST - Ganti Nama');

    $this->put(route('cms.users.update', $me), ['name' => 'Saya', 'email' => $me->email, 'is_active' => '1'])->assertRedirect(route('cms.users.index'));
    $this->delete(route('cms.users.destroy', $me))->assertSessionHas('error');
    expect(User::find($me->id))->not->toBeNull();
});

it('ganti password akun sendiri tetap login', function () {
    $user = cmsUser(RoleName::Operator, ['password' => 'Rahasia#2026']);
    $this->actingAs($user);

    $this->put(route('cms.akun.password'), ['current_password' => 'salah', 'password' => 'BaruLebih#Aman2027', 'password_confirmation' => 'BaruLebih#Aman2027'])
        ->assertSessionHasErrorsIn('password', 'current_password');
    $this->put(route('cms.akun.password'), ['current_password' => 'Rahasia#2026', 'password' => 'BaruLebih#Aman2027', 'password_confirmation' => 'BaruLebih#Aman2027'])
        ->assertSessionHas('success');
    $this->get(route('cms.akun.edit'))->assertOk();
});
