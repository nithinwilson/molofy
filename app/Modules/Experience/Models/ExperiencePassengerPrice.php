<?php

namespace App\Modules\Experience\Models;

use App\Modules\Core\Concerns\LogsModelActivity;
use App\Modules\Setting\Models\PassengerCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExperiencePassengerPrice extends Model
{
    use LogsModelActivity;

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:3',
        ];
    }

    /**
     * Experience this price belongs to.
     */
    public function experience(): BelongsTo
    {
        return $this->belongsTo(Experience::class);
    }

    /**
     * Passenger category this price applies to.
     */
    public function passengerCategory(): BelongsTo
    {
        return $this->belongsTo(PassengerCategory::class);
    }

    /**
     * Season this price applies to.
     */
    public function season(): BelongsTo
    {
        return $this->belongsTo(Season::class);
    }
}
