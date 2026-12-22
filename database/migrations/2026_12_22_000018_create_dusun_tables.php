<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // dusun + statistik penduduk per kategori (usia, pendidikan, pekerjaan, agama, perkawinan) dalam satu tabel
    public function up(): void
    {
        Schema::create('dusun', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('kode', 10)->unique();
            $table->string('nama', 100);
            $table->string('kepala_dusun', 150)->nullable();
            $table->unsignedInteger('jumlah_kk')->default(0);
            $table->unsignedInteger('penduduk_laki')->default(0);
            $table->unsignedInteger('penduduk_perempuan')->default(0);
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
        });

        Schema::create('dusun_statistik', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('dusun_id')->constrained('dusun')->cascadeOnDelete();
            $table->string('kategori', 20);
            $table->string('label', 100);
            $table->unsignedInteger('jumlah')->default(0);
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
            $table->unique(['dusun_id', 'kategori', 'label']);
            $table->index(['kategori', 'label']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dusun_statistik');
        Schema::dropIfExists('dusun');
    }
};
