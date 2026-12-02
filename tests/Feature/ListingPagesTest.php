<?php

use App\Modules\Auth\Models\User;
use Database\Seeders\DatabaseSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

test('listing pages receive seeded rows', function (string $route, string $component, string $prop) {
    $this->actingAs(User::factory()->create())
        ->get(route($route))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component($component)
            ->has("{$prop}.0.id"));
})->with([
    ['categories.index', 'Catalog/Categories/Index', 'categories'],
    ['boat-types.index', 'Catalog/BoatTypes/Index', 'boatTypes'],
    ['locations.index', 'Catalog/Locations/Index', 'locations'],
    ['experiences.index', 'Catalog/Experiences/Index', 'experiences'],
    ['equipment.index', 'Catalog/Equipment/Index', 'equipment'],
    ['passenger-categories.index', 'Catalog/PassengerCategories/Index', 'passengerCategories'],
    ['providers.index', 'Providers/Index', 'providers'],
    ['boats.index', 'Boats/Index', 'boats'],
    ['trips.index', 'Trips/Index', 'trips'],
]);
