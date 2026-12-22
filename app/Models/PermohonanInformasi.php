<?php

namespace App\Models;

use App\Enums\CaraMemperolehInformasi;
use App\Enums\CaraMendapatkanSalinan;
use App\Enums\StatusPermohonanInformasi;
use App\Traits\LogsModelActivity;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PermohonanInformasi extends Model
{
    use HasFactory, HasUuids, LogsModelActivity, SoftDeletes;

    protected $table = 'permohonan_informasi';

    // hanya bagian pemrosesan yang bisa diubah petugas; identitas pemohon di-set service
    protected $fillable = ['status', 'jawaban', 'alasan_penolakan', 'catatan_internal'];

    protected $hidden = ['nomor_identitas', 'ip_address', 'user_agent'];

    protected function casts(): array
    {
        return [
            'nomor_identitas' => 'encrypted',
            'cara_memperoleh' => CaraMemperolehInformasi::class,
            'cara_mendapatkan' => CaraMendapatkanSalinan::class,
            'status' => StatusPermohonanInformasi::class,
            'batas_waktu' => 'date',
            'diperpanjang' => 'boolean',
            'lampiran_size' => 'integer',
            'diproses_at' => 'datetime',
            'selesai_at' => 'datetime',
        ];
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diproses_oleh')->withTrashed();
    }

    public function isTerlambat(): bool
    {
        return ! $this->status->isFinal() && $this->batas_waktu->isPast() && ! $this->batas_waktu->isToday();
    }

    // nik disamarkan untuk tampilan: 1212********0001
    public function nomorIdentitasSamaran(): string
    {
        $nik = (string) $this->nomor_identitas;

        return strlen($nik) > 8 ? substr($nik, 0, 4).str_repeat('*', strlen($nik) - 8).substr($nik, -4) : str_repeat('*', strlen($nik));
    }
}
