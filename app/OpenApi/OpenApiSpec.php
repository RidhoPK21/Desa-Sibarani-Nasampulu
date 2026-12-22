<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'API Website Desa Sibarani Nasampulu',
    description: "REST API untuk website & CMS desa.\n\n"
        ."- **Public** (`/api/v1/public/*`): tanpa login, hanya data yang dipublikasikan, di-cache.\n"
        ."- **Auth** (`/api/v1/auth/*`): login menghasilkan Bearer token (Laravel Sanctum) yang kedaluwarsa otomatis.\n"
        ."- **Admin** (`/api/v1/admin/*`): wajib Bearer token, setiap endpoint dijaga permission (Spatie) dengan format `modul.aksi`.\n\n"
        .'Semua response memakai envelope `{success, message, data, meta, links, error_id, errors}`. '
        .'Error 5xx mengembalikan `error_id` yang tercatat di log server.'
)]
#[OA\Server(url: L5_SWAGGER_CONST_HOST, description: 'Server aktif')]
#[OA\SecurityScheme(securityScheme: 'bearerAuth', type: 'http', scheme: 'bearer', bearerFormat: 'Sanctum', description: 'Token dari POST /api/v1/auth/login. Contoh: `Bearer 1|desa_xxxx`')]
#[OA\Tag(name: 'Auth', description: 'Login, logout, profil akun')]
#[OA\Tag(name: 'Public', description: 'Data publik untuk website warga')]
#[OA\Tag(name: 'Admin - Dashboard')]
#[OA\Tag(name: 'Admin - Referensi', description: 'Opsi dropdown/enum untuk form CMS')]
#[OA\Tag(name: 'Admin - Profil Desa')]
#[OA\Tag(name: 'Admin - Perangkat Desa')]
#[OA\Tag(name: 'Admin - Banner')]
#[OA\Tag(name: 'Admin - Berita')]
#[OA\Tag(name: 'Admin - Kegiatan')]
#[OA\Tag(name: 'Admin - Dokumen PPID')]
#[OA\Tag(name: 'Admin - APBDes')]
#[OA\Tag(name: 'Admin - IDM')]
#[OA\Tag(name: 'Admin - Dusun')]
#[OA\Tag(name: 'Admin - Pengguna')]
#[OA\Tag(name: 'Admin - Role & Permission')]
#[OA\Tag(name: 'Admin - Log')]
#[OA\Tag(name: 'Admin - Kelembagaan', description: 'Lembaga desa & pengurus (SOTK lewat perangkat desa)')]
#[OA\Tag(name: 'Admin - Situs', description: 'Pengaturan situs & statistik kunjungan')]
#[OA\Tag(name: 'Public - Kelembagaan', description: 'Bagan SOTK dan lembaga desa')]
#[OA\Tag(name: 'Public - Situs', description: 'Pengaturan situs, pencatatan & statistik kunjungan, pencarian global')]
#[OA\Tag(name: 'Admin - Infografis', description: 'Bansos, stunting, SDGs Desa, mutasi penduduk')]
#[OA\Tag(name: 'Public - Infografis', description: 'Payload siap grafik; parameter tahun opsional (default data terbaru)')]
#[OA\Tag(name: 'Admin - Katalog Desa', description: 'Peta/lokasi, potensi, wisata, produk UMKM, galeri')]
#[OA\Tag(name: 'Public - Katalog Desa', description: 'Peta interaktif, potensi, wisata, belanja UMKM, galeri')]
#[OA\Tag(name: 'Admin - Layanan Warga', description: 'Pengaduan dan permohonan informasi publik dari warga')]
#[OA\Tag(name: 'Public - Layanan Warga', description: 'Form pengaduan & permohonan informasi tanpa login, dibatasi rate limit')]
#[OA\Response(response: 'BadRequest', description: 'Permintaan tidak dapat diproses', content: new OA\JsonContent(allOf: [new OA\Schema(ref: '#/components/schemas/ErrorEnvelope')], example: ['success' => false, 'message' => 'Permintaan tidak dapat diproses.', 'data' => null, 'meta' => null, 'error_id' => null, 'errors' => null]))]
#[OA\Response(response: 'Unauthorized', description: 'Token tidak ada, salah, atau kedaluwarsa', content: new OA\JsonContent(allOf: [new OA\Schema(ref: '#/components/schemas/ErrorEnvelope')], example: ['success' => false, 'message' => 'Sesi tidak valid atau sudah berakhir. Silakan login kembali.', 'data' => null, 'meta' => null, 'error_id' => null, 'errors' => null]))]
#[OA\Response(response: 'Forbidden', description: 'Tidak memiliki permission / akun nonaktif', content: new OA\JsonContent(allOf: [new OA\Schema(ref: '#/components/schemas/ErrorEnvelope')], example: ['success' => false, 'message' => 'Anda tidak memiliki akses untuk tindakan ini.', 'data' => null, 'meta' => null, 'error_id' => null, 'errors' => null]))]
#[OA\Response(response: 'NotFound', description: 'Data tidak ditemukan', content: new OA\JsonContent(allOf: [new OA\Schema(ref: '#/components/schemas/ErrorEnvelope')], example: ['success' => false, 'message' => 'Data tidak ditemukan.', 'data' => null, 'meta' => null, 'error_id' => null, 'errors' => null]))]
#[OA\Response(response: 'Conflict', description: 'Konflik aturan bisnis', content: new OA\JsonContent(allOf: [new OA\Schema(ref: '#/components/schemas/ErrorEnvelope')], example: ['success' => false, 'message' => 'Tindakan bertentangan dengan aturan data.', 'data' => null, 'meta' => null, 'error_id' => null, 'errors' => null]))]
#[OA\Response(response: 'ValidationError', description: 'Validasi gagal', content: new OA\JsonContent(allOf: [new OA\Schema(ref: '#/components/schemas/ErrorEnvelope')], example: ['success' => false, 'message' => 'Data yang dikirim tidak valid.', 'data' => null, 'meta' => null, 'error_id' => null, 'errors' => ['judul' => ['Kolom judul wajib diisi.']]]))]
#[OA\Response(response: 'TooManyRequests', description: 'Rate limit terlampaui (lihat header Retry-After)', content: new OA\JsonContent(allOf: [new OA\Schema(ref: '#/components/schemas/ErrorEnvelope')], example: ['success' => false, 'message' => 'Terlalu banyak permintaan. Silakan coba lagi nanti.', 'data' => null, 'meta' => null, 'error_id' => null, 'errors' => null]))]
#[OA\Response(response: 'ServerError', description: 'Kesalahan server; error_id tercatat di error_logs', content: new OA\JsonContent(allOf: [new OA\Schema(ref: '#/components/schemas/ErrorEnvelope')], example: ['success' => false, 'message' => 'Terjadi kesalahan pada server, silakan coba lagi.', 'data' => null, 'meta' => null, 'error_id' => '0193f1b2-8c1d-7a3e-9f00-1b2c3d4e5f60', 'errors' => null]))]
#[OA\Parameter(parameter: 'Page', name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', minimum: 1), example: 1)]
#[OA\Parameter(parameter: 'PerPage', name: 'per_page', in: 'query', required: false, description: 'Maks 50 (publik) / 100 (admin)', schema: new OA\Schema(type: 'integer', minimum: 1), example: 15)]
#[OA\Parameter(parameter: 'Search', name: 'search', in: 'query', required: false, schema: new OA\Schema(type: 'string', maxLength: 100), example: 'gotong royong')]
#[OA\Parameter(parameter: 'Id', name: 'id', in: 'path', required: true, description: 'UUID data', schema: new OA\Schema(type: 'string', format: 'uuid'), example: '9d7b1c2e-1111-4a8f-9b1a-000000000001')]
#[OA\Parameter(parameter: 'JenisKegiatan', name: 'jenis', in: 'query', required: false, schema: new OA\Schema(type: 'string', enum: ['kegiatan_kerja', 'program_kerja', 'bantuan_sosial']), examples: [
    new OA\Examples(example: 'kegiatan_kerja', summary: 'Kegiatan Kerja', value: 'kegiatan_kerja'),
    new OA\Examples(example: 'program_kerja', summary: 'Program Kerja', value: 'program_kerja'),
    new OA\Examples(example: 'bantuan_sosial', summary: 'Bantuan Sosial', value: 'bantuan_sosial'),
])]
#[OA\Parameter(parameter: 'StatusKegiatan', name: 'status', in: 'query', required: false, schema: new OA\Schema(type: 'string', enum: ['akan_datang', 'berlangsung', 'selesai', 'dibatalkan']), examples: [
    new OA\Examples(example: 'akan_datang', summary: 'Akan datang', value: 'akan_datang'),
    new OA\Examples(example: 'berlangsung', summary: 'Berlangsung', value: 'berlangsung'),
    new OA\Examples(example: 'selesai', summary: 'Selesai', value: 'selesai'),
    new OA\Examples(example: 'dibatalkan', summary: 'Dibatalkan', value: 'dibatalkan'),
])]
#[OA\Parameter(parameter: 'JenisPpid', name: 'jenis', in: 'query', required: false, schema: new OA\Schema(type: 'string', enum: ['berkala', 'serta_merta', 'setiap_saat', 'dasar_hukum']), examples: [
    new OA\Examples(example: 'berkala', summary: 'Informasi Berkala', value: 'berkala'),
    new OA\Examples(example: 'serta_merta', summary: 'Informasi Serta Merta', value: 'serta_merta'),
    new OA\Examples(example: 'setiap_saat', summary: 'Informasi Setiap Saat', value: 'setiap_saat'),
])]
#[OA\Parameter(parameter: 'KategoriLokasi', name: 'kategori', in: 'query', required: false, schema: new OA\Schema(type: 'string', enum: ['kantor_pemerintahan', 'pendidikan', 'kesehatan', 'ibadah', 'usaha', 'wisata', 'fasilitas_umum']))]
#[OA\Parameter(parameter: 'KategoriPotensi', name: 'kategori', in: 'query', required: false, schema: new OA\Schema(type: 'string', enum: ['pertanian', 'perkebunan', 'perikanan', 'peternakan', 'pariwisata', 'kerajinan', 'sumber_daya_alam', 'lainnya']))]
#[OA\Parameter(parameter: 'KategoriProduk', name: 'kategori', in: 'query', required: false, schema: new OA\Schema(type: 'string', enum: ['makanan', 'minuman', 'kerajinan', 'hasil_tani', 'hasil_perikanan', 'fashion', 'jasa', 'lainnya']))]
#[OA\Parameter(parameter: 'DusunId', name: 'dusun_id', in: 'query', required: false, schema: new OA\Schema(type: 'string', format: 'uuid'))]
#[OA\Parameter(parameter: 'Unggulan', name: 'unggulan', in: 'query', required: false, description: 'Hanya wisata unggulan', schema: new OA\Schema(type: 'boolean'))]
#[OA\Parameter(parameter: 'Tersedia', name: 'tersedia', in: 'query', required: false, description: 'Filter ketersediaan produk', schema: new OA\Schema(type: 'boolean'))]
#[OA\Parameter(parameter: 'JenisLembaga', name: 'kategori', in: 'query', required: false, description: 'Jenis lembaga', schema: new OA\Schema(type: 'string', enum: ['bpd', 'lpm', 'pkk', 'karang_taruna', 'linmas', 'posyandu', 'bumdes', 'lembaga_adat', 'kelompok_tani', 'lainnya']))]
#[OA\Parameter(parameter: 'Tahun', name: 'tahun', in: 'query', required: false, schema: new OA\Schema(type: 'integer'), example: 2026)]
class OpenApiSpec {}
