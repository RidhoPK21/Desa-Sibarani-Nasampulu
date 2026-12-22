<?php

namespace App\Models;

use App\Traits\FlushesPublicCache;
use App\Traits\LogsModelActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// singleton: selalu satu baris, diambil lewat ProfilDesa::current()
class ProfilDesa extends Model
{
    use FlushesPublicCache, LogsModelActivity;

    public const PUBLIC_CACHE_GROUPS = ['profil', 'beranda'];

    public const IMAGE_FIELDS = ['foto_kepala_desa', 'logo', 'gambar_struktur_organisasi', 'gambar_peta'];

    protected $table = 'profil_desa';

    protected $fillable = [
        'nama_desa', 'kode_desa', 'kecamatan', 'kabupaten', 'provinsi', 'kode_pos', 'alamat_kantor', 'telepon', 'email',
        'luas_wilayah', 'batas_utara', 'batas_selatan', 'batas_timur', 'batas_barat', 'latitude', 'longitude',
        'sejarah', 'visi', 'misi', 'nama_kepala_desa', 'kata_sambutan',
        'foto_kepala_desa', 'logo', 'gambar_struktur_organisasi', 'gambar_peta', 'media_sosial',
    ];

    /** @var list<string> */
    protected array $activityLogExcept = ['sejarah', 'misi', 'kata_sambutan'];

    protected function casts(): array
    {
        return [
            'media_sosial' => 'array',
            'luas_wilayah' => 'decimal:2',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public static function current(): self
    {
        return static::query()->firstOrCreate(['id' => 1], ['nama_desa' => config('desa.nama')]);
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by')->withTrashed();
    }
}
