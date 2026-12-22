<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // apbdes = header per tahun & versi (perubahan), apbdes_item = rincian anggaran per baris
    public function up(): void
    {
        Schema::create('apbdes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->unsignedSmallInteger('tahun');
            $table->unsignedSmallInteger('versi')->default(1);
            $table->boolean('is_aktif')->default(true);
            $table->text('keterangan')->nullable();
            $table->foreignUuid('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['tahun', 'versi']);
            $table->index(['is_aktif', 'tahun']);
        });

        Schema::create('apbdes_item', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('apbdes_id')->constrained('apbdes')->cascadeOnDelete();
            $table->string('jenis', 30);
            $table->string('bidang', 40)->nullable();
            $table->string('uraian');
            $table->decimal('anggaran', 17, 2)->default(0);
            $table->decimal('realisasi', 17, 2)->default(0);
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
            $table->index(['apbdes_id', 'jenis']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('apbdes_item');
        Schema::dropIfExists('apbdes');
    }
};
