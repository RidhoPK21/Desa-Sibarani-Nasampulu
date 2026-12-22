<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// katalog desa: titik peta, potensi, wisata, produk umkm, galeri foto
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lokasi', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('kategori', 30)->index();
            $table->string('nama');
            $table->string('slug')->unique();
            $table->text('deskripsi')->nullable();
            $table->string('alamat')->nullable();
            $table->foreignUuid('dusun_id')->nullable()->constrained('dusun')->nullOnDelete();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('telepon', 30)->nullable();
            $table->string('jam_operasional', 100)->nullable();
            $table->string('gambar')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['is_published', 'kategori']);
        });

        Schema::create('potensi', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('kategori', 30)->index();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('ringkasan', 500)->nullable();
            $table->longText('konten')->nullable();
            $table->string('gambar')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['is_published', 'urutan']);
        });

        Schema::create('wisata', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama');
            $table->string('slug')->unique();
            $table->string('ringkasan', 500)->nullable();
            $table->longText('konten')->nullable();
            $table->string('alamat')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            // null = tidak diketahui, 0 = gratis
            $table->unsignedInteger('harga_tiket')->nullable();
            $table->string('jam_buka', 100)->nullable();
            $table->json('fasilitas')->nullable();
            $table->string('kontak', 30)->nullable();
            $table->string('gambar')->nullable();
            $table->boolean('is_unggulan')->default(false);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['is_published', 'is_unggulan']);
        });

        Schema::create('produk', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('kategori', 30)->index();
            $table->string('nama');
            $table->string('slug')->unique();
            $table->longText('deskripsi')->nullable();
            $table->unsignedBigInteger('harga');
            $table->unsignedBigInteger('harga_coret')->nullable();
            $table->string('satuan', 30)->nullable();
            $table->string('nama_usaha', 150);
            $table->string('pemilik', 150)->nullable();
            $table->string('whatsapp', 20);
            $table->string('alamat')->nullable();
            $table->string('gambar')->nullable();
            $table->boolean('is_tersedia')->default(true);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['is_published', 'kategori']);
        });

        Schema::create('galeri', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->text('deskripsi')->nullable();
            $table->date('tanggal')->index();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('galeri_foto', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('galeri_id')->constrained('galeri')->cascadeOnDelete();
            $table->string('path');
            $table->string('keterangan')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
            $table->index(['galeri_id', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galeri_foto');
        Schema::dropIfExists('galeri');
        Schema::dropIfExists('produk');
        Schema::dropIfExists('wisata');
        Schema::dropIfExists('potensi');
        Schema::dropIfExists('lokasi');
    }
};
