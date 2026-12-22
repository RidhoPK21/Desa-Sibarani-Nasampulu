<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Models\Apbdes;
use App\Models\Banner;
use App\Models\Bansos;
use App\Models\Berita;
use App\Models\DokumenPpid;
use App\Models\Dusun;
use App\Models\Galeri;
use App\Models\Idm;
use App\Models\Kegiatan;
use App\Models\Lembaga;
use App\Models\Lokasi;
use App\Models\MutasiPenduduk;
use App\Models\Pengaduan;
use App\Models\PerangkatDesa;
use App\Models\PermohonanInformasi;
use App\Models\Potensi;
use App\Models\Produk;
use App\Models\ProfilDesa;
use App\Models\Sdgs;
use App\Models\Stunting;
use App\Models\User;
use App\Models\Wisata;
use App\Services\Apbdes\ApbdesService;
use App\Services\Dusun\DusunService;
use App\Services\Pengaduan\PengaduanService;
use App\Services\PermohonanInformasi\PermohonanInformasiService;
use App\Services\Situs\PengaturanSitusService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

// data contoh untuk development; jangan dijalankan di production
class DemoDataSeeder extends Seeder
{
    public function run(ApbdesService $apbdes, DusunService $dusun): void
    {
        if (app()->isProduction()) {
            $this->command?->error('DemoDataSeeder tidak boleh dijalankan di production.');

            return;
        }

        $admin = User::query()->firstOrNew(['username' => 'admin']);
        $admin->fill(['name' => 'Administrator Desa', 'email' => 'admin@sibarani-nasampulu.desa.id', 'password' => 'password']);
        $admin->forceFill(['is_active' => true])->save();
        $admin->syncRoles([RoleName::SuperAdmin->value]);

        foreach ([['operator', 'Operator Desa', RoleName::Operator], ['sekdes', 'Sekretaris Desa', RoleName::Admin]] as [$username, $name, $role]) {
            $user = User::query()->firstOrNew(['username' => $username]);
            $user->fill(['name' => $name, 'email' => "{$username}@sibarani-nasampulu.desa.id", 'password' => 'password']);
            $user->forceFill(['is_active' => true])->save();
            $user->syncRoles([$role->value]);
        }

        ProfilDesa::current()->forceFill([
            'nama_desa' => 'Sibarani Nasampulu', 'kode_desa' => '12.12.04.2010', 'kecamatan' => 'Laguboti',
            'kabupaten' => 'Toba', 'provinsi' => 'Sumatera Utara', 'kode_pos' => '22381',
            'alamat_kantor' => 'Jl. Sisingamangaraja No. 1, Sibarani Nasampulu', 'telepon' => '0632 331234',
            'email' => 'kantor@sibarani-nasampulu.desa.id', 'luas_wilayah' => 4.75,
            'batas_utara' => 'Desa Pardinggaran', 'batas_selatan' => 'Desa Ompu Raja Hutapea',
            'batas_timur' => 'Desa Sitoluama', 'batas_barat' => 'Danau Toba',
            'latitude' => 2.3725, 'longitude' => 99.1468,
            'sejarah' => '<p>Desa Sibarani Nasampulu berdiri sejak masa marga Sibarani membuka perkampungan di tepi Danau Toba. Nama Nasampulu berarti "yang kesepuluh", merujuk pada keturunan ke-10 pendiri huta.</p>',
            'visi' => 'Terwujudnya Desa Sibarani Nasampulu yang maju, mandiri, dan berbudaya berlandaskan Dalihan Na Tolu.',
            'misi' => '<ol><li>Meningkatkan pelayanan publik yang transparan.</li><li>Mengembangkan pertanian dan pariwisata danau.</li><li>Melestarikan adat dan budaya Batak Toba.</li></ol>',
            'nama_kepala_desa' => 'Jonggi Sibarani',
            'kata_sambutan' => '<p>Horas! Selamat datang di website resmi Desa Sibarani Nasampulu. Website ini kami hadirkan sebagai sarana informasi dan keterbukaan bagi seluruh warga.</p>',
            'media_sosial' => ['facebook' => 'https://facebook.com/desasibarani', 'instagram' => 'https://instagram.com/desasibarani'],
            'updated_by' => $admin->id,
        ])->save();

        if (PerangkatDesa::query()->doesntExist()) {
            $perangkat = [
                ['Jonggi Sibarani', 'Kepala Desa'], ['Rosmawati Sitorus', 'Sekretaris Desa'], ['Hotman Siahaan', 'Kaur Keuangan'],
                ['Lamhot Hutapea', 'Kaur Perencanaan'], ['Dewi Simanjuntak', 'Kasi Pemerintahan'], ['Parlin Sibarani', 'Kasi Kesejahteraan'],
            ];
            foreach ($perangkat as $i => [$nama, $jabatan]) {
                PerangkatDesa::create(['nama' => $nama, 'jabatan' => $jabatan, 'urutan' => $i + 1, 'is_active' => true]);
            }
        }

        if (Banner::query()->doesntExist()) {
            foreach (['Selamat Datang di Desa Sibarani Nasampulu', 'Pesona Tepi Danau Toba', 'Transparansi APBDes 2026'] as $i => $judul) {
                Banner::create(['judul' => $judul, 'deskripsi' => 'Banner contoh '.($i + 1), 'gambar' => 'contoh/banner-'.($i + 1).'.webp', 'tautan' => '/', 'urutan' => $i + 1, 'is_active' => $i < 2]);
            }
        }

        if (Berita::query()->doesntExist()) {
            $judul = [
                'Gotong Royong Membersihkan Pantai Danau Toba', 'Penyaluran BLT Dana Desa Tahap I 2026', 'Musyawarah Desa Penetapan RKPDes 2027',
                'Pelatihan Tenun Ulos bagi Ibu PKK', 'Posyandu Balita Bulan Desember', 'Perbaikan Jalan Usaha Tani Dusun III',
                'Festival Budaya Huta Sibarani', 'Vaksinasi Ternak Gratis', 'Lomba Kebersihan Antar Dusun', 'Sosialisasi Pencegahan Stunting',
                'Peresmian Balai Desa Baru', 'Panen Raya Padi Sawah',
            ];
            foreach ($judul as $i => $j) {
                $b = new Berita(['judul' => $j, 'slug' => Str::slug($j), 'ringkasan' => "Ringkasan berita: {$j}.", 'konten' => "<p>{$j}. Kegiatan ini diikuti oleh warga desa dengan antusias.</p><p>Pemerintah desa mengucapkan terima kasih atas partisipasi seluruh masyarakat.</p>"]);
                $published = $i % 4 !== 3;
                $b->forceFill(['is_published' => $published, 'published_at' => $published ? now()->subDays($i * 3) : null, 'author_id' => $admin->id])->save();
            }
        }

        if (Kegiatan::query()->doesntExist()) {
            $kegiatan = [
                ['program_kerja', 'Pembangunan Drainase Dusun I', -30, -5], ['program_kerja', 'Pengadaan Bibit Kopi Arabika', -3, 20],
                ['kegiatan_kerja', 'Rapat Koordinasi Perangkat Desa', 2, null], ['kegiatan_kerja', 'Pesta Bona Taon', 14, 15],
                ['program_kerja', 'Pelatihan Digital UMKM', 30, 32], ['bantuan_sosial', 'Penyaluran Bantuan Sembako', -60, -60],
            ];
            foreach ($kegiatan as $i => [$jenis, $judul, $mulai, $selesai]) {
                $k = new Kegiatan(['jenis' => $jenis, 'judul' => $judul, 'slug' => Str::slug($judul), 'deskripsi' => "<p>{$judul} dilaksanakan oleh pemerintah desa bersama warga.</p>", 'lokasi' => 'Balai Desa Sibarani Nasampulu', 'tanggal_mulai' => now()->addDays($mulai)->toDateString(), 'tanggal_selesai' => $selesai === null ? null : now()->addDays($selesai)->toDateString(), 'dibatalkan' => false, 'is_published' => true]);
                $k->forceFill(['author_id' => $admin->id])->save();
            }
        }

        if (DokumenPpid::query()->doesntExist()) {
            $dok = [
                ['Laporan Realisasi APBDes 2025', 'berkala'], ['Peraturan Desa tentang APBDes 2026', 'berkala'],
                ['Pengumuman Penerima BLT Dana Desa', 'serta_merta'], ['Daftar Inventaris Aset Desa', 'setiap_saat'], ['SOP Pelayanan Administrasi', 'setiap_saat'],
            ];
            foreach ($dok as $i => [$judul, $jenis]) {
                $d = new DokumenPpid(['judul' => $judul, 'jenis' => $jenis, 'deskripsi' => "Dokumen {$judul}.", 'tahun' => 2026, 'tanggal_publikasi' => now()->subDays($i * 10)->toDateString(), 'is_published' => true]);
                $d->forceFill(['file_path' => 'contoh/dokumen-'.($i + 1).'.pdf', 'file_name' => Str::slug($judul).'.pdf', 'file_mime' => 'application/pdf', 'file_size' => 120000 + $i * 5000, 'author_id' => $admin->id])->save();
            }
        }

        if (Apbdes::query()->doesntExist()) {
            $items = fn (float $f) => [
                ['jenis' => 'pendapatan', 'uraian' => 'Dana Desa', 'anggaran' => round(980000000 * $f), 'realisasi' => round(600000000 * $f)],
                ['jenis' => 'pendapatan', 'uraian' => 'Alokasi Dana Desa', 'anggaran' => round(310000000 * $f), 'realisasi' => round(200000000 * $f)],
                ['jenis' => 'pendapatan', 'uraian' => 'Pendapatan Asli Desa', 'anggaran' => round(25000000 * $f), 'realisasi' => round(12000000 * $f)],
                ['jenis' => 'belanja', 'bidang' => 'penyelenggaraan_pemerintahan', 'uraian' => 'Penghasilan tetap dan tunjangan', 'anggaran' => round(420000000 * $f), 'realisasi' => round(300000000 * $f)],
                ['jenis' => 'belanja', 'bidang' => 'pelaksanaan_pembangunan', 'uraian' => 'Pembangunan jalan usaha tani', 'anggaran' => round(510000000 * $f), 'realisasi' => round(250000000 * $f)],
                ['jenis' => 'belanja', 'bidang' => 'pembinaan_kemasyarakatan', 'uraian' => 'Kegiatan PKK dan karang taruna', 'anggaran' => round(90000000 * $f), 'realisasi' => round(40000000 * $f)],
                ['jenis' => 'belanja', 'bidang' => 'pemberdayaan_masyarakat', 'uraian' => 'Pelatihan pertanian', 'anggaran' => round(120000000 * $f), 'realisasi' => round(60000000 * $f)],
                ['jenis' => 'belanja', 'bidang' => 'penanggulangan_bencana', 'uraian' => 'BLT Dana Desa', 'anggaran' => round(180000000 * $f), 'realisasi' => round(180000000 * $f)],
                ['jenis' => 'pembiayaan_penerimaan', 'uraian' => 'SiLPA tahun sebelumnya', 'anggaran' => round(15000000 * $f)],
            ];
            $apbdes->create(['tahun' => 2025, 'keterangan' => 'APBDes 2025', 'items' => $items(0.95)], $admin);
            $awal = $apbdes->create(['tahun' => 2026, 'keterangan' => 'APBDes awal 2026', 'items' => $items(1)], $admin);
            $apbdes->revise($awal, ['keterangan' => 'Penyesuaian Dana Desa', 'items' => $items(1.04)], $admin);
        }

        if (Idm::query()->doesntExist()) {
            foreach ([[2022, .61, .55, .58], [2023, .66, .58, .60], [2024, .70, .62, .63], [2025, .74, .66, .67], [2026, .78, .70, .71]] as [$tahun, $iks, $ike, $ikl]) {
                Idm::create(['tahun' => $tahun, 'skor_iks' => $iks, 'skor_ike' => $ike, 'skor_ikl' => $ikl]);
            }
        }

        if (Dusun::query()->doesntExist()) {
            $data = [['D01', 'Dusun I Lumban Sibarani', 'Marolop Sibarani', 92, 168, 175], ['D02', 'Dusun II Lumban Tonga', 'Bernat Sitorus', 81, 150, 158], ['D03', 'Dusun III Huta Nagodang', 'Rinto Siahaan', 74, 131, 140], ['D04', 'Dusun IV Tepi Danau', 'Lasma Hutapea', 68, 120, 126]];
            foreach ($data as $i => [$kode, $nama, $kadus, $kk, $l, $p]) {
                $f = ($l + $p) / 100;
                $dusun->create([
                    'kode' => $kode, 'nama' => $nama, 'kepala_dusun' => $kadus, 'jumlah_kk' => $kk, 'penduduk_laki' => $l, 'penduduk_perempuan' => $p, 'urutan' => $i + 1,
                    'statistik' => [
                        ['kategori' => 'agama', 'label' => 'Kristen Protestan', 'jumlah' => (int) round(80 * $f)],
                        ['kategori' => 'agama', 'label' => 'Katolik', 'jumlah' => (int) round(17 * $f)],
                        ['kategori' => 'agama', 'label' => 'Islam', 'jumlah' => (int) round(3 * $f)],
                        ['kategori' => 'pekerjaan', 'label' => 'Petani', 'jumlah' => (int) round(45 * $f)],
                        ['kategori' => 'pekerjaan', 'label' => 'Nelayan', 'jumlah' => (int) round(12 * $f)],
                        ['kategori' => 'pekerjaan', 'label' => 'Wiraswasta', 'jumlah' => (int) round(10 * $f)],
                        ['kategori' => 'pendidikan', 'label' => 'SD', 'jumlah' => (int) round(30 * $f)],
                        ['kategori' => 'pendidikan', 'label' => 'SMP', 'jumlah' => (int) round(25 * $f)],
                        ['kategori' => 'pendidikan', 'label' => 'SMA', 'jumlah' => (int) round(30 * $f)],
                        ['kategori' => 'pendidikan', 'label' => 'Perguruan Tinggi', 'jumlah' => (int) round(8 * $f)],
                    ],
                ]);
            }
        }
        $this->layananWarga();
        $this->katalog();
        $this->infografis();
        $this->kelembagaan();
    }

    // aduan & permohonan ppid contoh dengan status beragam, dibuat lewat service agar nomor/batas waktu valid
    private function layananWarga(): void
    {
        if (Pengaduan::query()->exists()) {
            return;
        }
        $aduan = app(PengaduanService::class);
        $ppid = app(PermohonanInformasiService::class);
        $petugas = User::query()->where('username', 'sekdes')->first() ?? User::query()->firstOrFail();

        $daftarAduan = [
            ['Lampu jalan padam di Dusun II', 'infrastruktur', 'Sudah seminggu lampu jalan dekat gereja padam, rawan saat malam hari.', 'Dusun II dekat gereja', 'selesai', 'Lampu sudah diganti oleh petugas pada hari Jumat. Terima kasih atas laporannya.'],
            ['Sampah menumpuk di tepi danau', 'kebersihan', 'Tumpukan sampah plastik di tepi danau dekat dermaga belum diangkut.', 'Dermaga Sibarani', 'diproses', 'Sudah dijadwalkan gotong royong bersama karang taruna.'],
            ['Jalan berlubang menuju sekolah', 'infrastruktur', 'Jalan menuju SD berlubang besar dan tergenang saat hujan.', 'Jalan Lintas Sekolah', 'baru', null],
            ['Pelayanan surat keterangan lambat', 'pelayanan', 'Pengurusan surat keterangan usaha memakan waktu lebih dari seminggu.', null, 'baru', null],
            ['Usulan posyandu lansia', 'kesehatan', 'Mohon diadakan posyandu lansia rutin setiap bulan di Dusun III.', 'Dusun III', 'ditolak', 'Posyandu lansia sudah berjalan setiap Kamis minggu kedua di balai desa.'],
            ['Anjing liar berkeliaran', 'keamanan', 'Beberapa anjing liar sering mengejar anak-anak sepulang sekolah.', 'Dusun I', 'baru', null],
        ];
        foreach ($daftarAduan as $i => [$judul, $kategori, $isi, $lokasi, $status, $tanggapan]) {
            $item = $aduan->submit(['nama' => fake('id_ID')->name(), 'telepon' => '0812'.str_pad((string) (31000000 + $i * 7919), 8, '0', STR_PAD_LEFT), 'email' => null,
                'kategori' => $kategori, 'judul' => $judul, 'isi' => $isi, 'lokasi' => $lokasi], null, '127.0.0.1', 'seeder');
            $item->forceFill(['created_at' => now()->subDays(20 - $i * 3)])->saveQuietly();
            if ($status !== 'baru') {
                $aduan->tanggapi($item, ['status' => $status, 'tanggapan' => $tanggapan], $petugas);
            }
        }

        $daftarPpid = [
            ['Salinan APBDes Tahun 2025 beserta realisasinya', 'Bahan penelitian skripsi tentang transparansi anggaran desa', 'dikabulkan', 'Salinan APBDes 2025 dan laporan realisasi semester I terlampir.'],
            ['Daftar penerima BLT Dana Desa 2026', 'Pengawasan penyaluran bantuan', 'ditolak', null],
            ['Dokumen RPJMDes 2022-2028', 'Kajian perencanaan pembangunan', 'diproses', null],
            ['Notulen musyawarah desa terakhir', 'Informasi untuk warga dusun', 'diterima', null],
        ];
        foreach ($daftarPpid as $i => [$rincian, $tujuan, $status, $jawaban]) {
            $item = $ppid->submit(['nama' => fake('id_ID')->name(), 'nomor_identitas' => '12120'.str_pad((string) (40000000000 + $i), 11, '0', STR_PAD_LEFT),
                'alamat' => 'Desa Sibarani Nasampulu', 'pekerjaan' => 'Mahasiswa', 'telepon' => '08133100000'.$i, 'email' => "pemohon{$i}@example.com",
                'rincian_informasi' => $rincian, 'tujuan_penggunaan' => $tujuan, 'cara_memperoleh' => 'salinan_softcopy', 'cara_mendapatkan' => 'email'], '127.0.0.1', 'seeder');
            if ($status !== 'diterima') {
                $ppid->proses($item, ['status' => $status, 'jawaban' => $jawaban,
                    'alasan_penolakan' => $status === 'ditolak' ? 'Memuat data pribadi penerima yang dikecualikan (Pasal 17 huruf h UU 14/2008); rekap jumlah penerima per dusun dapat diberikan.' : null], null, $petugas);
            }
        }
        // satu permohonan lama yang belum dijawab supaya indikator keterlambatan terlihat
        PermohonanInformasi::query()->where('status', 'diterima')->update(['created_at' => now()->subDays(20), 'batas_waktu' => now()->subDays(3)->toDateString()]);
    }

    // gambar contoh polos (gd) agar katalog demo tidak kosong; dibuat sekali di disk public
    private function gambarContoh(int $i, string $label): string
    {
        $path = "contoh/katalog-{$i}.webp";
        $disk = Storage::disk('public');
        if (! $disk->exists($path)) {
            $warna = [[34, 139, 87], [30, 110, 160], [190, 120, 40], [120, 70, 150], [60, 140, 140], [170, 60, 70]][$i % 6];
            $img = imagecreatetruecolor(800, 600);
            for ($y = 0; $y < 600; $y++) {
                $k = 1 - $y / 1200;
                imageline($img, 0, $y, 800, $y, imagecolorallocate($img, (int) ($warna[0] * $k), (int) ($warna[1] * $k), (int) ($warna[2] * $k)));
            }
            imagestring($img, 5, 30, 560, mb_strimwidth($label, 0, 60), imagecolorallocate($img, 255, 255, 255));
            ob_start();
            imagewebp($img, null, 80);
            $disk->put($path, (string) ob_get_clean());
            imagedestroy($img);
        }

        return $path;
    }

    private function katalog(): void
    {
        if (Lokasi::query()->exists()) {
            return;
        }
        [$lat, $lng] = [config('desa.peta.lat'), config('desa.peta.lng')];
        $dusun = Dusun::query()->orderBy('urutan')->pluck('id')->all();
        $g = 0;

        $lokasi = [
            ['kantor_pemerintahan', 'Kantor Kepala Desa Sibarani Nasampulu', 'Senin–Jumat 08.00–15.00', 0.0000, 0.0000],
            ['kantor_pemerintahan', 'Balai Desa / Jambur Serbaguna', null, 0.0006, 0.0009],
            ['pendidikan', 'SD Negeri 173 Sibarani', 'Senin–Sabtu 07.15–13.00', 0.0021, -0.0013],
            ['pendidikan', 'PAUD Tunas Harapan', 'Senin–Jumat 08.00–11.00', -0.0012, 0.0018],
            ['pendidikan', 'SMP Negeri 2 (terdekat)', null, 0.0045, 0.0032],
            ['kesehatan', 'Poskesdes Sibarani Nasampulu', 'Senin–Sabtu 08.00–14.00', -0.0008, -0.0011],
            ['kesehatan', 'Posyandu Melati Dusun II', 'Kamis minggu ke-2', 0.0017, 0.0024],
            ['ibadah', 'HKBP Sibarani Nasampulu', null, 0.0010, -0.0025],
            ['ibadah', 'Gereja Katolik Stasi Santo Yosef', null, -0.0027, 0.0006],
            ['ibadah', 'Musala Al-Ikhlas', null, 0.0033, -0.0030],
            ['usaha', 'Pasar Tradisional Onan Sibarani', 'Selasa & Jumat 06.00–12.00', -0.0018, 0.0035],
            ['usaha', 'BUMDes Maju Bersama', 'Senin–Sabtu 08.00–16.00', 0.0004, 0.0016],
            ['fasilitas_umum', 'Lapangan Sepak Bola Desa', null, -0.0035, -0.0019],
            ['fasilitas_umum', 'Dermaga Perahu Warga', null, -0.0049, 0.0042],
        ];
        foreach ($lokasi as $i => [$kategori, $nama, $jam, $dLat, $dLng]) {
            $item = Lokasi::create(['kategori' => $kategori, 'nama' => $nama, 'alamat' => 'Desa Sibarani Nasampulu', 'dusun_id' => $dusun[$i % max(count($dusun), 1)] ?? null,
                'latitude' => round($lat + $dLat, 7), 'longitude' => round($lng + $dLng, 7), 'jam_operasional' => $jam, 'is_published' => true,
                'slug' => Str::slug($nama)]);
            if ($i < 6) {
                $item->forceFill(['gambar' => $this->gambarContoh($g++, $nama)])->saveQuietly();
            }
        }

        $potensi = [
            ['perikanan', 'Budidaya Ikan Mujair dan Nila Keramba', 'Lebih dari 40 keramba jaring apung dikelola kelompok nelayan dengan hasil rata-rata 3 ton per bulan.'],
            ['pertanian', 'Sawah Irigasi dan Padi Varietas Lokal', 'Sekitar 85 hektar sawah tadah hujan dan irigasi dengan dua kali panen setahun.'],
            ['perkebunan', 'Kopi Arabika dan Kemiri', 'Kebun kopi rakyat di lereng perbukitan dengan potensi pengolahan pascapanen.'],
            ['peternakan', 'Ternak Babi dan Ayam Kampung', 'Usaha ternak skala rumah tangga yang menopang ekonomi keluarga.'],
            ['kerajinan', 'Tenun Ulos Tradisional', 'Penenun ulos turun-temurun dengan motif khas Toba yang bernilai jual tinggi.'],
            ['pariwisata', 'Wisata Tepi Danau dan Budaya Batak', 'Panorama Danau Toba, rumah adat, dan atraksi budaya yang dapat dikembangkan.'],
        ];
        foreach ($potensi as $i => [$kategori, $judul, $ringkasan]) {
            $item = Potensi::create(['kategori' => $kategori, 'judul' => $judul, 'slug' => Str::slug($judul), 'ringkasan' => $ringkasan,
                'konten' => "<p>{$ringkasan}</p><p>Pemerintah desa mendorong pengembangan melalui pelatihan, akses permodalan BUMDes, dan promosi digital.</p>", 'urutan' => $i + 1, 'is_published' => true]);
            $item->forceFill(['gambar' => $this->gambarContoh($g++, $judul)])->saveQuietly();
        }

        $wisata = [
            ['Pantai Pasir Putih Sibarani', 'Pantai berpasir putih di tepi Danau Toba, cocok untuk berenang dan piknik keluarga.', 5000, 'Setiap hari 08.00–18.00', ['Parkir', 'Toilet', 'Gazebo', 'Warung'], true, -0.0052, 0.0047],
            ['Bukit Pandang Nasampulu', 'Titik pandang matahari terbit dengan panorama danau dan perbukitan.', 0, 'Setiap hari 05.00–19.00', ['Parkir', 'Spot foto'], true, 0.0061, -0.0043],
            ['Rumah Adat Batak Toba', 'Rumah bolon peninggalan leluhur yang masih terawat dan bisa dikunjungi.', 10000, 'Sabtu–Minggu 09.00–17.00', ['Pemandu', 'Toilet'], false, 0.0015, 0.0005],
            ['Air Terjun Sipangko', 'Air terjun kecil di tengah hutan, akses jalan setapak sekitar 20 menit.', null, null, ['Jalur trekking'], false, null, null],
        ];
        foreach ($wisata as [$nama, $ringkasan, $harga, $jam, $fasilitas, $unggulan, $dLat, $dLng]) {
            $item = Wisata::create(['nama' => $nama, 'slug' => Str::slug($nama), 'ringkasan' => $ringkasan, 'konten' => "<p>{$ringkasan}</p>", 'alamat' => 'Desa Sibarani Nasampulu',
                'latitude' => $dLat === null ? null : round($lat + $dLat, 7), 'longitude' => $dLng === null ? null : round($lng + $dLng, 7),
                'harga_tiket' => $harga, 'jam_buka' => $jam, 'fasilitas' => $fasilitas, 'kontak' => '081260000001', 'is_unggulan' => $unggulan, 'is_published' => true]);
            $item->forceFill(['gambar' => $this->gambarContoh($g++, $nama)])->saveQuietly();
        }

        $produk = [
            ['makanan', 'Kacang Sihobuk Sangrai', 35000, 40000, 'per 500 gram', 'UMKM Boru Sitorus', true],
            ['makanan', 'Mie Gomak Kering', 25000, null, 'per bungkus', 'Dapur Opung', true],
            ['minuman', 'Kopi Arabika Sibarani', 60000, null, 'per 250 gram', 'Kelompok Tani Kopi Nasampulu', true],
            ['kerajinan', 'Ulos Ragi Hotang', 750000, 850000, 'per lembar', 'Sanggar Tenun Nasampulu', true],
            ['fashion', 'Syal Tenun Motif Toba', 150000, null, 'per helai', 'Sanggar Tenun Nasampulu', true],
            ['hasil_perikanan', 'Ikan Mujair Segar', 35000, null, 'per kg', 'Kelompok Nelayan Danau Sejahtera', true],
            ['hasil_tani', 'Andaliman Kering', 45000, null, 'per 100 gram', 'UMKM Rempah Toba', false],
            ['jasa', 'Sewa Perahu Wisata', 250000, null, 'per jam', 'Perahu Wisata Pak Simanjuntak', true],
        ];
        foreach ($produk as $i => [$kategori, $nama, $harga, $coret, $satuan, $usaha, $tersedia]) {
            $item = Produk::create(['kategori' => $kategori, 'nama' => $nama, 'slug' => Str::slug($nama), 'deskripsi' => "<p>{$nama} produksi warga Desa Sibarani Nasampulu.</p>",
                'harga' => $harga, 'harga_coret' => $coret, 'satuan' => $satuan, 'nama_usaha' => $usaha, 'pemilik' => null, 'whatsapp' => '0812600000'.str_pad((string) ($i + 10), 2, '0', STR_PAD_LEFT),
                'alamat' => 'Desa Sibarani Nasampulu', 'is_tersedia' => $tersedia, 'is_published' => true]);
            $item->forceFill(['gambar' => $this->gambarContoh($g++, $nama)])->saveQuietly();
        }

        $album = [['Festival Budaya Danau Toba 2026', 40, 6], ['Gotong Royong Bersih Pantai', 25, 4], ['Musyawarah Desa RKPDes 2027', 10, 3]];
        foreach ($album as [$judul, $hariLalu, $jumlah]) {
            $galeri = Galeri::create(['judul' => $judul, 'slug' => Str::slug($judul), 'deskripsi' => "Dokumentasi {$judul}.", 'tanggal' => now()->subDays($hariLalu)->toDateString(), 'is_published' => true]);
            for ($n = 1; $n <= $jumlah; $n++) {
                $galeri->foto()->create(['path' => $this->gambarContoh($g++, "{$judul} #{$n}"), 'keterangan' => "Foto {$n}", 'urutan' => $n]);
            }
        }
    }

    private function infografis(): void
    {
        if (Bansos::query()->exists()) {
            return;
        }
        $dusun = Dusun::query()->orderBy('urutan')->get();
        foreach ($dusun as $i => $d) {
            $d->update([
                'wajib_pilih_laki' => (int) round($d->penduduk_laki * 0.68),
                'wajib_pilih_perempuan' => (int) round($d->penduduk_perempuan * 0.70),
                'penduduk_sementara' => 3 + $i * 2,
            ]);
        }

        $program = [
            ['pkh', 'Program Keluarga Harapan', 'apbn', 62, 3000000],
            ['bpnt', 'Bantuan Pangan Non Tunai (Sembako)', 'apbn', 95, 2400000],
            ['blt_dd', 'BLT Dana Desa', 'dana_desa', 40, 3600000],
            ['pip', 'Program Indonesia Pintar', 'apbn', 58, 750000],
            ['pbi_jk', 'PBI Jaminan Kesehatan', 'apbn', 410, 504000],
            ['bansos_daerah', 'Bantuan Lansia Kabupaten', 'apbd_kabupaten', 25, 1200000],
        ];
        foreach ([2024, 2025, 2026] as $k => $tahun) {
            foreach ($program as $j => [$jenis, $nama, $sumber, $penerima, $nilai]) {
                Bansos::create(['tahun' => $tahun, 'jenis' => $jenis, 'nama_program' => "{$nama} {$tahun}", 'sumber_dana' => $sumber,
                    'jumlah_penerima' => max(0, $penerima + ($k - 1) * (3 + $j)), 'nilai_per_penerima' => $nilai]);
            }

            // prevalensi turun tiap tahun
            foreach ($dusun as $i => $d) {
                $balita = 22 + $i * 6;
                Stunting::create(['tahun' => $tahun, 'dusun_id' => $d->id, 'jumlah_balita' => $balita,
                    'balita_stunting' => max(1, (int) round($balita * (0.21 - $k * 0.035 + $i * 0.01))),
                    'balita_wasting' => 1 + ($i % 2), 'balita_underweight' => 2 + $i % 3, 'jumlah_baduta' => (int) round($balita * 0.4),
                    'ibu_hamil' => 4 + $i, 'ibu_hamil_kek' => $i % 2, 'keluarga_berisiko' => 8 + $i * 3 - $k]);
            }
        }

        foreach ([2025 => 0, 2026 => 4] as $tahun => $naik) {
            foreach (range(1, 18) as $t) {
                Sdgs::create(['tahun' => $tahun, 'tujuan' => $t, 'skor' => min(100, 38 + (($t * 37) % 45) + $naik)]);
            }
        }

        foreach ([2025, 2026] as $tahun) {
            $sampai = $tahun === (int) now()->year ? (int) now()->month : 12;
            foreach (range(1, $sampai) as $bulan) {
                $acak = ($bulan * 7 + $tahun) % 5;
                MutasiPenduduk::create(['tahun' => $tahun, 'bulan' => $bulan,
                    'lahir_laki' => $acak % 3, 'lahir_perempuan' => ($acak + 1) % 3, 'meninggal_laki' => $acak % 2, 'meninggal_perempuan' => ($bulan % 4 === 0) ? 1 : 0,
                    'datang_laki' => $acak % 2, 'datang_perempuan' => ($acak + 2) % 3, 'pindah_laki' => ($acak + 1) % 2, 'pindah_perempuan' => $acak % 2]);
            }
        }
    }

    private function kelembagaan(): void
    {
        // sotk: kelompok & atasan ditebak dari jabatan perangkat contoh
        $perangkat = PerangkatDesa::query()->get();
        $kades = $perangkat->first(fn ($p) => str_contains($p->jabatan, 'Kepala Desa'));
        $sekdes = $perangkat->first(fn ($p) => str_contains($p->jabatan, 'Sekretaris'));
        foreach ($perangkat as $p) {
            [$kelompok, $atasan] = match (true) {
                $p->is($kades) => ['pimpinan', null],
                $p->is($sekdes) => ['sekretariat', $kades?->id],
                str_starts_with($p->jabatan, 'Kaur') => ['sekretariat', $sekdes?->id],
                str_starts_with($p->jabatan, 'Kepala Dusun') => ['kewilayahan', $kades?->id],
                default => ['pelaksana_teknis', $kades?->id],
            };
            $p->update(['kelompok' => $kelompok, 'atasan_id' => $atasan]);
        }

        if (! Lembaga::query()->exists()) {
            $lembaga = [
                ['bpd', 'Badan Permusyawaratan Desa', 'BPD', 'Menyalurkan aspirasi masyarakat, membahas dan menyepakati Perdes bersama Kepala Desa, serta mengawasi kinerja pemerintah desa.', 'Permendagri 110/2016', [['Ketua', 'M. Simanjuntak'], ['Wakil Ketua', 'R. Hutapea'], ['Sekretaris', 'L. Sibarani'], ['Anggota', 'T. Pardede'], ['Anggota', 'S. Manurung']]],
                ['lpm', 'Lembaga Pemberdayaan Masyarakat', 'LPM', 'Mitra pemerintah desa dalam menyusun rencana pembangunan partisipatif dan menggerakkan swadaya gotong royong.', 'Permendagri 18/2018', [['Ketua', 'H. Situmorang'], ['Sekretaris', 'D. Sitorus'], ['Bendahara', 'E. Napitupulu']]],
                ['pkk', 'Tim Penggerak PKK', 'TP-PKK', 'Menggerakkan 10 program pokok PKK untuk kesejahteraan keluarga, termasuk posyandu dan pencegahan stunting.', null, [['Ketua', 'Ny. Sibarani'], ['Wakil Ketua', 'Ny. Sitorus'], ['Sekretaris', 'R. Simatupang'], ['Bendahara', 'M. Siahaan']]],
                ['karang_taruna', 'Karang Taruna Nasampulu Bersatu', 'Karang Taruna', 'Wadah pengembangan generasi muda: olahraga, seni budaya, kewirausahaan, dan aksi sosial.', 'Permensos 25/2019', [['Ketua', 'A. Sibarani'], ['Sekretaris', 'J. Marpaung'], ['Bendahara', 'N. Lumbantobing']]],
                ['linmas', 'Satuan Perlindungan Masyarakat', 'Linmas', 'Membantu ketenteraman, ketertiban, dan penanggulangan bencana di tingkat desa.', null, [['Kepala Satuan', 'P. Sinaga']]],
                ['bumdes', 'BUMDes Maju Bersama', 'BUMDes', 'Mengelola unit usaha desa: simpan pinjam, penyewaan perahu wisata, dan pemasaran produk UMKM.', 'PP 11/2021', [['Direktur', 'B. Siregar'], ['Sekretaris', 'K. Tampubolon'], ['Bendahara', 'F. Sitompul']]],
            ];
            foreach ($lembaga as $i => [$jenis, $nama, $singkatan, $ringkasan, $dasar, $pengurus]) {
                $l = Lembaga::create(['jenis' => $jenis, 'nama' => $nama, 'singkatan' => $singkatan, 'slug' => Str::slug($nama), 'ringkasan' => $ringkasan,
                    'konten' => "<p>{$ringkasan}</p>", 'dasar_hukum' => $dasar, 'alamat' => 'Kantor Desa Sibarani Nasampulu', 'urutan' => $i + 1, 'is_published' => true]);
                foreach ($pengurus as $u => [$jabatan, $orang]) {
                    $l->pengurus()->create(['jabatan' => $jabatan, 'nama' => $orang, 'urutan' => $u + 1]);
                }
            }
        }

        $pengaturan = app(PengaturanSitusService::class)->get();
        if (empty($pengaturan->kontak_penting)) {
            $pengaturan->update([
                'kontak_penting' => [
                    ['nama' => 'Kantor Desa', 'nomor' => '0632-000000', 'keterangan' => 'Jam kerja'],
                    ['nama' => 'Poskesdes', 'nomor' => '081260000101', 'keterangan' => 'Bidan desa'],
                    ['nama' => 'Puskesmas Kecamatan', 'nomor' => '0632-000001', 'keterangan' => '24 jam'],
                    ['nama' => 'Polsek', 'nomor' => '110', 'keterangan' => 'Darurat'],
                    ['nama' => 'Pemadam Kebakaran', 'nomor' => '113', 'keterangan' => 'Darurat'],
                    ['nama' => 'Ambulans', 'nomor' => '119', 'keterangan' => 'Darurat'],
                ],
                'tautan_terkait' => [
                    ['label' => 'Kementerian Desa PDTT', 'url' => 'https://kemendesa.go.id'],
                    ['label' => 'Sistem Informasi Desa (SID) Kemendesa', 'url' => 'https://sid.kemendesa.go.id'],
                ],
                'teks_berjalan' => 'Selamat datang di website resmi Desa Sibarani Nasampulu. Pelayanan administrasi buka Senin–Jumat pukul 08.00–15.00.',
            ]);
        }

        if (! DB::table('statistik_kunjungan')->exists()) {
            $rows = [];
            for ($i = 59; $i >= 0; $i--) {
                $tgl = now()->subDays($i);
                $dasar = 40 + (int) (20 * sin($i / 4)) + ($tgl->isWeekend() ? 25 : 0) + (60 - $i);
                $rows[] = ['tanggal' => $tgl->toDateString(), 'kunjungan' => $dasar * 3, 'pengunjung' => $dasar];
            }
            DB::table('statistik_kunjungan')->insert($rows);
        }
    }
}
