<?php

namespace App\Models;

use App\Traits\FlushesPublicCache;
use App\Traits\LogsModelActivity;
use Illuminate\Database\Eloquent\Model;

// satu baris pengaturan tampilan website publik
class PengaturanSitus extends Model
{
    use FlushesPublicCache, LogsModelActivity;

    public const PUBLIC_CACHE_GROUPS = ['pengaturan', 'beranda'];

    protected $table = 'pengaturan_situs';

    protected $fillable = ['jam_layanan', 'kontak_penting', 'tautan_terkait', 'teks_berjalan', 'tampilkan_statistik_kunjungan'];

    protected function casts(): array
    {
        return [
            'jam_layanan' => 'array',
            'kontak_penting' => 'array',
            'tautan_terkait' => 'array',
            'tampilkan_statistik_kunjungan' => 'boolean',
        ];
    }
}
