<?php

namespace Database\Factories;

use App\Models\Berita;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Berita> */
class BeritaFactory extends Factory
{
    protected $model = Berita::class;

    public function definition(): array
    {
        $judul = 'TEST - '.fake()->sentence(5);

        return ['judul' => $judul, 'slug' => Str::slug($judul.' '.Str::lower(Str::random(5))), 'ringkasan' => fake()->sentence(), 'konten' => '<p>'.fake()->paragraph().'</p>'];
    }

    public function published(): static
    {
        return $this->afterMaking(function (Berita $b) {
            $b->is_published = true;
            $b->published_at = now()->subMinute();
        });
    }
}
