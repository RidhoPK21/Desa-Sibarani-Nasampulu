<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LembagaPengurus extends Model
{
    protected $table = 'lembaga_pengurus';

    protected $fillable = ['nama', 'jabatan', 'urutan'];

    protected function casts(): array
    {
        return ['urutan' => 'integer'];
    }
}
