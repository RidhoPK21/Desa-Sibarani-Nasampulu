<?php

namespace App\Models;

use App\Enums\JenisBansos;
use App\Enums\SumberDana;
use App\Traits\FlushesPublicCache;
use App\Traits\LogsModelActivity;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Bansos extends Model
{
    use FlushesPublicCache, HasUuids, LogsModelActivity;

    public const PUBLIC_CACHE_GROUPS = ['infografis'];

    protected $table = 'bansos';

    protected $fillable = ['tahun', 'jenis', 'nama_program', 'sumber_dana', 'jumlah_penerima', 'nilai_per_penerima', 'total_anggaran', 'keterangan'];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'jenis' => JenisBansos::class,
            'sumber_dana' => SumberDana::class,
            'jumlah_penerima' => 'integer',
            'nilai_per_penerima' => 'integer',
            'total_anggaran' => 'integer',
        ];
    }

    // total anggaran diisi manual, atau diturunkan dari penerima x nilai per penerima
    protected function totalEfektif(): Attribute
    {
        return Attribute::get(fn (): ?int => $this->total_anggaran
            ?? ($this->nilai_per_penerima !== null ? $this->nilai_per_penerima * $this->jumlah_penerima : null));
    }
}
