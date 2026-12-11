<?php

namespace App\Modules\Setting\Services;

use App\Modules\Auth\Models\User;
use App\Modules\Setting\Models\BoatCancellationSetting;

class BoatCancellationSettingService
{
    /**
     * Get the active global cancellation setting.
     *
     * @return BoatCancellationSetting|null The active setting, or null if none exists.
     */
    public function current(): ?BoatCancellationSetting
    {
        return BoatCancellationSetting::query()->activeGlobal()->with('updatedBy')->first();
    }

    /**
     * Update the active global free cancellation period, or create it if none exists.
     *
     * @param  int  $hours  Free cancellation period in hours before departure.
     * @param  User  $user  The user making the change.
     * @return BoatCancellationSetting The saved setting.
     */
    public function save(int $hours, User $user): BoatCancellationSetting
    {
        $setting = BoatCancellationSetting::query()->activeGlobal()->firstOrNew([], [
            'scope_type' => 'global',
            'effective_from' => now(),
        ]);

        $setting->fill([
            'free_cancellation_hours' => $hours,
            'updated_by' => $user->id,
        ])->save();

        return $setting;
    }
}
