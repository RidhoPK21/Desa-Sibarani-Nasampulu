<?php

namespace App\Models;

use App\Traits\FlushesPublicCache;
use App\Traits\LogsModelActivity;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dusun extends Model
{
    use FlushesPublicCache, HasUuids, LogsModelActivity;

    public const PUBLIC_CACHE_GROUPS = ['dusun', 'beranda', 'infografis'];

    protected $table = 'dusun';

    protected $fillable = ['kode', 'nama', 'kepala_dusun', 'jumlah_kk', 'penduduk_laki', 'penduduk_perempuan', 'wajib_pilih_laki', 'wajib_pilih_perempuan', 'penduduk_sementara', 'urutan'];

    protected function casts(): array
    {
        return ['jumlah_kk' => 'integer', 'penduduk_laki' => 'integer', 'penduduk_perempuan' => 'integer', 'wajib_pilih_laki' => 'integer', 'wajib_pilih_perempuan' => 'integer', 'penduduk_sementara' => 'integer', 'urutan' => 'integer'];
    }

    protected function totalPenduduk(): Attribute
    {
        return Attribute::get(fn () => $this->penduduk_laki + $this->penduduk_perempuan);
    }

    public function statistik(): HasMany
    {
        return $this->hasMany(DusunStatistik::class)->orderBy('kategori')->orderBy('urutan')->orderBy('id');
    }
}
