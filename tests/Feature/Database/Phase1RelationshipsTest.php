<?php

use App\Modules\Auth\Models\User;
use App\Modules\Boat\Models\Boat;
use App\Modules\Boat\Models\BoatAmenityCatalog;
use App\Modules\Booking\Models\BoatBooking;
use App\Modules\Booking\Models\BoatBookingItem;
use App\Modules\Booking\Models\BoatEmailNotification;
use App\Modules\Core\Models\EmailTemplate;
use App\Modules\Experience\Models\BoatDeparture;
use App\Modules\Experience\Models\BoatExperience;
use App\Modules\Experience\Models\BoatExperienceCategory;
use App\Modules\Payments\Models\BoatPayment;
use App\Modules\Provider\Models\Provider;
use App\Modules\Provider\Models\ProviderType;

test('the core Phase 1 relationship graph resolves', function () {
    $provider = Provider::factory()->create();
    $providerType = ProviderType::factory()->create();
    $user = User::factory()->create();
    $provider->providerTypes()->attach($providerType);
    $provider->users()->attach($user, ['role' => 'owner', 'is_active' => true]);

    $boat = Boat::factory()->for($provider)->create();
    $amenity = BoatAmenityCatalog::query()->create([
        'code' => 'shade',
        'name_translations' => ['de' => 'Schatten', 'en' => 'Shade', 'it' => 'Ombra'],
        'is_active' => true,
    ]);
    $boat->amenities()->attach($amenity);

    $experience = BoatExperience::factory()->for($boat)->create();
    $category = BoatExperienceCategory::factory()->for($experience, 'experience')->create();
    $departure = BoatDeparture::factory()->create([
        'experience_id' => $experience->id,
        'boat_id' => $boat->id,
    ]);
    $booking = BoatBooking::factory()->for($departure, 'departure')->create();
    $item = BoatBookingItem::factory()
        ->for($booking, 'booking')
        ->for($category, 'experienceCategory')
        ->create();
    $payment = BoatPayment::factory()->for($booking, 'booking')->create();

    $template = EmailTemplate::query()->create([
        'template_code' => 'boat_booking_confirmation',
        'locale' => 'en',
        'subject' => 'Confirmed',
        'body' => 'Booking confirmed.',
        'version' => 1,
        'is_active' => true,
    ]);
    $notification = BoatEmailNotification::query()->create([
        'booking_id' => $booking->id,
        'provider_id' => $provider->id,
        'recipient_type' => 'guest',
        'recipient_email' => 'guest@example.test',
        'template_id' => $template->id,
        'locale' => 'en',
        'deduplication_key' => 'relationship-smoke',
        'scheduled_at' => now(),
        'status' => 'queued',
        'attempt_count' => 0,
    ]);

    expect($provider->users->sole()->is($user))->toBeTrue()
        ->and($provider->providerTypes->sole()->is($providerType))->toBeTrue()
        ->and($boat->amenities->sole()->is($amenity))->toBeTrue()
        ->and($experience->boat->is($boat))->toBeTrue()
        ->and($departure->experience->is($experience))->toBeTrue()
        ->and($booking->items->sole()->is($item))->toBeTrue()
        ->and($booking->payments->sole()->is($payment))->toBeTrue()
        ->and($booking->notifications->sole()->is($notification))->toBeTrue()
        ->and($notification->template->is($template))->toBeTrue();
});
