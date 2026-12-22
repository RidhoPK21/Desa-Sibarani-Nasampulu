<?php

namespace App\Models;

use App\Enums\KategoriPengaduan;
use App\Enums\StatusPengaduan;
use App\Traits\LogsModelActivity;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pengaduan extends Model
{
    use HasFactory, HasUuids, LogsModelActivity, SoftDeletes;

    protected $table = 'pengaduan';

    // data pelapor di-set service saat pengaduan masuk; yang boleh diubah petugas hanya bagian penanganan
    // (sekaligus membatasi audit log agar data pribadi pelapor tidak ikut tercatat)
    protected $fillable = ['status', 'kategori', 'tanggapan', 'catatan_internal'];

    protected $hidden = ['ip_address', 'user_agent'];

    protected function casts(): array
    {
        return [
            'kategori' => KategoriPengaduan::class,
            'status' => StatusPengaduan::class,
            'lampiran_size' => 'integer',
            'ditanggapi_at' => 'datetime',
            'selesai_at' => 'datetime',
        ];
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditangani_oleh')->withTrashed();
    }
}
