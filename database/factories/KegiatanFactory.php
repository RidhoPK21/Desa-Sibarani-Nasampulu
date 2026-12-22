<?php

namespace Database\Factories;

use App\Enums\JenisKegiatan;
use App\Models\Kegiatan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Kegiatan> */
class KegiatanFactory extends Factory
{
    protected $model = Kegiatan::class;

    public function definition(): array
    {
        $judul = 'TEST - '.fake()->sentence(4);

        return [
            'jenis' => JenisKegiatan::ProgramKerja, 'judul' => $judul, 'slug' => Str::slug($judul.' '.Str::lower(Str::random(5))),
            'tanggal_mulai' => now()->addDays(3)->toDateString(), 'is_published' => true, 'dibatalkan' => false,
        ];
    }
}
