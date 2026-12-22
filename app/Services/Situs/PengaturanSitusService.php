<?php

namespace App\Services\Situs;

use App\Models\PengaturanSitus;
use App\Models\User;
use Illuminate\Support\Carbon;

class PengaturanSitusService
{
    public const HARI = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'];

    public function get(): PengaturanSitus
    {
        return PengaturanSitus::query()->firstOrCreate([], [
            'jam_layanan' => array_map(fn ($h) => ['hari' => $h, 'buka' => in_array($h, ['sabtu', 'minggu'], true) ? null : '08:00', 'tutup' => in_array($h, ['sabtu', 'minggu'], true) ? null : '15:00'], self::HARI),
            'kontak_penting' => [],
            'tautan_terkait' => [],
            'tampilkan_statistik_kunjungan' => true,
        ]);
    }

    /** @param array<string, mixed> $data */
    public function update(array $data, User $editor): PengaturanSitus
    {
        $pengaturan = $this->get();
        if (array_key_exists('jam_layanan', $data)) {
            // selalu 7 hari berurutan; hari yang tidak dikirim dianggap tutup
            $kirim = collect($data['jam_layanan'] ?? [])->keyBy('hari');
            $data['jam_layanan'] = array_map(fn ($h) => [
                'hari' => $h,
                'buka' => $kirim[$h]['buka'] ?? null,
                'tutup' => $kirim[$h]['tutup'] ?? null,
            ], self::HARI);
        }
        foreach (['kontak_penting' => ['nama', 'nomor', 'keterangan'], 'tautan_terkait' => ['label', 'url']] as $field => $kolom) {
            if (array_key_exists($field, $data)) {
                $data[$field] = array_values(array_map(fn ($r) => collect($kolom)->mapWithKeys(fn ($k) => [$k => $k === 'url' ? ($r[$k] ?? null) : cleanText($r[$k] ?? null)])->all(), $data[$field] ?? []));
            }
        }
        if (array_key_exists('teks_berjalan', $data)) {
            $data['teks_berjalan'] = cleanText($data['teks_berjalan']);
        }
        $pengaturan->fill($data);
        $pengaturan->updated_by = $editor->getKey();
        $pengaturan->save();

        return $pengaturan;
    }

    // status buka/tutup kantor saat ini menurut jam layanan
    /** @return array{buka: bool, hari: string, jam: ?string} */
    public function statusLayanan(PengaturanSitus $pengaturan, ?Carbon $waktu = null): array
    {
        $waktu ??= now();
        $hari = self::HARI[$waktu->dayOfWeekIso - 1];
        $jadwal = collect($pengaturan->jam_layanan ?? [])->firstWhere('hari', $hari);
        $buka = $jadwal && $jadwal['buka'] && $jadwal['tutup'] && $waktu->format('H:i') >= $jadwal['buka'] && $waktu->format('H:i') < $jadwal['tutup'];

        return ['buka' => $buka, 'hari' => $hari, 'jam' => $jadwal && $jadwal['buka'] ? "{$jadwal['buka']}–{$jadwal['tutup']}" : null];
    }
}
