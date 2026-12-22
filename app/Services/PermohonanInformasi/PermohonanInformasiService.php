<?php

namespace App\Services\PermohonanInformasi;

use App\Enums\StatusPermohonanInformasi;
use App\Models\PermohonanInformasi;
use App\Models\User;
use App\Support\Layanan;
use App\Support\Uploads\FileStorage;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Throwable;

// alur permohonan informasi publik: diterima -> diproses -> dikabulkan/dikabulkan sebagian/ditolak
class PermohonanInformasiService
{
    private const DIR = 'permohonan-informasi';

    // UU 14/2008 pasal 22 ayat 7-8
    public const BATAS_HARI_KERJA = 10;

    public const PERPANJANGAN_HARI_KERJA = 7;

    public function __construct(private readonly FileStorage $files) {}

    /** @param array{search: ?string, status: ?string, terlambat?: ?bool} $filters */
    public function list(array $filters, int $perPage): LengthAwarePaginator
    {
        $final = array_map(fn ($s) => $s->value, array_filter(StatusPermohonanInformasi::cases(), fn ($s) => $s->isFinal()));

        return PermohonanInformasi::query()
            ->with('petugas:id,name')
            ->when($filters['search'] ?? null, fn ($q, $s) => $q->where(fn ($w) => $w->where('nomor_registrasi', $s)
                ->orWhere('nama', 'like', "%{$s}%")->orWhere('rincian_informasi', 'like', "%{$s}%")))
            ->when($filters['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($filters['terlambat'] ?? null, fn ($q) => $q->whereNotIn('status', $final)->whereDate('batas_waktu', '<', now()))
            ->latest()
            ->paginate($perPage);
    }

    /** @return array<string, int> */
    public function ringkasan(): array
    {
        $counts = PermohonanInformasi::query()->selectRaw('status, COUNT(*) as jumlah')->groupBy('status')->pluck('jumlah', 'status');
        $final = array_map(fn ($s) => $s->value, array_filter(StatusPermohonanInformasi::cases(), fn ($s) => $s->isFinal()));

        return collect(StatusPermohonanInformasi::cases())->mapWithKeys(fn ($s) => [$s->value => (int) ($counts[$s->value] ?? 0)])->all() + [
            'terlambat' => PermohonanInformasi::query()->whereNotIn('status', $final)->whereDate('batas_waktu', '<', now())->count(),
        ];
    }

    /** @param array<string, mixed> $data */
    public function submit(array $data, ?string $ip, ?string $userAgent): PermohonanInformasi
    {
        return DB::transaction(function () use ($data, $ip, $userAgent) {
            $permohonan = new PermohonanInformasi;
            $permohonan->forceFill([
                'nomor_registrasi' => Layanan::nomor('PPID', fn ($n) => PermohonanInformasi::withTrashed()->where('nomor_registrasi', $n)->exists()),
                'nama' => cleanText($data['nama']),
                'nomor_identitas' => preg_replace('/\D+/', '', $data['nomor_identitas']),
                'alamat' => cleanText($data['alamat']),
                'pekerjaan' => cleanText($data['pekerjaan'] ?? null),
                'telepon' => Layanan::normalisasiTelepon($data['telepon']),
                'email' => $data['email'] ?? null,
                'rincian_informasi' => cleanText($data['rincian_informasi']),
                'tujuan_penggunaan' => cleanText($data['tujuan_penggunaan']),
                'cara_memperoleh' => $data['cara_memperoleh'],
                'cara_mendapatkan' => $data['cara_mendapatkan'],
                'status' => StatusPermohonanInformasi::Diterima,
                'batas_waktu' => Layanan::tambahHariKerja(now(), self::BATAS_HARI_KERJA)->toDateString(),
                'ip_address' => $ip,
                'user_agent' => Str::limit((string) $userAgent, 250, ''),
            ])->save();

            return $permohonan;
        });
    }

    public function lacak(string $nomorRegistrasi, string $telepon): ?PermohonanInformasi
    {
        return PermohonanInformasi::query()
            ->where('nomor_registrasi', mb_strtoupper(trim($nomorRegistrasi)))
            ->where('telepon', Layanan::normalisasiTelepon($telepon))
            ->first();
    }

    /** @param array{status: string, jawaban?: ?string, alasan_penolakan?: ?string, catatan_internal?: ?string, perpanjang?: bool} $data */
    public function proses(PermohonanInformasi $permohonan, array $data, ?UploadedFile $lampiran, User $petugas): PermohonanInformasi
    {
        $status = StatusPermohonanInformasi::from($data['status']);
        if ($permohonan->status->isFinal() && $status !== $permohonan->status) {
            throw new ConflictHttpException('Permohonan yang sudah diputus tidak dapat diubah statusnya.');
        }
        if (! empty($data['perpanjang']) && $permohonan->diperpanjang) {
            throw new ConflictHttpException('Batas waktu hanya dapat diperpanjang satu kali.');
        }

        $newPath = $lampiran ? $this->files->storePrivateAttachment($lampiran, self::DIR) : null;

        try {
            return DB::transaction(function () use ($permohonan, $data, $status, $lampiran, $newPath, $petugas) {
                $permohonan->fill([
                    'status' => $status,
                    'jawaban' => array_key_exists('jawaban', $data) ? cleanText($data['jawaban']) : $permohonan->jawaban,
                    'alasan_penolakan' => $status === StatusPermohonanInformasi::Ditolak ? cleanText($data['alasan_penolakan'] ?? null) : null,
                    'catatan_internal' => array_key_exists('catatan_internal', $data) ? cleanText($data['catatan_internal']) : $permohonan->catatan_internal,
                ]);
                $permohonan->diproses_oleh = $petugas->getKey();
                $permohonan->diproses_at ??= now();
                if (! empty($data['perpanjang'])) {
                    $permohonan->batas_waktu = Layanan::tambahHariKerja($permohonan->batas_waktu, self::PERPANJANGAN_HARI_KERJA);
                    $permohonan->diperpanjang = true;
                }
                if ($status->isFinal() && ! $permohonan->selesai_at) {
                    $permohonan->selesai_at = now();
                }
                if ($lampiran && $newPath) {
                    $this->files->deleteAfterCommit($permohonan->lampiran_path, FileStorage::PRIVATE_DISK);
                    $permohonan->forceFill($this->files->attachmentMeta($lampiran, $newPath));
                }
                $permohonan->save();

                return $permohonan->load('petugas:id,name');
            });
        } catch (Throwable $e) {
            $this->files->delete($newPath, FileStorage::PRIVATE_DISK);
            throw $e;
        }
    }

    public function delete(PermohonanInformasi $permohonan): void
    {
        DB::transaction(function () use ($permohonan) {
            $this->files->deleteAfterCommit($permohonan->lampiran_path, FileStorage::PRIVATE_DISK);
            $permohonan->forceDelete();
        });
    }
}
