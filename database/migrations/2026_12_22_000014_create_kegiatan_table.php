<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kegiatan', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('jenis', 30)->index();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->longText('deskripsi')->nullable();
            $table->string('lokasi')->nullable();
            $table->string('gambar')->nullable();
            $table->date('tanggal_mulai')->index();
            $table->date('tanggal_selesai')->nullable();
            // status akan_datang/berlangsung/selesai dihitung dari tanggal; yang disimpan hanya pembatalan
            $table->boolean('dibatalkan')->default(false);
            $table->boolean('is_published')->default(true);
            $table->foreignUuid('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['is_published', 'tanggal_mulai']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kegiatan');
    }
};
