<?php

use App\Modules\Auth\Models\User;

it('renders settings pages inside the app and settings layouts', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user);

    $page = visit(route('profile.edit'));

    $page->assertSee(config('app.name'))
        ->assertSee('Einstellungen')
        ->assertSee('Profile')
        ->assertNoJavaScriptErrors();

    $page->click('Appearance')
        ->assertSee('Einstellungen')
        ->assertSee('Darstellungseinstellungen')
        ->assertNoJavaScriptErrors();
});

it('may update the profile from settings', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user);

    $page = visit(route('profile.edit'));

    $page->fill('name', 'Taylor Otwell')
        ->click('@update-profile-button')
        ->assertPathIs('/settings/profile')
        ->assertNoJavaScriptErrors();

    expect($user->fresh()?->name)->toBe('Taylor Otwell');
});
