<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ErrorLog extends Model
{
    use HasUuids, Prunable;

    protected $fillable = ['method', 'status_code', 'url', 'payload', 'message', 'exception', 'stack_trace', 'ip_address', 'user_agent'];

    protected function casts(): array
    {
        return ['payload' => 'array'];
    }

    // error log disimpan 90 hari
    /** @return Builder<ErrorLog> */
    public function prunable(): Builder
    {
        return static::query()->where('created_at', '<', now()->subDays(90));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }
}
