<?php

namespace App\Services\Infografis;

use App\Enums\SumberDana;
use App\Models\Bansos;
use App\Models\MutasiPenduduk;
use App\Models\Sdgs;
use App\Models\Stunting;
use App\Services\Dusun\DusunService;
use App\Support\SdgsDesa;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

// data infografis (bansos, stunting, sdgs desa, mutasi penduduk): crud admin + payload agregat untuk halaman publik
class InfografisService
{
    public function __construct(private readonly DusunService $dusun) {}

    // ===== crud sederhana =====

    /** @param class-string<Model> $model @param array{tahun: ?int, dusun_id?: ?string} $filters */
    public function list(string $model, array $filters, int $perPage): LengthAwarePaginator
    {
        $query = $model::query()
            ->when($filters['tahun'] ?? null, fn ($q, $t) => $q->where('tahun', $t))
            ->when($filters['dusun_id'] ?? null, fn ($q, $d) => $q->where('dusun_id', $d))
            ->orderByDesc('tahun');

        match ($model) {
            Bansos::class => $query->orderBy('jenis')->orderBy('nama_program'),
            Stunting::class => $query->with('dusun:id,nama')->orderByRaw('dusun_id IS NOT NULL')->orderBy('dusun_id'),
            MutasiPenduduk::class => $query->with('dusun:id,nama')->orderByDesc('bulan'),
            default => null,
        };

        return $query->paginate($perPage);
    }

    /** @template T of Model @param T $model @param array<string, mixed> $data @return T */
    public function simpan(Model $model, array $data): Model
    {
        if (array_key_exists('keterangan', $data)) {
            $data['keterangan'] = cleanText($data['keterangan']);
        }
        if (array_key_exists('nama_program', $data)) {
            $data['nama_program'] = cleanText($data['nama_program']);
        }
        $model->fill($data)->save();

        return $model->relationLoaded('dusun') || ! method_exists($model, 'dusun') ? $model : $model->load('dusun:id,nama');
    }

    public function hapus(Model $model): void
    {
        $model->delete();
    }

    // ===== sdgs per tahun (18 skor sekaligus) =====

    /** @return list<array{tahun: int, rata_rata: float, jumlah_tujuan: int}> */
    public function sdgsTahun(): array
    {
        return Sdgs::query()->selectRaw('tahun, ROUND(AVG(skor), 2) as rata_rata, COUNT(*) as jumlah_tujuan')
            ->groupBy('tahun')->orderByDesc('tahun')->get()
            ->map(fn ($r) => ['tahun' => (int) $r->tahun, 'rata_rata' => (float) $r->rata_rata, 'jumlah_tujuan' => (int) $r->jumlah_tujuan])->all();
    }

    /** @return array{tahun: int, rata_rata: ?float, tujuan: list<array<string, mixed>>} */
    public function sdgsDetail(int $tahun): array
    {
        $skor = Sdgs::query()->where('tahun', $tahun)->pluck('skor', 'tujuan');
        $tujuan = [];
        foreach (SdgsDesa::TUJUAN as $no => $nama) {
            $nilai = isset($skor[$no]) ? (float) $skor[$no] : null;
            $tujuan[] = ['tujuan' => $no, 'nama' => $nama, 'skor' => $nilai, 'kategori' => $this->kategoriSdgs($nilai)];
        }

        return ['tahun' => $tahun, 'rata_rata' => $skor->isEmpty() ? null : round($skor->avg(), 2), 'tujuan' => $tujuan];
    }

    /** @param array<int|string, float|int|string|null> $skor tujuan => skor; null menghapus skor tujuan itu */
    public function simpanSdgs(int $tahun, array $skor): array
    {
        DB::transaction(function () use ($tahun, $skor) {
            foreach ($skor as $tujuan => $nilai) {
                if ($nilai === null || $nilai === '') {
                    Sdgs::query()->where('tahun', $tahun)->where('tujuan', (int) $tujuan)->get()->each->delete();

                    continue;
                }
                Sdgs::query()->updateOrCreate(['tahun' => $tahun, 'tujuan' => (int) $tujuan], ['skor' => round((float) $nilai, 2)]);
            }
        });

        return $this->sdgsDetail($tahun);
    }

    public function hapusSdgs(int $tahun): int
    {
        return DB::transaction(fn () => Sdgs::query()->where('tahun', $tahun)->get()->each->delete()->count());
    }

    // ===== payload publik =====

    /** @return array<string, mixed> */
    public function publikBansos(?int $tahun): array
    {
        $tersedia = Bansos::query()->distinct()->orderByDesc('tahun')->pluck('tahun')->map(fn ($t) => (int) $t)->all();
        $tahun ??= $tersedia[0] ?? (int) now()->year;
        $program = Bansos::query()->where('tahun', $tahun)->orderByDesc('jumlah_penerima')->get();

        $perSumber = collect(SumberDana::cases())->map(fn (SumberDana $s) => [
            'value' => $s->value, 'label' => $s->label(),
            'jumlah_penerima' => $program->where('sumber_dana', $s)->sum('jumlah_penerima'),
            'total_anggaran' => $program->where('sumber_dana', $s)->sum(fn (Bansos $b) => $b->total_efektif ?? 0),
        ])->filter(fn ($r) => $r['jumlah_penerima'] > 0)->values()->all();

        $tren = Bansos::query()->get(['tahun', 'jumlah_penerima', 'nilai_per_penerima', 'total_anggaran'])->groupBy('tahun')
            ->map(fn (Collection $rows, $t) => ['tahun' => (int) $t, 'jumlah_penerima' => $rows->sum('jumlah_penerima'), 'total_anggaran' => $rows->sum(fn (Bansos $b) => $b->total_efektif ?? 0)])
            ->sortBy('tahun')->values()->all();

        return [
            'tahun' => $tahun,
            'tahun_tersedia' => $tersedia,
            'ringkasan' => [
                'jumlah_program' => $program->count(),
                'jumlah_penerima' => $program->sum('jumlah_penerima'),
                'total_anggaran' => $program->sum(fn (Bansos $b) => $b->total_efektif ?? 0),
            ],
            'per_sumber_dana' => $perSumber,
            'program' => $program->map(fn (Bansos $b) => [
                'jenis' => ['value' => $b->jenis->value, 'label' => $b->jenis->label()],
                'nama_program' => $b->nama_program,
                'sumber_dana' => ['value' => $b->sumber_dana->value, 'label' => $b->sumber_dana->label()],
                'jumlah_penerima' => $b->jumlah_penerima,
                'nilai_per_penerima' => $b->nilai_per_penerima,
                'total_anggaran' => $b->total_efektif,
            ])->all(),
            'tren' => $tren,
        ];
    }

    /** @return array<string, mixed> */
    public function publikStunting(?int $tahun): array
    {
        $tersedia = Stunting::query()->distinct()->orderByDesc('tahun')->pluck('tahun')->map(fn ($t) => (int) $t)->all();
        $tahun ??= $tersedia[0] ?? (int) now()->year;
        $rows = Stunting::query()->where('tahun', $tahun)->with('dusun:id,nama,urutan')->get();
        $perDusun = $rows->whereNotNull('dusun_id')->sortBy(fn ($r) => $r->dusun?->urutan)->values();
        // rekap desa diambil dari baris tingkat desa; kalau tidak ada, dijumlah dari data per dusun
        $desa = $rows->firstWhere('dusun_id', null);
        $total = collect(Stunting::ANGKA)->mapWithKeys(fn ($f) => [$f => $desa ? $desa->{$f} : (int) $perDusun->sum($f)])->all();

        $tren = Stunting::query()->get(['tahun', 'dusun_id', 'jumlah_balita', 'balita_stunting'])->groupBy('tahun')
            ->map(function (Collection $r, $t) {
                $d = $r->firstWhere('dusun_id', null);
                [$s, $b] = $d ? [$d->balita_stunting, $d->jumlah_balita] : [$r->sum('balita_stunting'), $r->sum('jumlah_balita')];

                return ['tahun' => (int) $t, 'balita_stunting' => (int) $s, 'jumlah_balita' => (int) $b, 'prevalensi_stunting' => Stunting::prevalensi((int) $s, (int) $b)];
            })->sortBy('tahun')->values()->all();

        return [
            'tahun' => $tahun,
            'tahun_tersedia' => $tersedia,
            'desa' => $total + $this->prevalensi($total),
            'per_dusun' => $perDusun->map(fn (Stunting $s) => ['dusun' => $s->dusun?->nama]
                + collect(Stunting::ANGKA)->mapWithKeys(fn ($f) => [$f => $s->{$f}])->all()
                + $this->prevalensi($s->only(Stunting::ANGKA)))->all(),
            'tren' => $tren,
        ];
    }

    /** @return array<string, mixed> */
    public function publikSdgs(?int $tahun): array
    {
        $tahunList = $this->sdgsTahun();
        $tahun ??= $tahunList[0]['tahun'] ?? (int) now()->year;

        return $this->sdgsDetail($tahun) + [
            'tahun_tersedia' => array_column($tahunList, 'tahun'),
            'tren' => array_reverse(array_map(fn ($r) => ['tahun' => $r['tahun'], 'rata_rata' => $r['rata_rata']], $tahunList)),
        ];
    }

    /** @return array<string, mixed> */
    public function publikPenduduk(?int $tahun): array
    {
        $tersedia = MutasiPenduduk::query()->distinct()->orderByDesc('tahun')->pluck('tahun')->map(fn ($t) => (int) $t)->all();
        $tahun ??= $tersedia[0] ?? (int) now()->year;
        $mutasi = MutasiPenduduk::query()->where('tahun', $tahun)->get();

        $perBulan = [];
        for ($b = 1; $b <= 12; $b++) {
            $rows = $mutasi->where('bulan', $b);
            $perBulan[] = ['bulan' => $b] + collect(MutasiPenduduk::JENIS)->mapWithKeys(fn ($j) => [$j => (int) ($rows->sum("{$j}_laki") + $rows->sum("{$j}_perempuan"))])->all();
        }
        $total = collect(MutasiPenduduk::JENIS)->mapWithKeys(fn ($j) => [$j => [
            'laki' => (int) $mutasi->sum("{$j}_laki"), 'perempuan' => (int) $mutasi->sum("{$j}_perempuan"),
            'total' => (int) ($mutasi->sum("{$j}_laki") + $mutasi->sum("{$j}_perempuan")),
        ]])->all();

        return $this->dusun->aggregate() + [
            'mutasi' => [
                'tahun' => $tahun,
                'tahun_tersedia' => $tersedia,
                'total' => $total,
                'pertumbuhan_alami' => $total['lahir']['total'] - $total['meninggal']['total'],
                'migrasi_neto' => $total['datang']['total'] - $total['pindah']['total'],
                'per_bulan' => $perBulan,
            ],
        ];
    }

    /** @param array<string, int> $a @return array{prevalensi_stunting: ?float, prevalensi_wasting: ?float, prevalensi_underweight: ?float, persen_ibu_hamil_kek: ?float} */
    private function prevalensi(array $a): array
    {
        return [
            'prevalensi_stunting' => Stunting::prevalensi($a['balita_stunting'], $a['jumlah_balita']),
            'prevalensi_wasting' => Stunting::prevalensi($a['balita_wasting'], $a['jumlah_balita']),
            'prevalensi_underweight' => Stunting::prevalensi($a['balita_underweight'], $a['jumlah_balita']),
            'persen_ibu_hamil_kek' => Stunting::prevalensi($a['ibu_hamil_kek'], $a['ibu_hamil']),
        ];
    }

    // kategori status tujuan sdgs mengikuti pewarnaan dashboard kemendes
    private function kategoriSdgs(?float $skor): ?string
    {
        return match (true) {
            $skor === null => null,
            $skor >= 75 => 'baik',
            $skor >= 50 => 'cukup',
            $skor >= 25 => 'kurang',
            default => 'sangat_kurang',
        };
    }
}
