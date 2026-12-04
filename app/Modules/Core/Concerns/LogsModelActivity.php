<?php

namespace App\Modules\Core\Concerns;

use Illuminate\Support\Str;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * Shared activity log configuration for models that record created, updated and deleted events.
 */
trait LogsModelActivity
{
    use LogsActivity;

    /**
     * Log only changed attributes, using the model name as the log name.
     * Translatable attributes are stored raw so changes in every locale are captured.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName(Str::snake(class_basename($this)))
            ->logAll()
            ->logExcept(['created_at', 'updated_at'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useAttributeRawValues($this->translatable ?? []);
    }
}
