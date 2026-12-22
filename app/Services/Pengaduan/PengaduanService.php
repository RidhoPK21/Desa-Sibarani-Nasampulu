<?php

namespace App\Services\Pengaduan;

use App\Enums\StatusPengaduan;
use App\Models\Pengaduan;
use App\Models\User;
use App\Support\Layanan;
use App\Support\Uploads\FileStorage;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Throwable;

class PengaduanService
{
    private const DIR = 'pengaduan';

    public function __construct(private readonly FileStorage $files) {}

    /** @param array{search: ?string, status: ?string, kategori: ?string, dari: ?string, sampai: ?string} $filters */
    public function list(array $filters, int $perPage): LengthAwarePaginator
    {
        return Pengaduan::query()
            ->with('petugas:id,name')
            ->when($filters['search'] ?? null, fn ($q, $s) => $q->where(fn ($w) => $w->where('nomor_tiket', $s)
                ->orWhere('judul', 'like', "%{$s}%")->orWhere('nama', 'like', "%{$s}%")))
            ->when($filters['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($filters['kategori'] ?? null, fn ($q, $v) => $q->where('kategori', $v))
            ->when($filters['dari'] ?? null, fn ($q, $v) => $q->where('created_at', '>=', $v.' 00:00:00'))
            ->when($filters['sampai'] ?? null, fn ($q, $v) => $q->where('created_at', '<=', $v.' 23:59:59'))
            ->latest()
            ->paginate($perPage);
    }

    /** @return array<string, int> jumlah per status */
    public function ringkasan(): array
    {
        $counts = Pengaduan::query()->selectRaw('status, COUNT(*) as jumlah')->groupBy('status')->pluck('jumlah', 'status');

        return collect(StatusPengaduan::cases())->mapWithKeys(fn ($s) => [$s->value => (int) ($counts[$s->value] ?? 0)])->all();
    }

    /** @param array<string, mixed> $data */
    public function submit(array $data, ?UploadedFile $lampiran, ?string $ip, ?string $userAgent): Pengaduan
    {
        $path = $lampiran ? $this->files->storePrivateAttachment($lampiran, self::DIR) : null;

        try {
            return DB::transaction(function () use ($data, $lampiran, $path, $ip, $userAgent) {
                $pengaduan = new Pengaduan;
                $pengaduan->forceFill([
                    'nomor_tiket' => Layanan::nomor('ADU', fn ($n) => Pengaduan::withTrashed()->where('nomor_tiket', $n)->exists()),
                    'nama' => cleanText($data['nama']),
                    'telepon' => Layanan::normalisasiTelepon($data['telepon']),
                    'email' => $data['email'] ?? null,
                    'kategori' => $data['kategori'],
                    'judul' => cleanText($data['judul']),
                    'isi' => cleanText($data['isi']),
                    'lokasi' => cleanText($data['lokasi'] ?? null),
                    'status' => StatusPengaduan::Baru,
                    'ip_address' => $ip,
                    'user_agent' => Str::limit((string) $userAgent, 250, ''),
                ]);
                if ($lampiran && $path) {
                    $pengaduan->forceFill($this->files->attachmentMeta($lampiran, $path));
                }
                $pengaduan->save();

                return $pengaduan;
            });
        } catch (Throwable $e) {
            $this->files->delete($path, FileStorage::PRIVATE_DISK);
            throw $e;
        }
    }

    // pelacakan publik wajib cocok nomor tiket + telepon agar status pengaduan orang lain tidak bisa diintip
    public function lacak(string $nomorTiket, string $telepon): ?Pengaduan
    {
        return Pengaduan::query()
            ->where('nomor_tiket', mb_strtoupper(trim($nomorTiket)))
            ->where('telepon', Layanan::normalisasiTelepon($telepon))
            ->first();
    }

    /** @param array{status: string, tanggapan?: ?string, catatan_internal?: ?string, kategori?: string} $data */
    public function tanggapi(Pengaduan $pengaduan, array $data, User $petugas): Pengaduan
    {
        $status = StatusPengaduan::from($data['status']);

        if ($pengaduan->status->isFinal() && $status !== $pengaduan->status) {
            throw new ConflictHttpException('Pengaduan yang sudah selesai/ditolak tidak dapat dibuka kembali.');
        }

        return DB::transaction(function () use ($pengaduan, $data, $status, $petugas) {
            $pengaduan->fill([
                'status' => $status,
                'kategori' => $data['kategori'] ?? $pengaduan->kategori,
                'tanggapan' => array_key_exists('tanggapan', $data) ? cleanText($data['tanggapan']) : $pengaduan->tanggapan,
                'catatan_internal' => array_key_exists('catatan_internal', $data) ? cleanText($data['catatan_internal']) : $pengaduan->catatan_internal,
            ]);
            $pengaduan->ditangani_oleh = $petugas->getKey();
            if ($pengaduan->isDirty('tanggapan') && $pengaduan->tanggapan) {
                $pengaduan->ditanggapi_at = now();
            }
            if ($status->isFinal() && ! $pengaduan->selesai_at) {
                $pengaduan->selesai_at = now();
            }
            $pengaduan->save();

            return $pengaduan->load('petugas:id,name');
        });
    }

    public function delete(Pengaduan $pengaduan): void
    {
        DB::transaction(function () use ($pengaduan) {
            $this->files->deleteAfterCommit($pengaduan->lampiran_path, FileStorage::PRIVATE_DISK);
            $pengaduan->forceDelete();
        });
    }
}
