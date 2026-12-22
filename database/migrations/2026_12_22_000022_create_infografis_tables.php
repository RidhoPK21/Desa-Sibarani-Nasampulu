<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// infografis desa: bansos, stunting, sdgs desa, mutasi penduduk + kolom wajib pilih & penduduk sementara per dusun
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dusun', function (Blueprint $table) {
            $table->unsignedInteger('wajib_pilih_laki')->default(0)->after('penduduk_perempuan');
            $table->unsignedInteger('wajib_pilih_perempuan')->default(0)->after('wajib_pilih_laki');
            $table->unsignedInteger('penduduk_sementara')->default(0)->after('wajib_pilih_perempuan');
        });

        Schema::create('bansos', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->unsignedSmallInteger('tahun')->index();
            $table->string('jenis', 30);
            $table->string('nama_program', 150);
            $table->string('sumber_dana', 30);
            $table->unsignedInteger('jumlah_penerima')->default(0);
            // nilai bantuan per penerima per tahun (rupiah); total anggaran dihitung bila kosong
            $table->unsignedBigInteger('nilai_per_penerima')->nullable();
            $table->unsignedBigInteger('total_anggaran')->nullable();
            $table->string('keterangan', 500)->nullable();
            $table->timestamps();
            $table->unique(['tahun', 'jenis', 'nama_program']);
        });

        Schema::create('stunting', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->unsignedSmallInteger('tahun');
            // null = rekap tingkat desa
            $table->foreignUuid('dusun_id')->nullable()->constrained('dusun')->cascadeOnDelete();
            $table->unsignedInteger('jumlah_balita')->default(0);
            $table->unsignedInteger('balita_stunting')->default(0);
            $table->unsignedInteger('balita_wasting')->default(0);
            $table->unsignedInteger('balita_underweight')->default(0);
            $table->unsignedInteger('jumlah_baduta')->default(0);
            $table->unsignedInteger('ibu_hamil')->default(0);
            $table->unsignedInteger('ibu_hamil_kek')->default(0);
            $table->unsignedInteger('keluarga_berisiko')->default(0);
            $table->string('keterangan', 500)->nullable();
            $table->timestamps();
            $table->unique(['tahun', 'dusun_id']);
        });

        Schema::create('sdgs', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('tahun');
            $table->unsignedTinyInteger('tujuan');
            $table->decimal('skor', 5, 2);
            $table->timestamps();
            $table->unique(['tahun', 'tujuan']);
        });

        Schema::create('mutasi_penduduk', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->unsignedSmallInteger('tahun');
            $table->unsignedTinyInteger('bulan');
            $table->foreignUuid('dusun_id')->nullable()->constrained('dusun')->cascadeOnDelete();
            $table->unsignedInteger('lahir_laki')->default(0);
            $table->unsignedInteger('lahir_perempuan')->default(0);
            $table->unsignedInteger('meninggal_laki')->default(0);
            $table->unsignedInteger('meninggal_perempuan')->default(0);
            $table->unsignedInteger('datang_laki')->default(0);
            $table->unsignedInteger('datang_perempuan')->default(0);
            $table->unsignedInteger('pindah_laki')->default(0);
            $table->unsignedInteger('pindah_perempuan')->default(0);
            $table->timestamps();
            $table->unique(['tahun', 'bulan', 'dusun_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mutasi_penduduk');
        Schema::dropIfExists('sdgs');
        Schema::dropIfExists('stunting');
        Schema::dropIfExists('bansos');
        Schema::table('dusun', fn (Blueprint $table) => $table->dropColumn(['wajib_pilih_laki', 'wajib_pilih_perempuan', 'penduduk_sementara']));
    }
};
