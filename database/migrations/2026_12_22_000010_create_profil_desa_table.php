<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // satu baris (singleton) berisi identitas, visi-misi, sambutan, dan aset profil desa
    public function up(): void
    {
        Schema::create('profil_desa', function (Blueprint $table) {
            $table->id();
            $table->string('nama_desa', 150);
            $table->string('kode_desa', 20)->nullable();
            $table->string('kecamatan', 100)->nullable();
            $table->string('kabupaten', 100)->nullable();
            $table->string('provinsi', 100)->nullable();
            $table->string('kode_pos', 10)->nullable();
            $table->string('alamat_kantor')->nullable();
            $table->string('telepon', 30)->nullable();
            $table->string('email')->nullable();
            $table->decimal('luas_wilayah', 12, 2)->nullable();
            $table->string('batas_utara')->nullable();
            $table->string('batas_selatan')->nullable();
            $table->string('batas_timur')->nullable();
            $table->string('batas_barat')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->longText('sejarah')->nullable();
            $table->text('visi')->nullable();
            $table->longText('misi')->nullable();
            $table->string('nama_kepala_desa', 150)->nullable();
            $table->longText('kata_sambutan')->nullable();
            $table->string('foto_kepala_desa')->nullable();
            $table->string('logo')->nullable();
            $table->string('gambar_struktur_organisasi')->nullable();
            $table->string('gambar_peta')->nullable();
            $table->json('media_sosial')->nullable();
            $table->foreignUuid('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_desa');
    }
};
