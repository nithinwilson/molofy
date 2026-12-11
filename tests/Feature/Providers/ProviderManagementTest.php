<?php

use App\Modules\Auth\Database\Seeders\RoleSeeder;
use App\Modules\Auth\Models\Role;
use App\Modules\Auth\Models\User;
use App\Modules\Boat\Models\Boat;
use App\Modules\Experience\Models\BoatExperience;
use App\Modules\Provider\Mail\ProviderScanAccessMail;
use App\Modules\Provider\Models\BoatProviderScanAccess;
use App\Modules\Provider\Models\Provider;
use App\Modules\Provider\Services\ProviderScanAccessService;
use Database\Seeders\PermissionSeeder;
use Illuminate\Support\Facades\Mail;
use Inertia\Support\SessionKey;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function (): void {
    $this->seed(RoleSeeder::class);
    $this->seed(PermissionSeeder::class);
});

/**
 * Create a verified platform admin with the platform_admin role.
 *
 * @param  array<string, mixed>  $attributes
 */
function makeProviderAdmin(array $attributes = []): User
{
    $user = User::factory()->create([
        'is_platform_admin' => true,
        'email_verified_at' => now(),
        ...$attributes,
    ]);

    $user->syncRoles(['platform_admin']);

    return $user;
}

/**
 * Create a verified user without any permission.
 */
function makeUnprivilegedUser(): User
{
    return User::factory()->create([
        'email_verified_at' => now(),
    ]);
}

/**
 * Create a provider with scan access credentials issued from a known token and PIN.
 */
function makeProviderWithScanAccess(string $token = 'known-token', string $pin = '123456'): Provider
{
    $provider = Provider::factory()->create();

    BoatProviderScanAccess::query()->create([
        'provider_id' => $provider->id,
        'scan_link' => "http://molofy.test/old/{$token}",
        'pin_encrypted' => $pin,
        'is_active' => true,
        'credential_version' => 1,
    ]);

    return $provider;
}

describe('providers index', function () {
    test('guests are redirected to login', function () {
        $this->get(route('providers.index'))
            ->assertRedirect(route('login'));
    });

    test('users without permission are forbidden', function () {
        $user = makeUnprivilegedUser();

        $this->actingAs($user)->get(route('providers.index'))->assertForbidden();
        $this->actingAs($user)->post(route('providers.filter'))->assertForbidden();
    });

    test('platform admins see the page shell without the list', function () {
        $this->actingAs(makeProviderAdmin())
            ->get(route('providers.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('providers/Index')
                ->missing('providers'));
    });

    test('filter returns the paginated providers list ordered by company name', function () {
        Provider::factory()->create(['company_name' => 'Bravo']);
        Provider::factory()->create(['company_name' => 'Alpha']);
        Provider::factory()->create(['company_name' => 'Charlie']);

        $this->actingAs(makeProviderAdmin())
            ->post(route('providers.filter'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('providers/Index')
                ->has('providers.data', 3)
                ->where('providers.total', 3)
                ->where('providers.data.0.company_name', 'Alpha')
                ->where('providers.data.2.company_name', 'Charlie'));
    });

    test('filter searches providers case-insensitively', function () {
        Provider::factory()->create(['company_name' => 'Blue Wave Charter', 'email' => 'blue@example.test']);
        Provider::factory()->create(['company_name' => 'Red Sail Tours', 'email' => 'red@example.test']);

        $this->actingAs(makeProviderAdmin())
            ->post(route('providers.filter'), ['search' => 'blue wave'])
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('providers.data', 1)
                ->where('providers.data.0.company_name', 'Blue Wave Charter'));
    });

    test('filter paginates with a bounded page size', function () {
        Provider::factory()->count(7)->create();

        $this->actingAs(makeProviderAdmin())
            ->post(route('providers.filter'), ['per_page' => 5])
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('providers.data', 5)
                ->where('providers.total', 7)
                ->where('providers.per_page', 5));
    });

    test('each provider card carries boats, experiences, contacts and payment methods', function () {
        $provider = Provider::factory()->create([
            'contact_person' => 'Lucia Marino',
            'accepted_payment_methods' => ['card', 'cash'],
        ]);
        $boat = Boat::factory()->for($provider)->create(['max_capacity' => 300, 'online_seat_limit' => 40]);
        BoatExperience::factory()->for($boat)->create([
            'default_departure_time' => '09:00:00',
            'default_return_time' => '16:30:00',
        ]);

        $this->actingAs(makeProviderAdmin())
            ->post(route('providers.filter'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('providers.data.0.contact_person', 'Lucia Marino')
                ->where('providers.data.0.accepted_payment_methods', ['card', 'cash'])
                ->where('providers.data.0.boats_count', 1)
                ->where('providers.data.0.experiences_count', 1)
                ->where('providers.data.0.boats.0.id', $boat->id)
                ->where('providers.data.0.boats.0.max_capacity', 300)
                ->where('providers.data.0.boats.0.online_seat_limit', 40)
                ->where('providers.data.0.boats.0.experiences.0.default_departure_time', '09:00')
                ->where('providers.data.0.boats.0.experiences.0.default_return_time', '16:30'));
    });

    test('providers without scan access have an empty scan state', function () {
        Provider::factory()->create();

        $this->actingAs(makeProviderAdmin())
            ->post(route('providers.filter'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('providers.data.0.scan_access', null));
    });

    test('admins who can edit receive the scan link and PIN', function () {
        makeProviderWithScanAccess('visible-token', '654321');

        $this->actingAs(makeProviderAdmin())
            ->post(route('providers.filter'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('providers.data.0.scan_access.pin', '654321')
                ->where('providers.data.0.scan_access.scan_link', 'http://molofy.test/old/visible-token'));
    });

    test('users who can only view providers never receive the link or PIN', function () {
        makeProviderWithScanAccess();
        $viewer = makeUnprivilegedUser();
        $viewer->givePermissionTo('Providers View');

        $this->actingAs($viewer)
            ->post(route('providers.filter'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('providers.data.0.scan_access.pin', null)
                ->where('providers.data.0.scan_access.scan_link', null));
    });

    test('credential hashes are never sent to the frontend', function () {
        makeProviderWithScanAccess();

        $response = $this->actingAs(makeProviderAdmin())
            ->post(route('providers.filter'))
            ->assertOk();

        $payload = json_encode($response->viewData('page')['props']['providers']);

        expect($payload)
            ->not->toContain(hash('sha256', 'known-token'))
            ->not->toContain('pin_encrypted')
            ->not->toContain('scan_token');
    });

    test('legacy access without a stored PIN returns no PIN', function () {
        $provider = makeProviderWithScanAccess();
        $provider->scanAccess()->update(['pin_encrypted' => null]);

        $this->actingAs(makeProviderAdmin())
            ->post(route('providers.filter'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('providers.data.0.scan_access.pin', null));
    });
});

describe('boat updates', function () {
    /**
     * Create a provider boat with two experiences.
     *
     * @return array{0: Provider, 1: Boat, 2: BoatExperience, 3: BoatExperience}
     */
    function makeProviderBoat(): array
    {
        $provider = Provider::factory()->create();
        $boat = Boat::factory()->for($provider)->create(['max_capacity' => 20, 'online_seat_limit' => 10]);
        $first = BoatExperience::factory()->for($boat)->create();
        $second = BoatExperience::factory()->for($boat)->create();

        return [$provider, $boat, $first, $second];
    }

    /**
     * Build a valid boat update payload for the given experiences.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    function boatPayload(BoatExperience $first, BoatExperience $second, array $overrides = []): array
    {
        return [
            'online_seat_limit' => 15,
            'experiences' => [
                ['id' => $first->id, 'default_departure_time' => '10:00', 'default_return_time' => '14:00'],
                ['id' => $second->id, 'default_departure_time' => '15:00', 'default_return_time' => '18:00'],
            ],
            ...$overrides,
        ];
    }

    test('guests are redirected to login', function () {
        [$provider, $boat, $first, $second] = makeProviderBoat();

        $this->put(route('providers.boats.update', [$provider, $boat]), boatPayload($first, $second))
            ->assertRedirect(route('login'));
    });

    test('users without Boats Edit are forbidden and nothing changes', function () {
        [$provider, $boat, $first, $second] = makeProviderBoat();
        $user = makeUnprivilegedUser();
        $user->givePermissionTo(['Providers View', 'Providers Edit']);

        $this->actingAs($user)
            ->put(route('providers.boats.update', [$provider, $boat]), boatPayload($first, $second))
            ->assertForbidden();

        expect($boat->refresh()->online_seat_limit)->toBe(10);
    });

    test('platform admins update the online limit, status and experience schedules', function () {
        [$provider, $boat, $first, $second] = makeProviderBoat();

        $this->actingAs(makeProviderAdmin())
            ->put(route('providers.boats.update', [$provider, $boat]), boatPayload($first, $second))
            ->assertRedirect(route('providers.index'));

        expect($boat->refresh()->online_seat_limit)->toBe(15)
            ->and(substr((string) $first->refresh()->default_departure_time, 0, 5))->toBe('10:00')
            ->and(substr((string) $first->default_return_time, 0, 5))->toBe('14:00')
            ->and(substr((string) $second->refresh()->default_departure_time, 0, 5))->toBe('15:00')
            ->and(session(SessionKey::FLASH_DATA)['toast']['type'])->toBe('success');
    });

    test('the online limit cannot exceed the boat capacity', function () {
        [$provider, $boat, $first, $second] = makeProviderBoat();

        $this->actingAs(makeProviderAdmin())
            ->put(route('providers.boats.update', [$provider, $boat]), boatPayload($first, $second, ['online_seat_limit' => 21]))
            ->assertSessionHasErrors('online_seat_limit');

        expect($boat->refresh()->online_seat_limit)->toBe(10);
    });

    test('the return time must be after the departure time', function () {
        [$provider, $boat, $first, $second] = makeProviderBoat();
        $payload = boatPayload($first, $second);
        $payload['experiences'][0]['default_return_time'] = '09:00';

        $this->actingAs(makeProviderAdmin())
            ->put(route('providers.boats.update', [$provider, $boat]), $payload)
            ->assertSessionHasErrors('experiences.0.default_return_time');
    });

    test('experiences of another boat are rejected', function () {
        [$provider, $boat, $first, $second] = makeProviderBoat();
        $foreign = BoatExperience::factory()->create();
        $payload = boatPayload($first, $second);
        $payload['experiences'][1]['id'] = $foreign->id;

        $this->actingAs(makeProviderAdmin())
            ->put(route('providers.boats.update', [$provider, $boat]), $payload)
            ->assertSessionHasErrors('experiences.1.id');

        expect(substr((string) $foreign->refresh()->default_departure_time, 0, 5))->toBe('09:00');
    });

    test('a boat of another provider is not found', function () {
        [, $boat, $first, $second] = makeProviderBoat();
        $other = Provider::factory()->create();

        $this->actingAs(makeProviderAdmin())
            ->put(route('providers.boats.update', [$other, $boat]), boatPayload($first, $second))
            ->assertNotFound();
    });
});

describe('providers scan access regeneration', function () {
    beforeEach(fn () => Mail::fake());

    test('guests are redirected to login', function () {
        $provider = makeProviderWithScanAccess();

        $this->post(route('providers.scan-access.regenerate', $provider))
            ->assertRedirect(route('login'));
    });

    test('users without permission are forbidden and credentials stay unchanged', function () {
        $provider = makeProviderWithScanAccess('old-token');

        $this->actingAs(makeUnprivilegedUser())
            ->post(route('providers.scan-access.regenerate', $provider))
            ->assertForbidden();

        expect($provider->scanAccess()->value('scan_link'))->toBe('http://molofy.test/old/old-token');
    });

    test('platform admins rotate the token and store the PIN encrypted', function () {
        $provider = makeProviderWithScanAccess('old-token', '123456');
        $admin = makeProviderAdmin();

        config(['molofy.provider_scan_path' => 'http://molofy.test/scan']);

        $this->actingAs($admin)
            ->post(route('providers.scan-access.regenerate', $provider))
            ->assertRedirect(route('providers.index'));

        $access = $provider->scanAccess()->first();

        expect($access->pin_encrypted)->toMatch('/^\d{6}$/')
            ->and($access->scan_link)->not->toBe('http://molofy.test/old/old-token')
            ->and($access->credential_version)->toBe(2)
            ->and($access->renewed_by)->toBe($admin->id)
            ->and($access->renewed_at)->not->toBeNull()
            ->and($access->is_active)->toBeTrue()
            ->and($access->scan_link)->toStartWith('http://molofy.test/scan/');
    });

    test('regenerating emails the new link and PIN to the provider in its language', function () {
        $provider = makeProviderWithScanAccess();
        $provider->update(['email' => 'operator@example.test', 'contact_person' => 'Lucia Marino', 'preferred_language' => 'it']);

        $this->actingAs(makeProviderAdmin())
            ->post(route('providers.scan-access.regenerate', $provider))
            ->assertRedirect(route('providers.index'));

        $access = $provider->scanAccess()->first();

        Mail::assertSent(ProviderScanAccessMail::class, fn (ProviderScanAccessMail $mail) => $mail->hasTo('operator@example.test')
            && $mail->link === $access->scan_link
            && $mail->pin === $access->pin_encrypted
            && $mail->contactPerson === 'Lucia Marino'
            && $mail->locale === 'it'
            && $mail->assertSeeInHtml($access->pin_encrypted)
            && $mail->assertSeeInHtml($access->scan_link)
            && $mail->assertSeeInHtml('Ciao Lucia Marino,'));
        Mail::assertSentCount(1);
    });

    test('the email is not queued so the PIN never lands in the jobs table', function () {
        $provider = makeProviderWithScanAccess();

        $this->actingAs(makeProviderAdmin())
            ->post(route('providers.scan-access.regenerate', $provider));

        Mail::assertNotQueued(ProviderScanAccessMail::class);
        Mail::assertSent(ProviderScanAccessMail::class);
    });

    test('a failed email does not undo the regeneration', function () {
        $provider = makeProviderWithScanAccess('old-token');
        Mail::shouldReceive('to')->andThrow(new RuntimeException('SMTP down'));

        $this->actingAs(makeProviderAdmin())
            ->post(route('providers.scan-access.regenerate', $provider))
            ->assertRedirect(route('providers.index'));

        expect($provider->scanAccess()->value('scan_link'))->not->toBe('http://molofy.test/old/old-token')
            ->and($provider->scanAccess()->value('credential_version'))->toBe(2);
    });

    test('the new link is the configured scan path plus a unique operator key and is stored', function () {
        config(['molofy.provider_scan_path' => 'http://molofy.test/scan/demo-scan-token-coast']);
        $provider = Provider::factory()->create(['company_name' => 'Maddalena Sea Tours']);

        $this->actingAs(makeProviderAdmin())
            ->post(route('providers.scan-access.regenerate', $provider))
            ->assertRedirect(route('providers.index'));

        $access = $provider->scanAccess()->first();

        expect($access->scan_link)->toMatch('#^http://molofy\.test/scan/demo-scan-token-coast/mst-[a-z0-9]{6}$#')
            ->and($access->scan_link)->toStartWith('http://molofy.test/scan/demo-scan-token-coast/');
    });

    test('a relative scan path is resolved against the app URL', function () {
        config(['molofy.provider_scan_path' => 'scan', 'app.url' => 'http://molofy.test']);

        expect(app(ProviderScanAccessService::class)->buildScanLink('Abc Def'))
            ->toMatch('#^http://molofy\.test/scan/ad-[a-z0-9]{6}$#');
    });

    test('every operator receives a different link', function () {
        $first = Provider::factory()->create(['company_name' => 'Same Name']);
        $second = Provider::factory()->create(['company_name' => 'Same Name']);
        $admin = makeProviderAdmin();

        $this->actingAs($admin)->post(route('providers.scan-access.regenerate', $first));
        $this->actingAs($admin)->post(route('providers.scan-access.regenerate', $second));

        expect($first->scanAccess()->value('scan_link'))->not->toBe($second->scanAccess()->value('scan_link'));
    });

    test('the PIN length follows the configuration', function () {
        $provider = Provider::factory()->create();
        $admin = makeProviderAdmin();

        config(['molofy.provider_pin_length' => 6]);
        $this->actingAs($admin)->post(route('providers.scan-access.regenerate', $provider));
        expect($provider->scanAccess()->first()->pin_encrypted)->toMatch('/^\d{6}$/');

        config(['molofy.provider_pin_length' => 8]);
        $this->actingAs($admin)->post(route('providers.scan-access.regenerate', $provider));
        expect($provider->scanAccess()->first()->pin_encrypted)->toMatch('/^\d{8}$/');
    });

    test('regenerating issues access for providers that have none', function () {
        $provider = Provider::factory()->create();

        $this->actingAs(makeProviderAdmin())
            ->post(route('providers.scan-access.regenerate', $provider))
            ->assertRedirect(route('providers.index'));

        $access = $provider->scanAccess()->first();

        expect($access)->not->toBeNull()
            ->and($access->credential_version)->toBe(1)
            ->and($access->is_active)->toBeTrue();
    });
});

test('permission seeder assigns provider permissions to platform admin role', function () {
    $role = Role::query()->where('name', 'platform_admin')->first();

    expect($role)->not->toBeNull()
        ->and($role->hasPermissionTo('Providers View'))->toBeTrue()
        ->and($role->hasPermissionTo('Providers Edit'))->toBeTrue()
        ->and($role->hasPermissionTo('Boats Edit'))->toBeTrue();
});
