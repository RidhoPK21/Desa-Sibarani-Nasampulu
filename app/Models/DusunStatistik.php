<?php

namespace App\Models;

use App\Enums\KategoriStatistik;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DusunStatistik extends Model
{
    protected $table = 'dusun_statistik';

    protected $fillable = ['kategori', 'label', 'jumlah', 'urutan'];

    protected function casts(): array
    {
        return ['kategori' => KategoriStatistik::class, 'jumlah' => 'integer', 'urutan' => 'integer'];
    }

    public function dusun(): BelongsTo
    {
        return $this->belongsTo(Dusun::class);
    }
}
