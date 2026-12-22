<?php

namespace App\Services\Apbdes;

use App\Enums\JenisAnggaran;
use App\Models\Apbdes;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

// APBDes berversi: tiap tahun punya versi 1 (murni) dan versi berikutnya (perubahan); hanya satu versi aktif per tahun
class ApbdesService
{
    public function adminList(?int $tahun, int $perPage): LengthAwarePaginator
    {
        return $this->withTotals(Apbdes::query())
            ->with('author:id,name')
            ->when($tahun, fn ($q, $t) => $q->where('tahun', $t))
            ->orderByDesc('tahun')->orderByDesc('versi')
            ->paginate($perPage);
    }

    // daftar tahun yang punya APBDes aktif (untuk publik), dengan ringkasan total
    /** @return Collection<int, Apbdes> */
    public function activeYears(): Collection
    {
        return $this->withTotals(Apbdes::query()->aktif())->orderByDesc('tahun')->get();
    }

    public function activeByYear(int $tahun): Apbdes
    {
        return Apbdes::query()->aktif()->where('tahun', $tahun)->with('items')->firstOrFail();
    }

    /** @return Collection<int, Apbdes> */
    public function history(int $tahun): Collection
    {
        return $this->withTotals(Apbdes::query())->where('tahun', $tahun)->orderByDesc('versi')->get();
    }

    public function detail(Apbdes $apbdes): Apbdes
    {
        return $apbdes->load(['items', 'author:id,name']);
    }

    /** @param array{tahun: int, keterangan?: ?string, items: list<array<string, mixed>>} $data */
    public function create(array $data, User $author): Apbdes
    {
        return DB::transaction(function () use ($data, $author) {
            return $this->createVersion((int) $data['tahun'], 1, $data, $author);
        });
    }

    // koreksi di versi yang sama (mis. pembaruan realisasi), tidak menambah versi
    /** @param array{keterangan?: ?string, items?: list<array<string, mixed>>} $data */
    public function update(Apbdes $apbdes, array $data): Apbdes
    {
        DB::transaction(function () use ($apbdes, $data) {
            if (array_key_exists('keterangan', $data)) {
                $apbdes->keterangan = cleanText($data['keterangan']);
            }
            if (isset($data['items'])) {
                $apbdes->items()->delete();
                $apbdes->items()->createMany($this->normalizeItems($data['items']));
            }
            // header selalu disimpan agar updated_at, audit log, dan invalidasi cache ikut jalan
            $apbdes->updated_at = now();
            $apbdes->save();
        });

        return $this->detail($apbdes->refresh());
    }

    // APBDes Perubahan: hanya dari versi aktif; versi lama dinonaktifkan dan tetap tersimpan sebagai riwayat
    /** @param array{keterangan: string, items: list<array<string, mixed>>} $data */
    public function revise(Apbdes $apbdes, array $data, User $author): Apbdes
    {
        return DB::transaction(function () use ($apbdes, $data, $author) {
            // kunci semua versi tahun ini agar dua perubahan bersamaan tidak menghasilkan versi ganda
            $versions = Apbdes::query()->where('tahun', $apbdes->tahun)->lockForUpdate()->get();
            $current = $versions->firstWhere('id', $apbdes->id);

            if (! $current?->is_aktif) {
                throw new ConflictHttpException('APBDes Perubahan hanya bisa dibuat dari versi yang sedang aktif.');
            }

            Apbdes::query()->where('tahun', $apbdes->tahun)->update(['is_aktif' => false]);

            return $this->createVersion($apbdes->tahun, (int) $versions->max('versi') + 1, $data, $author);
        });
    }

    // jadikan versi tertentu sebagai versi aktif (mis. membatalkan perubahan yang salah)
    public function activate(Apbdes $apbdes): Apbdes
    {
        DB::transaction(function () use ($apbdes) {
            Apbdes::query()->where('tahun', $apbdes->tahun)->lockForUpdate()->get();
            Apbdes::query()->where('tahun', $apbdes->tahun)->whereKeyNot($apbdes->id)->update(['is_aktif' => false]);
            $apbdes->is_aktif = true;
            $apbdes->save();
        });

        return $this->detail($apbdes);
    }

    // hapus satu versi; bila yang dihapus versi aktif, versi tertinggi yang tersisa otomatis diaktifkan
    public function delete(Apbdes $apbdes): void
    {
        DB::transaction(function () use ($apbdes) {
            $wasActive = $apbdes->is_aktif;
            $tahun = $apbdes->tahun;
            $apbdes->delete();

            if ($wasActive) {
                $latest = Apbdes::query()->where('tahun', $tahun)->orderByDesc('versi')->lockForUpdate()->first();
                if ($latest) {
                    $latest->is_aktif = true;
                    $latest->save();
                }
            }
        });
    }

    /** @param array<string, mixed> $data */
    private function createVersion(int $tahun, int $versi, array $data, User $author): Apbdes
    {
        $apbdes = new Apbdes(['keterangan' => cleanText($data['keterangan'] ?? null)]);
        $apbdes->tahun = $tahun;
        $apbdes->versi = $versi;
        $apbdes->is_aktif = true;
        $apbdes->author_id = $author->getKey();
        $apbdes->save();
        $apbdes->items()->createMany($this->normalizeItems($data['items']));

        return $this->detail($apbdes);
    }

    // bidang hanya relevan untuk belanja; urutan mengikuti posisi di array input
    /**
     * @param  list<array<string, mixed>>  $items
     * @return list<array<string, mixed>>
     */
    private function normalizeItems(array $items): array
    {
        return array_map(fn (array $item, int $i) => [
            'jenis' => $item['jenis'],
            'bidang' => $item['jenis'] === JenisAnggaran::Belanja->value ? $item['bidang'] : null,
            'uraian' => cleanText($item['uraian']) ?? '-',
            'anggaran' => $item['anggaran'],
            'realisasi' => $item['realisasi'] ?? 0,
            'urutan' => $i + 1,
        ], $items, array_keys($items));
    }

    /**
     * @param  Builder<Apbdes>  $query
     * @return Builder<Apbdes>
     */
    private function withTotals(Builder $query): Builder
    {
        foreach (JenisAnggaran::values() as $jenis) {
            $query->withSum(["items as anggaran_{$jenis}" => fn ($q) => $q->where('jenis', $jenis)], 'anggaran')
                ->withSum(["items as realisasi_{$jenis}" => fn ($q) => $q->where('jenis', $jenis)], 'realisasi');
        }

        return $query;
    }
}
