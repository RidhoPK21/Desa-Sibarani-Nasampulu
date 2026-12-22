<?php

namespace App\Models;

use App\Enums\BidangBelanja;
use App\Enums\JenisAnggaran;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApbdesItem extends Model
{
    protected $table = 'apbdes_item';

    protected $fillable = ['jenis', 'bidang', 'uraian', 'anggaran', 'realisasi', 'urutan'];

    protected function casts(): array
    {
        return [
            'jenis' => JenisAnggaran::class,
            'bidang' => BidangBelanja::class,
            'anggaran' => 'decimal:2',
            'realisasi' => 'decimal:2',
            'urutan' => 'integer',
        ];
    }

    public function apbdes(): BelongsTo
    {
        return $this->belongsTo(Apbdes::class);
    }
}
