<?php

namespace App\Models;

use App\Traits\FlushesPublicCache;
use Illuminate\Database\Eloquent\Model;

class Sdgs extends Model
{
    use FlushesPublicCache;

    public const PUBLIC_CACHE_GROUPS = ['infografis'];

    protected $table = 'sdgs';

    protected $fillable = ['tahun', 'tujuan', 'skor'];

    protected function casts(): array
    {
        return ['tahun' => 'integer', 'tujuan' => 'integer', 'skor' => 'float'];
    }
}
