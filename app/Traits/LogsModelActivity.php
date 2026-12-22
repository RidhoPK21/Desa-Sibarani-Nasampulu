<?php

namespace App\Traits;

use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

// audit trail perubahan data: hanya field fillable yang berubah, kolom panjang bisa dikecualikan lewat $activityLogExcept
trait LogsModelActivity
{
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName($this->getTable())
            ->logFillable()
            ->logExcept(property_exists($this, 'activityLogExcept') ? $this->activityLogExcept : [])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
