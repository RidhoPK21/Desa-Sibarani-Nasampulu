<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('idm', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->unsignedSmallInteger('tahun')->unique();
            $table->decimal('skor_iks', 6, 4);
            $table->decimal('skor_ike', 6, 4);
            $table->decimal('skor_ikl', 6, 4);
            // skor_idm & status diturunkan dari 3 indeks di atas saat disimpan
            $table->decimal('skor_idm', 6, 4);
            $table->string('status', 30);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('idm');
    }
};
