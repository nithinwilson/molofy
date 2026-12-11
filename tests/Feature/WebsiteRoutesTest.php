<?php

use Inertia\Testing\AssertableInertia as Assert;

test('website boat pages render their Inertia components', function () {
    $this->get(route('boats.index'))
        ->assertOk()
        ->assertViewIs('website')
        ->assertInertia(fn (Assert $page) => $page
            ->component('website/boats/Index')
            ->has('experiences', 3));

    $this->get(route('boats.show', 1))
        ->assertOk()
        ->assertViewIs('website')
        ->assertInertia(fn (Assert $page) => $page
            ->component('website/boats/Show')
            ->where('experience.id', 1)
            ->where('experience.title', 'Sunset cruise'));

    $this->get(route('boats.show', 999))->assertNotFound();
});

test('website static, booking, and legal pages render their Inertia components', function (string $routeName, string $component) {
    $this->get(route($routeName))
        ->assertOk()
        ->assertViewIs('website')
        ->assertInertia(fn (Assert $page) => $page->component($component));
})->with([
    'about' => ['about', 'website/About'],
    'gallery' => ['gallery', 'website/Gallery'],
    'contact' => ['contact', 'website/Contact'],
    'booking create' => ['booking.create', 'website/booking/Create'],
    'booking visitor information' => ['booking.visitor-information', 'website/booking/VisitorInformation'],
    'booking summary' => ['booking.summary', 'website/booking/Summary'],
    'booking checkout' => ['booking.checkout', 'website/booking/Checkout'],
    'booking confirmation' => ['booking.confirmation', 'website/booking/Confirmation'],
    'legal terms' => ['legal.terms', 'website/legal/Terms'],
    'legal privacy' => ['legal.privacy', 'website/legal/Privacy'],
]);
