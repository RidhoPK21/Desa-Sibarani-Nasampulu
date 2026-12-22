<?php

namespace App\Services\Shared;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

// simpan urutan tampil (kolom urutan) sesuai posisi id di array; dipakai banner & perangkat desa
class ReorderService
{
    /**
     * @param  class-string<Model>  $modelClass
     * @param  list<string>  $ids
     */
    public function reorder(string $modelClass, array $ids): void
    {
        DB::transaction(function () use ($modelClass, $ids) {
            $models = $modelClass::query()->whereKey($ids)->get()->keyBy(fn (Model $m) => $m->getKey());

            foreach ($ids as $position => $id) {
                $model = $models->get($id);
                if ($model && $model->getAttribute('urutan') !== $position + 1) {
                    $model->setAttribute('urutan', $position + 1);
                    // simpan per model agar audit log & invalidasi cache tetap jalan; jumlah data kecil (maks 200)
                    $model->save();
                }
            }
        });
    }
}
