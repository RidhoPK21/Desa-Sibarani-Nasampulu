<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->uuid('id')->primary();
            // nomor tiket untuk warga melacak status; acak agar tidak bisa ditebak berurutan
            $table->string('nomor_tiket', 30)->unique();
            $table->string('nama', 150);
            // telepon disimpan ternormalisasi (08xxx) untuk verifikasi pelacakan
            $table->string('telepon', 20)->index();
            $table->string('email')->nullable();
            $table->string('kategori', 30)->index();
            $table->string('judul', 200);
            $table->text('isi');
            $table->string('lokasi')->nullable();
            $table->string('lampiran_path')->nullable();
            $table->string('lampiran_name')->nullable();
            $table->string('lampiran_mime', 120)->nullable();
            $table->unsignedInteger('lampiran_size')->nullable();
            $table->string('status', 20)->default('baru')->index();
            $table->text('tanggapan')->nullable();
            $table->foreignUuid('ditangani_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('ditanggapi_at')->nullable();
            $table->timestamp('selesai_at')->nullable();
            // catatan internal petugas, tidak pernah ditampilkan ke warga
            $table->text('catatan_internal')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'created_at']);
        });

        Schema::create('permohonan_informasi', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nomor_registrasi', 30)->unique();
            $table->string('nama', 150);
            // nik/no identitas dienkripsi di model (data pribadi)
            $table->text('nomor_identitas');
            $table->string('alamat', 500);
            $table->string('pekerjaan', 100)->nullable();
            $table->string('telepon', 20)->index();
            $table->string('email')->nullable();
            $table->text('rincian_informasi');
            $table->text('tujuan_penggunaan');
            $table->string('cara_memperoleh', 30);
            $table->string('cara_mendapatkan', 30);
            $table->string('status', 30)->default('diterima')->index();
            // UU 14/2008: jawaban paling lambat 10 hari kerja, dapat diperpanjang 7 hari kerja
            $table->date('batas_waktu');
            $table->boolean('diperpanjang')->default(false);
            $table->text('jawaban')->nullable();
            $table->text('alasan_penolakan')->nullable();
            $table->string('lampiran_path')->nullable();
            $table->string('lampiran_name')->nullable();
            $table->string('lampiran_mime', 120)->nullable();
            $table->unsignedInteger('lampiran_size')->nullable();
            $table->foreignUuid('diproses_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diproses_at')->nullable();
            $table->timestamp('selesai_at')->nullable();
            $table->text('catatan_internal')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'batas_waktu']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permohonan_informasi');
        Schema::dropIfExists('pengaduan');
    }
};
