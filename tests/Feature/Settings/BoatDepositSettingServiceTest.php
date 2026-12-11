<?php

use App\Modules\Auth\Models\User;
use App\Modules\Boat\Models\Boat;
use App\Modules\Experience\Models\BoatExperience;
use App\Modules\Setting\Models\BoatDepositSetting;
use App\Modules\Setting\Services\BoatDepositSettingService;
use Spatie\Activitylog\Models\Activity;

/**
 * Create the service and a user before each test.
 */
beforeEach(function () {
    $this->service = new BoatDepositSettingService;
    $this->user = User::factory()->create();
});

/**
 * Build a global percentage deposit payload with optional overrides.
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function depositPayload(array $overrides = []): array
{
    return array_merge([
        'scope_type' => 'global',
        'boat_id' => null,
        'experience_id' => null,
        'rule_type' => 'percentage',
        'percentage' => 15.0,
        'fixed_amount' => null,
    ], $overrides);
}

/**
 * Saving for the first time creates a new setting that has no end date, for global, boat and experience.
 */
test('save creates an open-ended setting for each scope', function () {
    $boat = Boat::factory()->create();
    $experience = BoatExperience::factory()->create();

    $global = $this->service->save(depositPayload(), $this->user);
    $boatSetting = $this->service->save(depositPayload(['scope_type' => 'boat', 'boat_id' => $boat->id]), $this->user);
    $experienceSetting = $this->service->save(depositPayload(['scope_type' => 'experience', 'experience_id' => $experience->id]), $this->user);

    expect(BoatDepositSetting::query()->count())->toBe(3)
        ->and($global->only(['boat_id', 'experience_id', 'effective_to']))->each->toBeNull()
        ->and($boatSetting->boat_id)->toBe($boat->id)
        ->and($experienceSetting->experience_id)->toBe($experience->id)
        ->and($global->effective_from)->not->toBeNull()
        ->and($global->updated_by)->toBe($this->user->id);
});

/**
 * Saving again for the same target changes the existing row instead of adding a new one.
 */
test('save updates the active setting in place', function () {
    $first = $this->service->save(depositPayload(), $this->user);
    $other = User::factory()->create();

    $second = $this->service->save(depositPayload([
        'rule_type' => 'fixed_per_seat',
        'percentage' => null,
        'fixed_amount' => 10.0,
    ]), $other);

    expect(BoatDepositSetting::query()->count())->toBe(1)
        ->and($second->id)->toBe($first->id)
        ->and($second->percentage)->toBeNull()
        ->and((float) $second->fixed_amount)->toBe(10.0)
        ->and($second->updated_by)->toBe($other->id);
});

/**
 * findActive returns the open setting for the exact target and ignores closed or other-target settings.
 */
test('findActive returns only the open setting for the exact target', function () {
    $boat = Boat::factory()->create();
    $this->service->save(depositPayload(['scope_type' => 'boat', 'boat_id' => $boat->id]), $this->user);
    BoatDepositSetting::query()->create([
        'scope_type' => 'global',
        'rule_type' => 'percentage',
        'percentage' => 10,
        'effective_from' => now()->subDays(2),
        'effective_to' => now()->subDay(),
    ]);

    expect($this->service->findActive($boat->id, null)?->boat_id)->toBe($boat->id)
        ->and($this->service->findActive(null, $boat->id))->toBeNull()
        ->and($this->service->findActive(null, null))->toBeNull();
});

/**
 * A create and a real change are logged with old and new values; saving the same value again is not logged.
 */
test('the activity log records changes but skips unchanged saves', function () {
    $this->actingAs($this->user);

    $this->service->save(depositPayload(), $this->user);
    $this->service->save(depositPayload(['percentage' => 20.0]), $this->user);
    $this->service->save(depositPayload(['percentage' => 20.0]), $this->user);

    $activities = Activity::query()->where('log_name', 'boat_deposit_setting')->orderBy('id')->get();

    expect($activities->pluck('event')->all())->toBe(['created', 'updated'])
        ->and($activities->last()->attribute_changes['old']['percentage'])->toEqual('15.00')
        ->and($activities->last()->attribute_changes['attributes']['percentage'])->toEqual('20.00');
});

/**
 * The setting can load its boat, its experience (null for a boat setting) and the user who updated it.
 */
test('the model exposes its boat, experience and updater relations', function () {
    $boat = Boat::factory()->create();
    $setting = $this->service->save(depositPayload(['scope_type' => 'boat', 'boat_id' => $boat->id]), $this->user);

    expect($setting->boat->is($boat))->toBeTrue()
        ->and($setting->experience)->toBeNull()
        ->and($setting->updatedBy->is($this->user))->toBeTrue();
});
