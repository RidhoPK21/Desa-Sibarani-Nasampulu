<?php

namespace App\Services\Dusun;

use App\Enums\KategoriStatistik;
use App\Models\Dusun;
use App\Models\DusunStatistik;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class DusunService
{
    /** @return Collection<int, Dusun> */
    public function list(bool $withStatistik = true): Collection
    {
        return Dusun::query()->when($withStatistik, fn ($q) => $q->with('statistik'))->orderBy('urutan')->orderBy('kode')->get();
    }

    /** @param array<string, mixed> $data */
    public function create(array $data): Dusun
    {
        return DB::transaction(function () use ($data) {
            $data['urutan'] ??= (int) Dusun::query()->max('urutan') + 1;
            $dusun = Dusun::create($this->clean($data));
            $this->syncStatistik($dusun, $data['statistik'] ?? []);

            return $dusun->load('statistik');
        });
    }

    /** @param array<string, mixed> $data */
    // replaceAll: statistik yang dikirim menggantikan seluruh statistik dusun (form cms), bukan per kategori (api)
    public function update(Dusun $dusun, array $data, bool $replaceAll = false): Dusun
    {
        return DB::transaction(function () use ($dusun, $data, $replaceAll) {
            $dusun->fill($this->clean($data));
            // header selalu disimpan agar perubahan statistik saja tetap memicu audit & invalidasi cache
            $dusun->updated_at = now();
            $dusun->save();
            if ($replaceAll) {
                $dusun->statistik()->delete();
            }
            if (array_key_exists('statistik', $data)) {
                $this->syncStatistik($dusun, $data['statistik']);
            }

            return $dusun->load('statistik');
        });
    }

    public function delete(Dusun $dusun): void
    {
        $dusun->delete();
    }

    // agregat seluruh desa: total penduduk & statistik per kategori dijumlah di database (bukan di PHP)
    /** @return array<string, mixed> */
    public function aggregate(): array
    {
        $totals = Dusun::query()
            ->selectRaw('COUNT(*) as jumlah_dusun, COALESCE(SUM(jumlah_kk),0) as jumlah_kk, COALESCE(SUM(penduduk_laki),0) as laki, COALESCE(SUM(penduduk_perempuan),0) as perempuan, COALESCE(SUM(wajib_pilih_laki),0) as wp_laki, COALESCE(SUM(wajib_pilih_perempuan),0) as wp_perempuan, COALESCE(SUM(penduduk_sementara),0) as sementara')
            ->first();

        $rows = DusunStatistik::query()
            ->selectRaw('kategori, label, SUM(jumlah) as jumlah, MIN(urutan) as urutan')
            ->groupBy('kategori', 'label')
            ->orderBy('kategori')->orderBy('urutan')
            ->get();

        $statistik = [];
        foreach (KategoriStatistik::cases() as $kategori) {
            $statistik[$kategori->value] = [
                'label' => $kategori->label(),
                'data' => $rows->filter(fn ($r) => $r->kategori === $kategori)
                    ->map(fn ($r) => ['label' => $r->label, 'jumlah' => (int) $r->jumlah])->values()->all(),
            ];
        }

        return [
            'jumlah_dusun' => (int) $totals->jumlah_dusun,
            'jumlah_kk' => (int) $totals->jumlah_kk,
            'penduduk_laki' => (int) $totals->laki,
            'penduduk_perempuan' => (int) $totals->perempuan,
            'total_penduduk' => (int) $totals->laki + (int) $totals->perempuan,
            'wajib_pilih' => ['laki' => (int) $totals->wp_laki, 'perempuan' => (int) $totals->wp_perempuan, 'total' => (int) $totals->wp_laki + (int) $totals->wp_perempuan],
            'penduduk_sementara' => (int) $totals->sementara,
            'statistik' => $statistik,
        ];
    }

    // ganti statistik hanya pada kategori yang dikirim; kategori lain dibiarkan
    /** @param list<array{kategori: string, label: string, jumlah: int}> $rows */
    private function syncStatistik(Dusun $dusun, array $rows): void
    {
        $categories = array_unique(array_column($rows, 'kategori'));
        if ($categories === [] && $rows === []) {
            return;
        }

        $dusun->statistik()->whereIn('kategori', $categories)->delete();

        $counter = [];
        $dusun->statistik()->createMany(array_map(function (array $row) use (&$counter) {
            $counter[$row['kategori']] = ($counter[$row['kategori']] ?? 0) + 1;

            return [
                'kategori' => $row['kategori'],
                'label' => cleanText($row['label']) ?? '-',
                'jumlah' => (int) $row['jumlah'],
                'urutan' => $counter[$row['kategori']],
            ];
        }, $rows));
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function clean(array $data): array
    {
        unset($data['statistik']);
        foreach (['nama', 'kepala_dusun'] as $field) {
            if (array_key_exists($field, $data)) {
                $data[$field] = cleanText($data[$field]);
            }
        }
        if (isset($data['kode'])) {
            $data['kode'] = strtoupper($data['kode']);
        }

        return $data;
    }
}
