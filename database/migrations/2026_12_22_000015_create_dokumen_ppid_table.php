<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_ppid', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('judul');
            $table->string('jenis', 30)->index();
            $table->text('deskripsi')->nullable();
            $table->unsignedSmallInteger('tahun')->nullable()->index();
            $table->date('tanggal_publikasi');
            // path acak di disk, nama asli hanya untuk nama file saat diunduh
            $table->string('file_path');
            $table->string('file_name');
            $table->string('file_mime', 120);
            $table->unsignedInteger('file_size');
            $table->boolean('is_published')->default(true);
            $table->foreignUuid('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['is_published', 'tanggal_publikasi']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_ppid');
    }
};
