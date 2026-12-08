<?php

namespace App\Modules\Provider\Models;

use App\Modules\Auth\Models\User;
use App\Modules\Boat\Models\Boat;
use App\Modules\Booking\Models\BoatBookingCheckIn;
use App\Modules\Booking\Models\BoatEmailNotification;
use App\Modules\Core\Models\AuditLog;
use Database\Factories\ProviderFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[UseFactory(ProviderFactory::class)]
class Provider extends Model
{
    /** @use HasFactory<ProviderFactory> */
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'accepted_payment_methods' => 'array',
        ];
    }

    public function boats(): HasMany
    {
        return $this->hasMany(Boat::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'provider_users')
            ->withPivot(['role', 'is_active'])
            ->withTimestamps();
    }

    public function providerTypes(): BelongsToMany
    {
        return $this->belongsToMany(ProviderType::class, 'provider_type_assignments');
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(ProviderUser::class);
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(ProviderAddress::class);
    }

    public function scanAccess(): HasOne
    {
        return $this->hasOne(BoatProviderScanAccess::class);
    }

    public function checkIns(): HasMany
    {
        return $this->hasMany(BoatBookingCheckIn::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(BoatEmailNotification::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }
}
