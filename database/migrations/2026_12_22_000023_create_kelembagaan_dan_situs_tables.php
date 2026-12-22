<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// sotk (hierarki perangkat), lembaga desa + pengurus, pengaturan situs, statistik kunjungan harian
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('perangkat_desa', function (Blueprint $table) {
            $table->string('kelompok', 30)->default('pelaksana_teknis')->after('jabatan');
            $table->foreignUuid('atasan_id')->nullable()->after('kelompok')->constrained('perangkat_desa')->nullOnDelete();
        });

        Schema::create('lembaga', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('jenis', 30)->index();
            $table->string('nama');
            $table->string('singkatan', 30)->nullable();
            $table->string('slug')->unique();
            $table->string('ringkasan', 500)->nullable();
            $table->longText('konten')->nullable();
            $table->string('dasar_hukum')->nullable();
            $table->string('alamat')->nullable();
            $table->string('kontak', 30)->nullable();
            $table->string('gambar')->nullable();
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('lembaga_pengurus', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('lembaga_id')->constrained('lembaga')->cascadeOnDelete();
            $table->string('nama', 150);
            $table->string('jabatan', 100);
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
        });

        Schema::create('pengaturan_situs', function (Blueprint $table) {
            $table->id();
            $table->json('jam_layanan')->nullable();
            $table->json('kontak_penting')->nullable();
            $table->json('tautan_terkait')->nullable();
            $table->string('teks_berjalan', 500)->nullable();
            $table->boolean('tampilkan_statistik_kunjungan')->default(true);
            $table->foreignUuid('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('statistik_kunjungan', function (Blueprint $table) {
            $table->date('tanggal')->primary();
            $table->unsignedInteger('kunjungan')->default(0);
            $table->unsignedInteger('pengunjung')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('statistik_kunjungan');
        Schema::dropIfExists('pengaturan_situs');
        Schema::dropIfExists('lembaga_pengurus');
        Schema::dropIfExists('lembaga');
        Schema::table('perangkat_desa', function (Blueprint $table) {
            $table->dropConstrainedForeignId('atasan_id');
            $table->dropColumn('kelompok');
        });
    }
};
