# Website Desa Sibarani Nasampulu — Backend & CMS API

Aplikasi Laravel 12 tunggal (menggantikan microservice auth/info/statistic/content lama). Aplikasi ada di root repo; Laragon melayani `public/` otomatis di `http://desa-sibarani-nasampulu.test`.

Stack: PHP 8.2, MySQL 8, Redis (cache, session, queue), Sanctum (bearer token), Spatie Permission, Spatie Activitylog, L5-Swagger, HTMLPurifier.

## Setup di Laragon

```bash
composer install
cp .env.example .env
php artisan key:generate
# buat database `desa_sibarani` (utf8mb4) di MySQL Laragon, nyalakan Redis
php artisan migrate --seed       # role, permission, super admin, profil desa awal
php artisan storage:link
php artisan l5-swagger:generate
```

Super admin dari `SUPERADMIN_USERNAME` / `SUPERADMIN_EMAIL` / `SUPERADMIN_PASSWORD` di `.env`. Bila password kosong, seeder membuat password acak dan menampilkannya sekali di terminal — segera ganti lewat `PUT /api/v1/auth/password`.

Scheduler (`php artisan schedule:work` atau cron `schedule:run`) membersihkan token kedaluwarsa, activity log lama, dan error log > 90 hari.

## CMS (Blade, template Falcon)

- Buka `http://cms-desasibarani.test` → login → `/cms`.
- Login sesi (cookie) dengan CSRF; hak akses memakai permission Spatie yang sama dengan API, menu sidebar menyesuaikan role.
- Data contoh untuk development: `php artisan db:seed --class=DemoDataSeeder` (menolak jalan di production). Membuat akun `admin` (super-admin), `sekdes` (admin), `operator` (operator), semuanya berpassword `password`, plus profil desa, perangkat, banner, berita, kegiatan, dokumen PPID, APBDes 2025–2026, IDM, dan dusun. Ganti password ini sebelum server dipakai orang lain.

## API

- Dokumentasi Swagger: `/api/documentation` (aktif jika `SWAGGER_ENABLED=true`; matikan di production).
- `api/v1/auth/*` — login (rate limit 5/menit per akun+IP), profil, ganti password, logout.
- `api/v1/public/*` — data publik untuk website (hanya konten yang sudah tayang, di-cache Redis).
- `api/v1/admin/*` — CMS, butuh `Authorization: Bearer <token>` dan permission `modul.aksi`.

Role bawaan:

| Role | Akses |
|---|---|
| super-admin | semua, termasuk user, role, error log |
| admin | semua modul konten & data desa, tanpa user/role/error log |
| operator | lihat/tambah/ubah konten; tanpa hapus, publish, keuangan |

Semua response memakai format `{ success, message, data, meta, links, errors, error_id }`. Error 500 tidak pernah mengirim pesan asli; detailnya tersimpan di tabel `error_logs` dan dicari lewat `error_id`.

## Tes

```bash
php vendor/bin/pest
```

Tes memakai SQLite in-memory, tidak menyentuh database Laragon.
