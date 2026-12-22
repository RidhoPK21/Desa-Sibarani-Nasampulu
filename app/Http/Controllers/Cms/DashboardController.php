<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Apbdes;
use App\Models\Berita;
use App\Models\DokumenPpid;
use App\Models\Idm;
use App\Models\Kegiatan;
use App\Models\User;
use App\Services\Apbdes\ApbdesSummary;
use App\Services\Dusun\DusunService;
use App\Services\Kegiatan\KegiatanService;
use Illuminate\View\View;
use Spatie\Activitylog\Models\Activity;

class DashboardController extends Controller
{
    public function index(DusunService $dusun, KegiatanService $kegiatan): View
    {
        $berita = Berita::query()->selectRaw('SUM(CASE WHEN is_published = 1 THEN 1 ELSE 0 END) as tayang, SUM(CASE WHEN is_published = 0 THEN 1 ELSE 0 END) as draft')->first();
        $apbdes = Apbdes::query()->aktif()->with('items')->orderByDesc('tahun')->first();

        return view('cms.dashboard', [
            'stat' => [
                'berita_tayang' => (int) $berita->tayang,
                'berita_draft' => (int) $berita->draft,
                'kegiatan' => Kegiatan::query()->count(),
                'dokumen' => DokumenPpid::query()->count(),
                'pengguna' => User::query()->active()->count(),
            ],
            'penduduk' => $dusun->aggregate(),
            'apbdes' => $apbdes,
            'ringkasan' => $apbdes ? ApbdesSummary::fromItems($apbdes) : null,
            'idm' => Idm::query()->orderBy('tahun')->get(),
            'kegiatanMendatang' => $kegiatan->upcoming(5),
            'beritaTerbaru' => Berita::query()->latest()->limit(5)->get(['id', 'judul', 'is_published', 'created_at']),
            'aktivitas' => request()->user()->can('activity-log.view')
                ? Activity::query()->with('causer:id,name')->latest('id')->limit(8)->get()
                : collect(),
        ]);
    }
}
