<?php

use App\Modules\Setting\Http\Requests\UpdateBoatDepositSettingRequest;

/**
 * A valid target key (global, boat or experience, with "-" or ":") is turned into a scope and ids.
 */
test('parseTarget resolves valid target keys', function (string $target, string $scope, ?int $boatId, ?int $experienceId) {
    expect((new UpdateBoatDepositSettingRequest)->parseTarget($target))->toBe([
        'scope_type' => $scope,
        'boat_id' => $boatId,
        'experience_id' => $experienceId,
    ]);
})->with([
    'global' => ['global', 'global', null, null],
    'boat with dash' => ['boat-2', 'boat', 2, null],
    'boat with colon' => ['boat:15', 'boat', 15, null],
    'experience with dash' => ['experience-7', 'experience', null, 7],
    'experience with colon' => ['experience:3', 'experience', null, 3],
]);

/**
 * A malformed target key (empty, unknown word, missing or bad id, wrong case) returns null.
 */
test('parseTarget returns null for invalid target keys', function (string $target) {
    expect((new UpdateBoatDepositSettingRequest)->parseTarget($target))->toBeNull();
})->with(['', 'ship-1', 'boat-', 'boat-abc', 'boat--1', 'boat-1x', 'Global', 'my-boat-1']);
